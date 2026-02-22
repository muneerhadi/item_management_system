// --- FRONTEND (Vue) ---
<script setup>
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
const Sales = ref([]);
const startDate = ref('');
const endDate = ref('');
const productName = ref('');
const isFullyPaid = ref('');
const uniqueProductNames = ref([]);

const fetchSales = async () => {
    try {
        const response = await axios.get('/api/sale-items');
        Sales.value = response.data;
        extractUniqueProductNames();
    } catch (error) {
        console.error('Error fetching sales:', error);
    }
};

const filterSales = async () => {
    if (!startDate.value || !endDate.value) {
        alert('Please select both start and end dates.');
        return;
    }
    try {
        const response = await axios.post('/api/sale-items/filter', {
            start_date: startDate.value,
            end_date: endDate.value,
            product_name: productName.value,
            is_fully_paid: isFullyPaid.value
        });
        Sales.value = response.data;
    } catch (error) {
        console.error('Error filtering sales:', error);
    }
};

const extractUniqueProductNames = () => {
    const names = [...new Set(Sales.value.map(item => item.product_name))];
    uniqueProductNames.value = names;
};

onMounted(fetchSales);

const settings = ref({ currency: '', language: '' });
const { t, locale } = useI18n();

onMounted(async () => {
    try {
        const response = await axios.get('/api/system-settings');
        if (response.data) {
            settings.value = response.data;
            locale.value = settings.value.language;
        }
    } catch (error) {
        console.error(error);
    }
});

const formatCurrency = (amount, currency) => {
    return currency === 'AF' ? `${amount}${currency}` : `${currency}${amount}`;
};
</script>

<template>
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="mt-5 rounded">
      <!-- Filters -->
      <div class="flex flex-wrap gap-4 mb-4">
        <div class="flex items-center">
          <h3 class="font-bold px-3">{{ t('from') }}</h3>
          <input type="date" v-model="startDate" class="border p-2 rounded" />
        </div>
        <div class="flex items-center">
          <h3 class="font-bold px-3">{{ t('to') }}</h3>
          <input type="date" v-model="endDate" class="border p-2 rounded" />
        </div>
        <div class="flex items-center">
          <h3 class="font-bold px-3">{{ t('product_name') }}</h3>
          <select v-model="productName" class="border p-2 rounded">
            <option value="">{{ t('all') }}</option>
            <option v-for="name in uniqueProductNames" :key="name" :value="name">{{ name }}</option>
          </select>
        </div>
        <div class="flex items-center">
          <h3 class="font-bold px-3">{{ t('payment_status') }}</h3>
          <select v-model="isFullyPaid" class="border p-2 rounded">
            <option value="">{{ t('all') }}</option>
            <option value="1">{{ t('fully_paid') }}</option>
            <option value="0">{{ t('partial_paid') }}</option>
          </select>
        </div>
        <button @click="filterSales" class="bg-blue-500 text-white px-4 py-2 rounded">{{ t('filter') }}</button>
        <button Onclick="window.location.reload()" class="bg-blue-500 text-white px-4 py-2 rounded">{{ t('reset') }}</button>
      </div>

      <!-- Table -->
      <table v-if="Sales.length > 0" class="min-w-full bg-white shadow-md rounded">
        <thead>
          <tr class="bg-gray-200 text-dark">
            <th class="py-2 px-4">#</th>
            <th class="py-2 px-4">{{ t('product_name') }}</th>
            <th class="py-2 px-4">{{ t('sale_price') }}</th>
            <th class="py-2 px-4">{{ t('quantity') }}</th>
            <th class="py-2 px-4">{{ t('total_price') }}</th>
            <th class="py-2 px-4">{{ t('profit') }}</th>
            <th class="py-2 px-4">{{ t('sale_date') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(row, index) in Sales" :key="row.id" class="hover:bg-purple-50 transition text-center">
            <td class="py-2 px-4 border-b">{{ index + 1 }}</td>
            <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
            <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
            <td class="py-2 px-4 border-b">{{ row.quantity }}</td>
            <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_price, settings.currency) }}</td>
            <td class="py-2 px-4 border-b">{{ formatCurrency(row.profit, settings.currency) }}</td>
            <td class="py-2 px-4 border-b">{{ row.sale_date }}</td>
          </tr>
        </tbody>
      </table>
      <div class="p-4 flex justify-center" v-if="Sales.length === 0">
        <h1 class="text-xl font-bold">{{ t('no_product_in_date') }}</h1>
      </div>
    </div>
</template>
