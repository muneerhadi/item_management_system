
<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/SystemAdmin/DashboardLayout.vue';
import { ref, computed, onMounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

defineOptions({
  layout: DashboardLayout,
});

const props = defineProps({
    salesSummary: Object,
    salesByCompany: Object,
    stockStatusSummary: Object,
    lowStockItems: Array,
    outOfStockItems: Array,
    purchasesReport: Array,
    topSellingProducts: Object,
    companies: Array,
    filters: Object,
    dateRange: Object,
}, ['userRole']);

const form = useForm({
    date_range: props.filters.date_range || 'today',
    company_id: props.filters.company_id || null,
    start_date: props.filters.start_date || props.dateRange.start,
    end_date: props.filters.end_date || props.dateRange.end,
});

const submit = () => {
    form.get(route('system-admin.reports.index'), {
        preserveState: true,
    });
};

const dateRangeOptions = [
    { value: 'today', label: 'Today' },
    { value: 'yesterday', label: 'Yesterday' },
    { value: 'this_week', label: 'This Week' },
    { value: 'last_week', label: 'Last Week' },
    { value: 'this_month', label: 'This Month' },
    { value: 'last_month', label: 'Last Month' },
    { value: 'this_year', label: 'This Year' },
    { value: 'custom', label: 'Custom Date Range' },
];

const showCustomDateRange = computed(() => form.date_range === 'custom');

//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//=======================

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
</script>


<template>
        <Head :title="t('reports_title')" />
      
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="px-4 sm:px-6 lg:px-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto" :class="locale === 'en' ? 'text-left' : 'text-right'">
                    <h1 class="text-2xl font-semibold text-gray-900">{{ t('reports_title') }}</h1>
                    <p class="mt-2 text-sm text-gray-700">{{ t('reports_description') }}</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-6 bg-white shadow rounded-lg p-4">
                <form @submit.prevent="submit">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="date_range" class="block text-sm font-medium text-gray-700">{{ t('filters.date_range') }}</label>
                            <select
                                id="date_range"
                                v-model="form.date_range"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                                :class="locale === 'en' ? 'text-left' : 'text-right'"
                            >
                                <option v-for="option in dateRangeOptions" :key="option.value" :value="option.value">
                                    {{ t(`date_range_options.${option.value}`) }}
                                </option>
                            </select>
                        </div>

                        <div v-if="showCustomDateRange">
                            <label for="start_date" class="block text-sm font-medium text-gray-700">{{ t('filters.start_date') }}</label>
                            <input
                                type="date"
                                id="start_date"
                                v-model="form.start_date"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            />
                        </div>

                        <div v-if="showCustomDateRange">
                            <label for="end_date" class="block text-sm font-medium text-gray-700">{{ t('filters.end_date') }}</label>
                            <input
                                type="date"
                                id="end_date"
                                v-model="form.end_date"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            />
                        </div>

                        <div>
                            <label for="company_id" class="block text-sm font-medium text-gray-700">{{ t('filters.company') }}</label>
                            <select
                                id="company_id"
                                v-model="form.company_id"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                                :class="locale === 'en' ? 'text-left' : 'text-right'"
                            >
                                <option :value="null">{{ t('filters.all_companies') }}</option>
                                <option v-for="company in companies" :key="company.id" :value="company.id">
                                    {{ company.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            :disabled="form.processing"
                        >
                            <span v-if="form.processing" class="mr-2">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            {{ t('filters.generate_report') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div :class="locale === 'en' ? 'ml-5 mr-0' : 'mr-5 ml-0'" class="w-0 flex-1">
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    {{ t('summary_cards.total_sales') }}
                                </dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">
                                       {{ formatCurrency(salesSummary.total_sales.toLocaleString(), settings.currency) }}
                                    </div>
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                                </svg>
                            </div>
                            <div :class="locale === 'en' ? 'ml-5 mr-0' : 'mr-5 ml-0'" class="w-0 flex-1">
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    {{ t('summary_cards.total_profit') }}
                                </dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">
                                       {{ formatCurrency(salesSummary.total_profit.toLocaleString(), settings.currency) }}
                                    </div>
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div :class="locale === 'en' ? 'ml-5 mr-0' : 'mr-5 ml-0'" class="w-0 flex-1">
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    {{ t('summary_cards.items_sold') }}
                                </dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">
                                       {{ salesSummary.total_items_sold.toLocaleString()}}
                                    </div>
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <div :class="locale === 'en' ? 'ml-5 mr-0' : 'mr-5 ml-0'" class="w-0 flex-1">
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    {{ t('summary_cards.avg_sale_value') }}
                                </dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">
                                       {{ formatCurrency(Math.round(salesSummary.average_sale || 0).toLocaleString(), settings.currency) }}
                                    </div>
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Sales by Company -->
                <div class="lg:col-span-2 bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ t('sections.sales_by_company') }}</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50" :class="locale === 'en' ? 'text-left' : 'text-right'">
                                    <tr>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.company') }}</th>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.total_sales') }}</th>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.total_profit') }}</th>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.transactions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="(companySales, companyId) in salesByCompany" :key="companyId">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ companies.find(c => c.id == companyId)?.name || 'Unknown Company' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ companySales.total_sales.toLocaleString() }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                           {{ companySales.total_profit.toLocaleString() }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ companySales.count.toLocaleString() }}
                                        </td>
                                    </tr>
                                    <tr v-if="Object.keys(salesByCompany).length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                                            {{ t('no_data.sales_data') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ t('sections.stock_status') }}</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="space-y-4">
                            <div v-for="(count, status) in stockStatusSummary" :key="status">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-500">{{ t(`status_labels.${status.toLowerCase().replace(' ', '_')}`) }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ count }} {{ t('units.items') }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 mt-1">
                                    <div
                                        class="h-2.5 rounded-full"
                                        :class="{
                                            'bg-red-500': status === 'Out of Stock',
                                            'bg-yellow-500': status === 'Low Stock',
                                            'bg-green-500': status === 'High stock'
                                        }"
                                        :style="{ width: `${(count / Object.values(stockStatusSummary).reduce((a, b) => a + b, 1)) * 100}%` }"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Top Selling Products -->
                <div class="bg-white shadow rounded-lg overflow-hidden lg:col-span-2">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ t('sections.top_selling_products') }}</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50" :class="locale === 'en' ? 'text-left' : 'text-right'">
                                    <tr>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.product') }}</th>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.quantity_sold') }}</th>
                                        <th scope="col" class="px-6 py-3  text-xs font-medium text-gray-500 uppercase tracking-wider">{{ t('table_headers.total_revenue') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="(product, productName) in topSellingProducts" :key="productName">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ productName }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ product.total_sold.toLocaleString() }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ product.total_revenue.toLocaleString() }}
                                        </td>
                                    </tr>
                                    <tr v-if="Object.keys(topSellingProducts).length === 0">
                                        <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">
                                            {{ t('no_data.top_products') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alerts -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ t('sections.low_stock_alerts') }}</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="item in lowStockItems" :key="item.id" class="py-3">
                                <div class="flex items-center space-x-4" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                                    <div class="flex-shrink-0">
                                        <img :src="'/storage/' + item.product_image" :alt="item.product_name" class="w-12 h-12 object-cover rounded-md">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ item.product_name }}
                                        </p>
                                        <p class="text-sm text-gray-500 truncate">
                                            {{ item.quantity }} {{ t('units.items') }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            {{ t('status_labels.low_stock') }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                            <li v-if="lowStockItems.length === 0" class="py-3 text-center text-sm text-gray-500">
                                {{ t('no_data.low_stock') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Third Row -->
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Out of Stock Items -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ t('sections.out_of_stock_items') }}</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="item in outOfStockItems" :key="item.id" class="py-3">
                                <div class="flex items-center space-x-4" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                                    <div class="flex-shrink-0">
                                        <img :src="'/storage/' + item.product_image" :alt="item.name" class="w-12 h-12 object-cover rounded-md">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ item.name }}
                                        </p>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            {{ item.sales_price }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            {{ t('status_labels.out_of_stock') }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                            <li v-if="outOfStockItems.length === 0" class="py-3 text-center text-sm text-gray-500">
                                {{ t('no_data.out_of_stock') }}
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Recent Purchases -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ t('sections.recent_purchases') }}</h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="purchase in purchasesReport.slice(0, 5)" :key="purchase.id" class="py-3">
                                <div class="flex items-center justify-between" :class="locale === 'en' ? '' : 'flex-row-reverse'">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ purchase.product?.name || 'Unknown Product' }}
                                            </p>
                                            <p class="text-sm text-gray-500 truncate">
                                                {{ new Date(purchase.purchase_date).toLocaleDateString() }}
                                            </p>
                                        </div>
                                    </div>
                                    <div :class="locale === 'en' ? 'text-right' : 'text-left'">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ purchase.quantity }} {{ t('units.units') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ purchase.purchase_price.toLocaleString() }} {{ t('units.each') }}
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li v-if="purchasesReport.length === 0" class="py-3 text-center text-sm text-gray-500">
                                {{ t('no_data.recent_purchases') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
</template>