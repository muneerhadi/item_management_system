<script setup>
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ChevronLeftIcon, ChevronRightIcon, MagnifyingGlassIcon, ArrowDownIcon, ArrowPathIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';


defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
// Printing functionality
const isPrinting = ref(false);
const toPDF = () => {
  isPrinting.value = true;
  setTimeout(() => {
    window.print();
    isPrinting.value = false;
  }, 100);
};

// Stock table data
const stocks = ref([]);
const searchQuery = ref('');
const currentPage = ref(1);
const totalPages = ref(1);
const loading = ref(true);

// History modal data
const showHistoryModal = ref(false);
const purchaseHistory = ref([]);
const currentProductName = ref('');
const currentProductId = ref(null);

// System settings
const settings = ref({
  currency: '',
  language: ''
});
const { t, locale } = useI18n();


const getStockStatusClass = (status) => {
  switch (status){
    case "High Stock":
      return "bg-green-500";
    
    case "Low Stock":
      return "bg-yellow-500";

    case "Out of Stock":
      return "bg-red-500";
    
    default:
      return "";
  }
}
// Fetch stocks from API
const fetchStocks = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/api/stocks', {
      params: {
        page: currentPage.value,
        search: searchQuery.value,
      },
    });
    stocks.value = response.data.data;
    totalPages.value = response.data.last_page;
  } catch (error) {
    console.error('Error fetching stocks:', error);
  } finally {
    loading.value = false;
  }
};

// Fetch system settings
const fetchSettings = async () => {
  try {
    const response = await axios.get('/api/system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
    }
  } catch (error) {
    console.error('Error fetching settings:', error);
  }
};

// Fetch purchase history
const fetchHistory = async (stock) => {
  try {
    currentProductId.value = stock.id;
    currentProductName.value = stock.product_name;
    // console.log(stock.product_name);
   
    const response = await axios.get(`/api/stock-history/${stock.product_id}`);
    purchaseHistory.value = response.data;
    // console.log(purchaseHistory.value);
    showHistoryModal.value = true;
  } catch (error) {
    console.error('Error fetching purchase history:', error);
  }
};

// Close history modal
const closeHistoryModal = () => {
  showHistoryModal.value = false;
  purchaseHistory.value = [];
};

// Pagination
const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchStocks();
  }
};

// Fetch system settings on mount
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
    }
  } catch (error) {
    errorMessage.value = 'Failed to load system settings.';
    console.error(error);
  }
});
// Formatting functions
const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString();
};

// Watchers and lifecycle hooks
watch(searchQuery, () => {
  currentPage.value = 1;
  fetchStocks();
});

onMounted(() => {
  fetchStocks();
  fetchSettings();
});
</script>

