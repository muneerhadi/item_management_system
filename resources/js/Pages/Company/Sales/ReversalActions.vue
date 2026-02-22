<script setup>
import { ref,watch, onMounted, computed } from 'vue';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';

defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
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
const pendingReversals = ref([]);

const fetchPendingReversals = async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/pending-reversals');
    pendingReversals.value = response.data;

  } catch (error) {
    console.error('Error fetching pending reversals:', error);
  }
};


const isModalOpen = ref(false);
const saleToApprove = ref(null);
const openApproveModal = (id) => {
  saleToApprove.value = id; // Store the ID of the category to delete
  isModalOpen.value = true; // Show the modal
};
const closeApproveModal = () => {
  isModalOpen.value = false; // Hide the modal
  saleToApprove.value = null; // Reset the category ID
};
const approveReversal = async () => {
  if (!saleToApprove.value) return;
    const response = await axios.post(`http://127.0.0.1:8000/api/approve-reversal/${saleToApprove.value}`);
    if (response.data.success) {
      isModalOpen.value = false;
      fetchPendingReversals();
      toast.success('Reversal approved successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
    }
};

onMounted(() => {
  fetchPendingReversals();
});
</script>


<template>
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="p-1 text-center rounded-md mb-2">
  <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
      <h1 class="text-2xl font-semibold text-gray-800">{{ t('reverse_action') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_reverse_action') }}</h4>
    </div>

    <!-- Search Input (stacked on small screens) -->
      <div class="w-full lg:w-96 relativet">
        <!-- Search Input with Icon -->
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="t('search_reverse_action')"
          class="border border-blue-500 rounded-lg px-10 py-2 w-full"
        />
      </div>

  </div>
</div>



      
      <div>
      <table class="min-w-full bg-white border-collapse">
        <!-- Table Header -->
        <thead>
          <tr class="bg-gray-700 text-white">
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_name') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('sale_price') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('quantity') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('sale_date') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('users_id') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('reverse_date') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('status') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('reason') }}</th>
            <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('action') }}</th>
          </tr>
        </thead>
        <!-- Table Body -->
        <tbody>
          <tr
              v-for="row in pendingReversals"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
            >
              <td class="py-2 px-2 border-b">{{ row.product_name }}</td>
              <td class="py-2 px-2 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
              <td class="py-2 px-2 border-b">{{ row.quantity}}</td>
              <td class="py-2 px-2 border-b text-sm">{{ row.sale_date}}</td>
              <td class="py-2 px-2 border-b">{{ row.user_id}}</td>
              <td class="py-2 px-2 border-b">{{ row.reverse_date}}</td>
              <td class="py-2 px-2 border-b"><span class="bg-yellow-200 rounded-full p-2">{{ row.status}}</span></td>
              <td class="py-2 px-2 border-b">{{ row.reason}}</td>
              <td class="py-2 px-2 border-b">
                <button @click="openApproveModal(row.id)" class="bg-green-500 text-white px-1 py-2 rounded-lg">{{ t('approve') }}</button>
              </td>
          </tr>
        </tbody>
      </table>
      <div v-if="pendingReversals.length === 0" class="text-center py-5">
        <h1 class="text-xl font-bold">{{ t('no_sale_to_approve') }}</h1>
      </div>
    </div>

    <footer class="bg-gray-800 text-white py-5 mt-5 rounded-lg">
      <!-- Copyright -->
      <div class="text-center border-gray-700">
        <p class="text-gray-400">&copy; {{ new Date().getFullYear() }} Item System. All rights reserved.</p>
      </div>
  </footer>
    <transition name="fade">
      <div
        v-if="isModalOpen"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      >
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h2 class="text-xl font-bold mb-4">{{ t('confirm_approve') }}</h2>
          <p>{{ t('approve_message') }}</p>
          <div class="mt-4 flex justify-end space-x-4">
            <button
              @click="approveReversal"
              class="px-4 py-2 mx-2 bg-red-500 text-white rounded hover:bg-red-600"
            >
              {{ t('yes') }}
            </button>
            <button
              @click="closeApproveModal"
              class="px-4 py-2 mx-2 bg-gray-300 rounded hover:bg-gray-400"
            >
              {{ t('no') }}
            </button>
          </div>
        </div>
      </div>
    </transition>
</template>
