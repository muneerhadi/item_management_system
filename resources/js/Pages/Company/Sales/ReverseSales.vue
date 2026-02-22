<script setup>
import { ref,watch, onMounted, computed } from 'vue';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
const toast = useToast();

defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};
//============================ Currency and Language


const settings = ref({
  currency: '',
  language: ''
});
const { t, locale } = useI18n();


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

const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
}

//================

const allProductSales = ref([]);

const fetchAllProducts = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/all-product-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      allProductSales.value = data.message; // Paginated products are inside `data`
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

onMounted(()=>{
    fetchAllProducts();
});

//===========================================

const isReversalModalOpen = ref(false);
const selectedProduct = ref({});
const reversalReason = ref('');

const openReversalModal = (product) => {
  selectedProduct.value = product;
  isReversalModalOpen.value = true;
};

const closeReversalModal = () => {
  isReversalModalOpen.value = false;
  reversalReason.value = '';
};

const submitReversal = async () => {
  try {
    const response = await axios.post('http://127.0.0.1:8000/api/reverse-sale', {
      product_id: selectedProduct.value.id,
      reason: reversalReason.value,
    });
    if (response.data.success) {
      closeReversalModal();
      fetchAllProducts();
      toast.success('Sale reversed successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
    }
  } catch (error) {
    console.error('Error submitting reversal:', error);
    alert('Failed to submit reversal request.');
  }
};
</script>


<template>
      <div :dir="locale === 'en' ? 'ltr' : 'rtl'"  class="flex-1 overflow-auto">
    <div class="p-1 text-center rounded-md mb-2">
  <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
      <h1 class="text-2xl font-semibold text-gray-800">{{ t('reverse_sale') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_reverse_sale') }}</h4>
    </div>

  </div>
</div>


<div class="overflow-x-auto bg-white shadow-lg rounded-lg">
  <!-- Show loading message when data is being fetched -->
  <div v-if="loading" class="text-center py-4 text-gray-600">
    <span>
      {{ t('loading') }}
    </span>

  </div id="printableTable">
  <table v-else class="min-w-full bg-white border-collapse">
    <!-- Table Header -->
    <thead>
      <tr class="bg-gray-700 text-white">
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">#</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_name') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('sale_price') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('quantity') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold hide-on-print">{{ t('total_price') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold hide-on-print">{{ t('profit') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold hide-on-print">{{ t('sale_date') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold hide-on-print">{{ t('action') }}</th>
      </tr>
    </thead>
    <!-- Table Body -->
    <tbody>
      <tr
          v-for="(row, index) in allProductSales"
          :key="row.id"
          class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
        >
          <td class="py-2 px-4 border-b">{{ index + 1 }}</td>
          <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
          <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
          <td class="py-2 px-4 border-b">{{ row.quantity}}</td>
          <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_price, settings.currency) }}</td>
          <td class="py-2 px-4 border-b">{{ formatCurrency(row.profit, settings.currency) }}</td>
          <td class="py-2 px-4 border-b">{{ row.sale_date}}</td>
          <td class="py-2 px-4 border-b">
            <button @click="openReversalModal(row)"><span class="bg-pink-800 rounded-lg p-1 text-white font-bold shadow-lg">{{ t('reverse') }}</span></button>
          </td>
      </tr>
    </tbody>
  </table>
  <div v-if="allProductSales.length === 0" class="text-center py-5">
      <h1 class="text-xl font-bold">{{ t('no_sale_to_reverse') }}</h1>
  </div>
</div>
</div>

<footer class="bg-gray-800 text-white py-5 mt-5 rounded-lg">
      <!-- Copyright -->
      <div class="text-center border-gray-700">
        <p class="text-gray-400">&copy; {{ new Date().getFullYear() }} Item System. All rights reserved.</p>
      </div>
  </footer>

<!-- Reversal Modal -->
<div v-if="isReversalModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
  <div class="bg-white p-6 rounded-lg w-1/3">
    <h2 class="text-lg font-semibold mb-4">{{ t('reverse_sale') }}</h2>
    <div class="mb-4">
      <p><strong>{{ t('product_name') }}:</strong> {{ selectedProduct.product_name }}</p>
      <p><strong>{{ t('quantity') }}:</strong> {{ selectedProduct.quantity }}</p>
      <p><strong>{{ t('sale_price') }}:</strong> {{ formatCurrency(selectedProduct.sales_price, settings.currency) }}</p>
      <p><strong>{{ t('total_price') }}:</strong> {{ formatCurrency(selectedProduct.total_price, settings.currency) }}</p>
    </div>
    <textarea
      v-model="reversalReason"
      :placeholder="t('enter_reason')"
      class="w-full p-2 border rounded-lg"
      rows="3"
    ></textarea>
    <div class="mt-4 flex justify-end">
      <button @click="closeReversalModal" class="mx-2 px-4 py-2 bg-gray-500 text-white rounded-lg">{{ t('cancel') }}</button>
      <button @click="submitReversal" class="px-4 py-2 bg-red-600 text-white rounded-lg">{{ t('reverse') }}</button>
    </div>
  </div>
</div>
</template>