<template>
    <Head title="Stock Management" />
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 shadow-2xl">
      <div class="bg-gray-100 p-2 text-center rounded-md mb-5 hide-on-print">
        <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
          <!-- Heading Section -->
          <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="ml-2">
            <h1 class="text-3xl font-semibold text-gray-800">{{ t('add_stock') }}</h1>
            <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_add_stock') }}</h4>
          </div>

          <!-- Search Input -->
          <div class="w-full lg:w-96 relative">
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="t('search_stock')"
              class="border border-blue-500 rounded-lg px-10 py-2 w-full"
            />
            <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
            <ArrowDownIcon class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
          </div>

          <!-- PDF Button -->
          <div class="w-full lg:w-auto mx-2">
            <button
              @click="toPDF"
              class="w-full lg:w-auto px-4 py-2 mx-4 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gray-900"
            >
              {{ t('pdf') }}
            </button>
          </div>
        </div>
      </div>

      <!-- Categories Table -->
      <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
        <div v-if="loading" class="text-center py-4 text-gray-600">
          <span>{{ t('loading') }}</span>
        </div>
        <table v-else class="min-w-full bg-white border-collapse">
          <!-- Table Header -->
          <thead class="uppercase">
            <tr class="bg-gray-700 text-white" :class="locale === 'en' ? 'text-left' : 'text-right'">
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">#</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_id') }}</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_image') }}</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_name') }}</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('sale_price') }}</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('quantity') }}</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('stock_status') }}</th>
              <th class="py-1 px-2 border-b border-gray-300 font-semibold">
                History
              </th>
            </tr>
          </thead>
          <!-- Table Body -->
          <tbody>
            <tr
              v-for="(stock, index) in stocks"
              :key="stock.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out"
              :class="locale === 'en' ? 'text-left' : 'text-right'"
            >
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">{{ index + 1 }}</td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">{{ stock.hashed_id }}</td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700 flex">
                <img :src="'/storage/' + stock.product_image" alt="Product Image" class="w-12 h-12 object-cover rounded-md">
              </td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">{{ stock.product_name }}</td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">{{ formatCurrency(stock.sales_price, settings.currency) }}</td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">{{ stock.quantity }}</td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">
                <span :class="getStockStatusClass(stock.stock_status)" class="text-white bg-green-500 rounded-full p-1">{{ stock.stock_status }}</span>
              </td>
              <td class="py-1 px-2 border-b border-gray-200 text-gray-700">
                <button @click="fetchHistory(stock)">
                  <div class="flex justify-center">
                    <ArrowPathIcon class="h-8 w-8" />
                  </div>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

                  <!-- Pagination Controls -->
  <div class="mt-4 p-2 flex justify-center space-x-2 hide-on-print">
    <!-- Previous Button -->
    <button 
        @click="goToPage(currentPage - 1)" 
        :disabled="currentPage === 1" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronRightIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronLeftIcon v-else class="h-5 w-5 text-gray-700" />
      </button>

      <!-- Page Number Display -->
      <span>{{ t('page') }} {{ currentPage }} {{ t('of') }} {{ totalPages }}</span>

      <!-- Next Button -->
      <button 
        @click="goToPage(currentPage + 1)" 
        :disabled="currentPage === totalPages" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronLeftIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronRightIcon v-else class="h-5 w-5 text-gray-700" />
      </button>
    </div>
    <div v-if="!loading && stocks.length === 0" class="py-5 text-center">
        <h1 class="text-xl text-center font-bold">{{ t('no_stock_yet') }}</h1>
    </div>

      <!-- ================= History ================ -->

  <Transition name="fade">
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="showHistoryModal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex justify-center items-center z-50">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">
            {{ $t('modal_purchase.purchaseHistoryFor') }}
            <span class="font-bold text-green-600 text-xxl">{{ currentProductName }}</span>
          </h3>
          <button @click="closeHistoryModal" class="text-gray-500 hover:text-gray-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto max-h-80 overflow-y-auto pr-2">
          <table class="min-w-full bg-white border-collapse">
            <thead class="uppercase text-sm">
              <tr class="bg-gray-700 text-white" :class="locale === 'fa' ? 'text-right' : 'text-left'">
                <th class="py-2 px-4 border-b border-gray-300 font-semibold">#</th>
                <th class="py-2 px-4 border-b border-gray-300 font-semibold">{{ $t('table_purchase.supplier') }}</th>
                <th class="py-2 px-4 border-b border-gray-300 font-semibold">{{ $t('table_purchase.purchasePrice') }}</th>
                <th class="py-2 px-4 border-b border-gray-300 font-semibold">{{ $t('table_purchase.quantity') }}</th>
                <th class="py-2 px-4 border-b border-gray-300 font-semibold">{{ $t('table_purchase.purchaseDate') }}</th>
              </tr>
            </thead>
            <tbody :class="locale === 'fa' ? 'text-right' : 'text-left'">
              <tr v-for="(purchase, index) in purchaseHistory" :key="purchase.id" class="hover:bg-gray-50 text-sm">
                <td class="py-2 px-4 border-b border-gray-200">{{ index + 1 }}</td>
                <td class="py-2 px-4 border-b border-gray-200">{{ purchase.supplier.name }}</td>
                <td class="py-2 px-4 border-b border-gray-200">{{ formatCurrency(purchase.purchase_price, settings.currency) }}</td>
                <td class="py-2 px-4 border-b border-gray-200">{{ purchase.quantity }}</td>
                <td class="py-2 px-4 border-b border-gray-200">{{ formatDate(purchase.purchase_date) }}</td>
              </tr>
              <tr v-if="purchaseHistory.length === 0">
                <td colspan="5" class="py-4 text-gray-500 text-center">
                  {{ $t('table_purchase.noHistoryFound') }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </Transition>

    </div>
</template>


<style scoped>
@media print {
  body * {
    visibility: hidden;
  }

  #printableTable, #printableTable * {
    visibility: visible;
  }

  #printableTable {
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
  }

  .hide-on-print {
    display: none !important;
  }
}
</style>