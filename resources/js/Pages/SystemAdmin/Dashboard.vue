<script setup>
import { ref, onMounted } from 'vue';
import DashboardLayout from '@/Pages/SystemAdmin/DashboardLayout.vue';
import SalesChart from '@/Pages/SystemAdmin/GraphReports/SalesChart.vue'; // Import the chart component
import SalesGraph from '@/Pages/SystemAdmin/GraphReports/SalesGraph.vue';
import { useI18n } from 'vue-i18n';


import {
    UserIcon,
    ClockIcon, 
    BuildingOfficeIcon, 
    UserGroupIcon, 
    UserCircleIcon, 
    CurrencyDollarIcon,
    ReceiptPercentIcon,
} from '@heroicons/vue/20/solid';

defineOptions({
  layout: DashboardLayout,
});

defineProps(['userRole']);

//========= Date and Time =======

const currentDateTime = ref('');

// Function to update both date and time
const updateCurrentDateTime = () => {
    const now = new Date();
    const options = {
        weekday: 'long', // Day of the week
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true // AM/PM format
    };
    currentDateTime.value = now.toLocaleString([], options);
};

onMounted(() => {
    updateCurrentDateTime(); // Initialize date and time
    setInterval(updateCurrentDateTime, 1000); // Update every second
});
// Reactive variable to store user count and sales data
const companyCount = ref(0);
const loading = ref(true);

// Fetch user count from the API
const fetchUserCount = async () => {
    try {
        const response = await fetch('http://127.0.0.1:8000/api/comp-count');
        const text = await response.text();
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const data = JSON.parse(text);
        companyCount.value = data.count;
    } catch (error) {
        console.error('Error fetching company count:', error);
    } finally{
        loading.value = false;
    }
};


const allUserCount = ref(0);

// Fetch users from the API
onMounted(async () => {
    try {
        const response = await fetch('http://localhost:8000/api/all_user-count'); // Full URL
        const text = await response.text();
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const data = JSON.parse(text);
        allUserCount.value = data.count;
    } catch (error) {
        console.error("Error fetching users:", error);
    } finally{
        loading.value = false;
    }
});

// Fetch user count on component mount
onMounted(fetchUserCount);

//===========================================  Total Transactions

const totalTransaction = ref([]);

const fetchTotalTransactions = async () => {
    try {
        const response = await fetch('http://localhost:8000/api/total-transactions'); // Full URL
        const text = await response.text();
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const data = JSON.parse(text);
        totalTransaction.value = data.count;
    } catch (error) {
        console.error("Error fetching users:", error);
    } finally{
        loading.value = false;
    }
}
onMounted(fetchTotalTransactions);

//===========================================
const activeUserCount = ref(0);

// Fetch user count from the API
const fetchActiveUserCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/system-active-user-count');
    const text = await response.text();
    const data = JSON.parse(text);
    activeUserCount.value = data.active_users;
  } catch (error) {
    console.error('Error fetching user count:', error);
  }
};

onMounted(() => {
  fetchActiveUserCount();
});


//===================== Currency and language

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
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'">
            <div class="flex lg:flex-row flex-col justify-between px-2 py-2 text-center rounded-md mb-5">
            <!-- First Row -->
            <div class="flex lg:flex-row flex-col items-center space-x-3 my-auto">
                <h1 class="text-3xl font-semibold text-gray-800">{{ $t('welcome') }}</h1>
                <UserIcon class="h-9 w-9" />
                <h1 class="text-2xl font-semibold text-gray-800">{{ $page.props.auth.user.name }}</h1>
            </div>
            <div class="my-auto">
              <h1 class="text-lg font-bold">{{ currentDateTime }}</h1>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-4 rounded-lg">
            <!-- Users Card -->
            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-blue-100/70 via-purple-500/70 to-black-700/70 bg-gray-800">
                <BuildingOfficeIcon class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $t('total_companies') }}</h2>
                    <p v-if="loading" class="text-white">{{ $t('loading') }}</p>
                    <p v-else class="text-lg text-gray-300">{{ companyCount }}</p>
                </div>
            </div>

            <!-- Stocks Card -->
            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-blue-100/70 via-purple-500/70 to-black-700/70 bg-gray-800">
                <UserGroupIcon class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $t('total_users') }}</h2>
                    <p v-if="loading" class="text-white">{{ $t('loading') }}</p>
                    <p v-else class="text-lg text-gray-300">{{ allUserCount }}</p>
                </div>
            </div>

            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-blue-100/70 via-purple-500/70 to-black-700/70 bg-gray-800">
                <UserIcon alt="Users" class="h-12 w-12 text-white mx-auto mt-3"/>
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $t('active_users') }}</h2>
                    <p v-if="loading" class="text-white">{{ $t('loading') }}</p>
                    <p v-else class="text-lg text-gray-300">{{ activeUserCount }}</p>
                </div>
            </div>

            <!-- Total Transactions Card -->
            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ReceiptPercentIcon class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $t('total_transactions') }}</h2>
                    <p v-if="loading" class="text-white">{{ $t('loading') }}</p>
                    <p v-else class="text-lg text-gray-300">{{ totalTransaction }}</p>
                </div>
            </div>
        </div>

        <div class="flex-row p-5 rounded">
            <div>
              <SalesChart :salesData="salesData" :labels="labels" class=""/>
            </div>
            <div class="">
              <SalesGraph :salesData="salesData" :labels="labels" class=""/>
            </div>
        </div>
        </div>
</template>