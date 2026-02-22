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

const allReversalLogs = ref([]);

const fetchAllReversalLogs = async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/all-reversal-logs');
    allReversalLogs.value = response.data;
  } catch (error) {
    console.error('Error fetching pending reversals:', error);
  }
};

onMounted(() => {
  fetchAllReversalLogs();
});

const searchQuery = ref('');
const filteredReversals = computed(() => {
  if (!searchQuery.value) return allReversalLogs.value;
  const query = searchQuery.value.toLowerCase();
  return allReversalLogs.value.filter(log =>
    log.product_name.toLowerCase().includes(query)
  );
});
//===========================================

</script>


<template>
      <div :dir="locale === 'en' ? 'ltr' : 'rtl'"  class="flex-1 overflow-auto">
    <div class="p-1 text-center rounded-md mb-2">
  <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
      <h1 class="text-2xl font-semibold text-gray-800">{{ t('reversal_log') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_reversal_log') }}</h4>
    </div>

    <!-- Search Input (stacked on small screens) -->
      <div class="w-full lg:w-96 relativet">
        <!-- Search Input with Icon -->
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="t('search_reversal_log')"
          class="border border-blue-500 rounded-lg px-10 py-2 w-full"
        />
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
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_image') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('sale_price') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('quantity') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('users_id') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('reverse_date') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('reason') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('status') }}</th>
      </tr>
    </thead>
    <!-- Table Body -->
    <tbody>
      <tr
          v-for="(row, index) in filteredReversals"
          :key="row.id"
          class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
        >
          <td class="py-2 px-4 border-b">{{ index + 1 }}</td>
          <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
          <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
          <td class="py-2 px-4 border-b">{{ row.quantity}}</td>
          <td class="py-2 px-4 border-b">{{ row.user_id}}</td>
          <td class="py-2 px-4 border-b">{{ row.reverse_date}}</td>
          <td class="py-2 px-4 border-b">{{ row.reason }}</td>
          <td class="py-2 px-4 border-b"><span class="text-white bg-green-500 rounded-full p-2 whitespace-nowrap">{{ row.status }}</span></td>
      </tr>
    </tbody>
  </table>
  <div v-if="allReversalLogs.length === 0" class="text-center py-5">
      <h1 class="text-xl font-bold">{{ t('no_reversal_log') }}</h1>
  </div>
</div>
</div>
<footer class="bg-gray-800 text-white py-5 mt-5 rounded-lg">
      <!-- Copyright -->
      <div class="text-center border-gray-700">
        <p class="text-gray-400">&copy; {{ new Date().getFullYear() }} Item System. All rights reserved.</p>
      </div>
  </footer>
</template>
