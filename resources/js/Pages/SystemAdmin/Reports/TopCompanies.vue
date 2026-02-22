
<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/SystemAdmin/DashboardLayout.vue';
import CardState from '@/Components/SystemAdmin/CardState.vue';
import FilterBar from '@/Components/SystemAdmin/FilterBar.vue';
import CompanyCard from '@/Components/SystemAdmin/CompanyCard.vue';
import BarChart from '@/Components/SystemAdmin/BarChart.vue';


const props = defineProps({
    companies: Array,
    filters: Object,
    metrics: Array,
    timeRanges: Array,
    limits: Array
});

defineOptions({
  layout: DashboardLayout,
});

// Local filter state
const filters = ref({
    time_range: props.filters.time_range,
    metric: props.filters.metric,
    limit: props.filters.limit
});

// Chart data
const chartData = computed(() => {
    const metricLabel = props.metrics.find(m => m.value === filters.value.metric)?.label || 'Revenue';
   
    return {
        labels: props.companies.map(c => c.name),
        datasets: [{
            label: metricLabel,
            data: props.companies.map(c => {
                switch (filters.value.metric) {
                    case 'revenue': return c.total_revenue || 0;
                    case 'sales': return c.total_sales || 0;
                    case 'products': return c.total_products || 0;
                    case 'users': return c.users_count || 0;
                    default: return c.total_revenue || 0;
                }
            }),
            backgroundColor: '#3b82f6',
            borderColor: '#2563eb',
            borderWidth: 1
        }]
    };
});

// Handle filter change
const handleFilterChange = () => {
    router.get(route('system-admin.top-companies'), filters.value, {
        preserveState: true,
        replace: true
    });
};

// Format value based on metric
const formatValue = (value) => {
    switch (filters.value.metric) {
        case 'revenue':
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD'
            }).format(value);
        default:
            return new Intl.NumberFormat().format(value);
    }
};

// Get metric title
const getMetricTitle = () => {
    return props.metrics.find(m => m.value === filters.value.metric)?.label || 'Revenue';
};

// Get time range title
const getTimeRangeTitle = () => {
    return props.timeRanges.find(t => t.value === filters.value.time_range)?.label || 'This Month';
};

//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//=======================
import { useI18n } from 'vue-i18n';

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
        <Head :title="t('topCompaniesTitle')" />
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="px-4 sm:px-6 lg:px-8 w-full max-w-9xl mx-auto">

            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl text-slate-800 font-bold">
                    {{ t('topCompaniesTitle') }}
                </h1>
                <p class="text-sm text-slate-500 mt-2">
                    {{ t('topCompaniesDescription') }}
                </p>
            </div>

            <FilterBar class="mb-6">
                <template #filters>
                    <div class="flex flex-wrap items-center gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                {{ t('filterMetric') }}
                            </label>
                            <select
                                v-model="filters.metric"
                                @change="handleFilterChange"
                                class="form-select w-full md:w-48"
                            >
                                <option value="revenue">{{ t('metricRevenue') }}</option>
                                <option value="sales">{{ t('metricSales') }}</option>
                                <option value="products">{{ t('metricProducts') }}</option>
                                <option value="users">{{ t('metricUsers') }}</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                {{ t('filterTimeRange') }}
                            </label>
                            <select
                                v-model="filters.time_range"
                                @change="handleFilterChange"
                                class="form-select w-full md:w-48"
                            >
                                <option value="weekly">{{ t('timeRangeWeekly') }}</option>
                                <option value="monthly">{{ t('timeRangeMonthly') }}</option>
                                <option value="quarterly">{{ t('timeRangeQuarterly') }}</option>
                                <option value="yearly">{{ t('timeRangeYearly') }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                {{ t('filterShowTop') }}
                            </label>
                            <select
                                v-model="filters.limit"
                                @change="handleFilterChange"
                                class="form-select w-full md:w-24"
                            >
                                <option v-for="limit in limits" :key="limit" :value="limit">
                                    {{ limit }}
                                </option>
                            </select>
                        </div>
                    </div>
                </template>
            </FilterBar>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <CardState
                    v-if="companies.length > 0"
                    :title="t('statTopCompany', { metric: getMetricTitle() })"
                    :value="formatValue(companies[0][filters.metric === 'revenue' ? 'total_revenue' :
                                            filters.metric === 'sales' ? 'total_sales' :
                                            filters.metric === 'products' ? 'total_products' : 'users_count'])"
                    :subtitle="companies[0].name"
                    icon="ri-trophy-line"
                    color="bg-emerald-500"
                />

                <CardState
                    :title="t('statTotal', { metric: getMetricTitle() })"
                    :value="formatValue(companies.reduce((sum, company) => sum +
                        (filters.metric === 'revenue' ? company.total_revenue :
                         filters.metric === 'sales' ? company.total_sales :
                         filters.metric === 'products' ? company.total_products : company.users_count), 0))"
                    :subtitle="t('statAcrossCompanies', { count: companies.length })"
                    icon="ri-line-chart-line"
                    color="bg-blue-500"
                />

                <CardState
                    v-if="companies.length > 1"
                    :title="t('statAverage', { metric: getMetricTitle() })"
                    :value="formatValue(companies.reduce((sum, company) => sum +
                        (filters.metric === 'revenue' ? company.total_revenue :
                         filters.metric === 'sales' ? company.total_sales :
                         filters.metric === 'products' ? company.total_products : company.users_count), 0) / companies.length)"
                    :subtitle="t('statPerCompany')"
                    icon="ri-function-line"
                    color="bg-amber-500"
                />

                <CardState
                    :title="t('statTimeRange')"
                    :value="getTimeRangeTitle()"
                    :subtitle="t('statCurrentFilter')"
                    icon="ri-time-line"
                    color="bg-purple-500"
                />
            </div>

            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    {{ t('chartTitle', { metric: getMetricTitle() }) }}
                </h3>
                <div class="h-80">
                    <BarChart
                        v-if="companies.length > 0"
                        :data="chartData"
                        :options="chartOptions"
                    />
                    <div v-else class="h-full flex items-center justify-center text-slate-400">
                        {{ t('chartNoData') }}
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-4 py-5 sm:px-6 border-b border-slate-200">
                    <h3 class="text-lg font-semibold leading-6 text-slate-800">
                        {{ t('companyListTitle', {
                            limit: filters.limit,
                            metric: getMetricTitle(),
                            timeRange: getTimeRangeTitle()
                        }) }}
                    </h3>
                </div>

                <ul v-if="companies.length > 0" class="divide-y divide-slate-700">
                    <li v-for="(company, index) in companies" :key="company.id">
                        <CompanyCard
                            :company="company"
                            :rank="index + 1"
                            :metric="filters.metric"
                            :value="filters.metric === 'revenue' ? company.total_revenue :
                                    filters.metric === 'sales' ? company.total_sales :
                                    filters.metric === 'products' ? company.total_products : company.users_count"
                        />
                    </li>
                </ul>

                <div v-else class="p-6 text-center text-slate-500">
                    {{ t('companyListNoResults') }}
                </div>
            </div>
        </div>
</template>