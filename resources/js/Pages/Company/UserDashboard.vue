<script setup>
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watchEffect } from 'vue';
import axios from 'axios';
import SalesChart from '@/Components/Reports/BasicReport/SalesChart.vue'; // Import the chart component
import SalesGraph from '@/Components/Reports/BasicReport/SalesGraph.vue';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import notificationSound from '@/assets/viber_message.mp3';
import { useI18n } from 'vue-i18n';

import {
  UserIcon,
  UserGroupIcon,
  UserCircleIcon,
  CubeIcon,
  ClockIcon,
  ArchiveBoxIcon,
  ShoppingCartIcon,
  ShoppingBagIcon,
  ChartBarIcon,
  DocumentTextIcon,
  CogIcon,
  ExclamationCircleIcon,
  CurrencyDollarIcon,
  CalendarIcon,
  ChartPieIcon,
  BanknotesIcon,
  PlusCircleIcon,
  ArrowTrendingDownIcon,
  ArrowTrendingUpIcon,
} from '@heroicons/vue/20/solid';



defineOptions({
  layout: UserDashboardLayout,
});

defineProps(['userRole']);
const { props } = usePage();


//========= Date and Time =======
const labels = ref([]);
const salesData = ref([]);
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

// Make userRole reactive and update it with usePage properties
const userRole = ref(props.userRole);
watchEffect(() => {
  userRole.value = props.userRole; // Ensure it's updated whenever props change
});

// Define admin status based on userRole
const isAdmin = computed(() => userRole.value === 'admin');
const isSalePerson = computed(() => userRole.value === 'sale_person');
const isPurchasePerson = computed(() => userRole.value === 'purchase_person');

//==================================================
const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};



// User count
const userCount = ref(0);

// Fetch user count from the API
const fetchUserCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/user-count');
    const text = await response.text();
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    const data = JSON.parse(text);
    userCount.value = data.count;
  } catch (error) {
    console.error('Error fetching user count:', error);
  }
};

onMounted(() => {
  fetchUserCount();
});

//==================
const activeUserCount = ref(0);

// Fetch user count from the API
const fetchActiveUserCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/active-user-count');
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

//======================================
const activeUserList = ref([]);

// Fetch user count from the API
const fetchActiveUserList = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/users-list');
    activeUserList.value = await response.json();
  } catch (error) {
    console.error('Error fetching user count:', error);
  }
};

onMounted(() => {
  fetchActiveUserList();
});

//==================================================

// Category count
const categoryCount = ref(0);

// Fetch category count from the API
const fetchCategoryCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/category-count');
    const text = await response.text();
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    const data = JSON.parse(text);
    categoryCount.value = data.count;
  } catch (error) {
    console.error('Error fetching category count:', error);
  }
};

onMounted(() => {
  fetchCategoryCount();
});


//================== Medicine Type Count

// Medicine Count count
const medicineTypeCount = ref(0);

// Fetch category count from the API
const fetchMedicineTypeCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/medicine-type-count');
    const text = await response.text();
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    const data = JSON.parse(text);
    medicineTypeCount.value = data.count;
  } catch (error) {
    console.error('Error fetching medicine-type count:', error);
  }
};

onMounted(() => {
  fetchMedicineTypeCount();
});

//========================================   System Notification for expired products ==========

// Expired products count

// const expiredProductsCount = ref(0);
// const toast = useToast();

// // Request permission for notifications
// const requestNotificationPermission = async () => {
//   if ('Notification' in window) {
//     const permission = await Notification.requestPermission();
//     return permission === 'granted';
//   }
//   return false;
// };

// // Show system notification
// const showSystemNotification = (message) => {
//   if ('Notification' in window && Notification.permission === 'granted') {
//     new Notification('Expired Products Alert', {
//       body: message,
//       icon: '⚠️', // Optional: Add an icon for the notification
//     });
//   }
// };

// // Fetch expired products count from the API
// const fetchExpiredProductsCount = async () => {
//   try {
//     const response = await fetch('http://127.0.0.1:8000/api/expire-count');
//     const text = await response.text();
//     if (!response.ok) {
//       throw new Error('Network response was not ok');
//     }
//     const data = JSON.parse(text);
//     expiredProductsCount.value = data.expired_products_count;

//     // Show toast
//     toast.info(`There are ${expiredProductsCount.value} expired products`, {
//       position: 'top-right',
//       timeout: 3000,
//       closeOnClick: true,
//       pauseOnFocusLoss: true,
//       pauseOnHover: true,
//       icon: '⚠️', // Custom icon
//       className: 'bg-yellow text-black',
//     });

//     // Show system notification (with system sound)
//     const message = `${expiredProductsCount.value} products have expired`;
//     showSystemNotification(message);
//   } catch (error) {
//     console.error('Error fetching expired products count:', error);
//   }
// };

// onMounted(async () => {
//   // Request notification permission when the component mounts
//   await requestNotificationPermission();
//   fetchExpiredProductsCount();
// });

//================================================== Custom Notification for expired product

// Expired products count
const expiredProductsCount = ref(0);
const toast = useToast();

// Function to play sound
const playNotificationSound = () => {
  const audio = new Audio(notificationSound); // Update the path to your sound file
  audio.play().catch(error => console.error('Error playing sound:', error));
};

// Fetch expired products count from the API
const fetchExpiredProductsCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/expire-count');
    const text = await response.text();
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    const data = JSON.parse(text);
    expiredProductsCount.value = data.expired_products_count;
    if(expiredProductsCount.value > 0){
          toast.error(`There are ( ${expiredProductsCount.value} ) expired products`);
          playNotificationSound();
        };
  } catch (error) {
    console.error('Error fetching expired products count:', error);
  }
};

onMounted(() => {
  fetchExpiredProductsCount();
});


/////////////////////////////////////////////////////////////// Purchase count

// Purchased products count
const purchasedProductsCount = ref(0);

const fetchPurchasedProductsCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/purchased-count');
    const text = await response.text();
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    const data = JSON.parse(text);
    purchasedProductsCount.value = data.purchased_products_count;
  } catch (error) {
    console.error('Error fetching expired products count:', error);
  }
};

onMounted(() => {
  fetchPurchasedProductsCount();
});

//==================================================

// Expired products count
const stockedProductsCount = ref(0);

// Fetch expired products count from the API
const fetchStockedProductsCount = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/stocked-count');
    const text = await response.text();
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    const data = JSON.parse(text);
    stockedProductsCount.value = data.stocked_products_count;
  } catch (error) {
    console.error('Error fetching expired products count:', error);
  }
};

onMounted(() => {
  fetchStockedProductsCount();
});

//==================================================

const lowStocks = ref(0);

// Fetch stocks from API
const fetchLowStocks = async () => {
    try {
      const response = await fetch('http://127.0.0.1:8000/api/low-stocks');
        const text = await response.text();
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        const data = JSON.parse(text);
        lowStocks.value = data.low_stock_count;
        if(lowStocks.value > 0){
          toast.info(`There are ( ${lowStocks.value} ) low stock items`);
          playNotificationSound();
        }; 
    } catch (error) {
        console.error('Error occurred while fetching stocks:', error);
    }
};

// Fetch stocks on component mount
onMounted(fetchLowStocks);

//===========================================

const highStocks = ref(0);

// Fetch stocks from API
const fetchHighStocks = async () => {
    try {
      const response = await fetch('http://127.0.0.1:8000/api/high-stocks');
        const text = await response.text();
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        const data = JSON.parse(text);
        highStocks.value = data.high_stock_count;
    } catch (error) {
        console.error('Error occurred while fetching stocks:', error);
    }
};

// Fetch stocks on component mount
onMounted(fetchHighStocks);

//====================================================


// Total products count
const totalProductsCount = ref(0);
const loading = ref(true); // For showing a loading indicator
const error = ref(null); // For error handling

// Fetch total products count from the API
const fetchTotalProductsCount = async () => {
  try {
    const response = await axios.get('/api/product-count');
    totalProductsCount.value = response.data.total_products_count; // Extract count from API response
  } catch (err) {
    error.value = 'Failed to fetch total products count. Please try again later.';
    console.error('Error fetching total products count:', err.response || err);
  } finally {
    loading.value = false; // Stop the loading indicator
  }
};

onMounted(() => {
  fetchTotalProductsCount();
});

//=================================


const recentSales = ref([]);

const fetchRecentSales = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/recent-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      recentSales.value = data.message; // Paginated products are inside `data`
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

onMounted(()=>{
  fetchRecentSales();
});

//==================================================

const bestFiveSale = ref([]);

const fetchProducts = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/five-best-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      bestFiveSale.value = data.message; // Paginated products are inside `data`
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  } finally {
    loading.value = false;  // Stop loading once data is fetched
  }
};

onMounted(()=>{
  fetchProducts();
});

//====================================== Today, Current Month and All Sales
const totalTodaySales = ref([]);
const currentMonthSalesMoney = ref([]);
const allSalesMoney = ref({});
const fetchSalesMoney = async () => {
  try {
    const responseDay = await fetch(`http://127.0.0.1:8000/api/total-today-sales`);
    const responseMonth = await fetch(`http://127.0.0.1:8000/api/current-month-sales`);
    const responseAll = await fetch(`http://127.0.0.1:8000/api/all-sales`);
    if(responseMonth.ok || responseAll.ok || responseDay.ok){
      totalTodaySales.value = await responseDay.json();
      currentMonthSalesMoney.value = await responseMonth.json();
      allSalesMoney.value = await responseAll.json();
      
    }
  }catch(error){
    console.error('Error fetching data');
  }
}
onMounted(fetchSalesMoney);

//=====================================================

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

//====================


const pendingReversals = ref([]);

const fetchPendingReversals = async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/pending-reversals');
    pendingReversals.value = response.data;

    if(pendingReversals.value && pendingReversals.value.length > 0 && userRole.value === 'admin'){
      toast.info('Some pending reversals are waiting to be approved.', {
        timeout: 4000,
        closeOnClick: true,
        pauseOnHover: true,
      });
    }
  } catch (error) {
    console.error('Error fetching pending reversals:', error);
  }
};
onMounted(() => {
  fetchPendingReversals();
});
</script>



<template>
        <!-- Existing Content -->
        <div class="flex flex-row justify-between px-2 py-2 text-center rounded-md mb-2">
            <!-- First Row -->
            <div class="flex flex-row">
              <div class="flex items-center space-x-3 my-auto">
                <h1 class="text-3xl font-semibold text-gray-800 mx-2">{{ t('welcome') }}</h1>
                <UserIcon class="h-9 w-9 mx-2" />
                <h1 class="text-2xl font-semibold text-gray-800">{{ $page.props.auth.user.name }}</h1>
            </div>
            <!-- Second Row -->
            <div class="flex items-center mx-2 ">
                <p class="font-bold">
                        {{ t('logged_in_as') }} 
                        <span class="text-red-600 font-bold text-lg">{{ userRole }}</span>
                    </p>
            </div>
            </div>

            <div class="mt-2">
              <h1 class="text-lg font-bold">{{ currentDateTime }}</h1>
            </div>
        </div>

        

        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 p-3 rounded">
          <div v-if="isAdmin || isSalePerson" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-green-400/70 via-blue-500/70 to-red-300/70 bg-gray-800">
                <ShoppingBagIcon alt="Sales" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white"> {{ t('today_sales') }} </h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else
                      v-for="row in totalTodaySales"
                      :key="row.id"
                      class="text-lg text-white">{{ formatCurrency(row.total_sales ?? 0, settings.currency) }}</p>
                </div>
            </div>


            <div v-if="isAdmin || isSalePerson" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-green-400/70 via-blue-500/70 to-red-300/70 bg-gray-800">
                <CalendarIcon alt="Sales" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white"> {{ t('current_month_sale') }} </h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else 
                      v-for="row in currentMonthSalesMoney"
                      :key="row.id"
                      class="text-lg text-white">{{ formatCurrency(row.total_sales ?? 0, settings.currency) }}</p>
                </div>
            </div>


            <div v-if="isAdmin || isSalePerson" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-green-400/70 via-blue-500/70 to-red-300/70 bg-gray-800">
                <CurrencyDollarIcon alt="Sales" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white"> {{ t('total_sale') }} </h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else 
                      v-for="row in allSalesMoney"
                      :key="row.id"
                      class="text-lg text-white">{{ formatCurrency(row.total_sales ?? 0, settings.currency) }}</p>
                </div>
            </div>

            <div v-if="isAdmin || isSalePerson" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ChartBarIcon alt="Profits" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('total_today_sale') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else
                      v-for="row in totalTodaySales"
                        :key="row.id"
                     class="text-lg text-white">{{ formatCurrency(row.total_profit ?? 0, settings.currency) }}</p>
                </div>
            </div>

            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ChartPieIcon alt="Profits" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('profit_current_month') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p
                    v-else 
                    v-for="row in currentMonthSalesMoney"
                    :key="row.id"
                     class="text-lg text-white">{{ formatCurrency(row.total_profit ?? 0, settings.currency) }}</p>
                </div>
            </div>

            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-blue-100/70 via-purple-500/70 to-black-700/70 bg-gray-800">
                <BanknotesIcon alt="Profit" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('total_profit_made') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p
                    v-else
                    v-for="row in allSalesMoney"
                    :key="row.id"
                    class="text-lg text-white">{{ formatCurrency(row.total_profit ?? 0, settings.currency) }}</p>
                </div>
            </div>

             <!-- Expired Card -->
             <div v-if="isAdmin || isSalePerson" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-green-400/70 via-blue-500/70 to-red-300/70 bg-gray-800">
                <ClockIcon alt="Stocks" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('expired_products') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ expiredProductsCount }}</p>
                </div>
            </div>

            <!-- Users Card -->
            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-blue-100/70 via-purple-500/70 to-black-700/70 bg-gray-800">
                <UserGroupIcon alt="Users" class="h-12 w-12 text-white mx-auto mt-3"/>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 text-white">{{ t('user_added') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ userCount }}</p>
                </div>
            </div>

            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-blue-100/70 via-purple-500/70 to-black-700/70 bg-gray-800">
                <UserCircleIcon alt="Users" class="h-12 w-12 text-white mx-auto mt-3"/>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 text-white">{{ t('active_users') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ activeUserCount }}</p>
                </div>
            </div>

            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-r from-purple-700/70 via-pink-800/70 to-purple-600/70 bg-gray-800">
                <CubeIcon alt="Users" class="h-12 w-12 text-white  mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-gray-800 text-white">{{ t('category_added') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ categoryCount }}</p>
                </div>
            </div>

            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ArrowTrendingUpIcon alt="Purchases" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('medicine_type_added') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ medicineTypeCount }}</p>
                </div>
            </div>

            <div v-if="isAdmin" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <PlusCircleIcon alt="Products" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{t('product_added')}}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ totalProductsCount  }}</p>
                </div>
            </div>

            <!-- Purchases Card -->
            <div v-if="isAdmin || isPurchasePerson" class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ShoppingCartIcon alt="Purchases" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('purchase_added') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ purchasedProductsCount }}</p>
                </div>
            </div>

            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ArchiveBoxIcon alt="Products" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('stock_added') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ stockedProductsCount  }}</p>
                </div>
            </div>

            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ArrowTrendingDownIcon alt="Purchases" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('low_stock_items') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white"> {{ lowStocks }} </p>
                </div>
            </div>

            <div class="px-6 rounded-lg shadow-lg text-center transition-transform transform hover rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl bg-gradient-to-l from-blue-800/70 via-purple-500/70 to-pink-300/70 bg-gray-800">
                <ArrowTrendingUpIcon alt="Purchases" class="h-12 w-12 text-white mx-auto mt-3" />
                <div>
                    <h2 class="text-xl font-bold text-white">{{ t('high_stock_items') }}</h2>
                    <p v-if="loading" class="text-white">{{ t('loading') }}</p>
                    <p v-else class="text-lg text-white">{{ highStocks }}</p>
                </div>
            </div>
        </div>
        

        <!-- Graph of Sales -->
        
        <div v-if="isAdmin || isSalePerson" class="flex-row p-5 rounded">
            <div>
              <SalesChart :salesData="salesData" :labels="labels" class=""/>
            </div>
            <div class="">
              <SalesGraph :salesData="salesData" :labels="labels" class=""/>
            </div>
        </div>



<!-- 🔷 Recent Sales Table -->
<div v-if="isAdmin || isSalePerson" class="mt-5 rounded-lg shadow border border-gray-200 bg-white overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
        <h1 class="font-semibold text-lg text-gray-800">{{ t('recent_sales') }}</h1>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead :class="locale === 'en' ? 'text-left' : 'text-right'" class="bg-gray-100 text-gray-700 uppercase text-sm tracking-wide">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">{{ t('product_name') }}</th>
                <th class="px-6 py-3">{{ t('quantity') }}</th>
                <th class="px-6 py-3">{{ t('sale_date') }}</th>
                <th class="px-6 py-3">{{ t('sale_price') }}</th>
                <th class="px-6 py-3">{{ t('total_price') }}</th>
                <th class="px-6 py-3">{{ t('profit') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <tr v-for="(row, index) in recentSales" :key="row.id" class="hover:bg-gray-50 transition" :class="locale === 'en' ? 'text-left' : 'text-right'">
                <td class="px-6 py-4 text-sm">{{ index + 1 }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ row.product_name }}</td>
                <td class="px-6 py-4 text-sm text-right">{{ row.quantity }}</td>
                <td class="px-6 py-4 text-sm text-right">{{ row.sale_date }}</td>
                <td class="px-6 py-4 text-sm text-right">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
                <td class="px-6 py-4 text-sm text-right">{{ formatCurrency(row.total_price, settings.currency) }}</td>
                <td class="px-6 py-4 text-sm text-right text-blue-600">{{ formatCurrency(row.profit, settings.currency) }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- 🔷 Top 5 Best Products Table -->
<div v-if="isAdmin || isSalePerson" class="mt-5 rounded-lg shadow border border-gray-200 bg-white overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
        <h1 class="font-semibold text-lg text-gray-800">{{ t('top_five_best_products') }}</h1>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm tracking-wide" :class="locale === 'en' ? 'text-left' : 'text-right'">
            <tr>
                <th class="px-6 py-3t">#</th>
                <th class="px-6 py-3t">{{ t('product_name') }}</th>
                <th class="px-6 py-3">{{ t('total_quantity') }}</th>
                <th class="px-6 py-3">{{ t('total_price') }}</th>
                <th class="px-6 py-3">{{ t('total_profit') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200" :class="locale === 'en' ? 'text-left' : 'text-right'">
            <tr v-for="(row, index) in bestFiveSale" :key="row.id" class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm">{{ index + 1 }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ row.product_name }}</td>
                <td class="px-6 py-4 text-sm">{{ row.total_quantity }}</td>
                <td class="px-6 py-4 text-sm">{{ formatCurrency(row.total_sales, settings.currency) }}</td>
                <td class="px-6 py-4 text-sm text-blue-600">{{ formatCurrency(row.total_profit, settings.currency) }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- 🔷 Current Month Sales -->
<div v-if="isAdmin" class="mt-5 rounded-lg shadow border border-gray-200 bg-white overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
        <h1 class="font-semibold text-lg text-gray-800">{{ t('current_month_sales') }}</h1>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm tracking-wide" :class="locale === 'en' ? 'text-left' : 'text-right'">
            <tr>
                <th class="px-6 py-3">{{ t('total_sales') }}</th>
                <th class="px-6 py-3">{{ t('total_transaction') }}</th>
                <th class="px-6 py-3">{{ t('total_quantity') }}</th>
                <th class="px-6 py-3">{{ t('total_profit') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <tr v-for="row in currentMonthSalesMoney" :key="row.id" class="hover:bg-gray-50 transition" :class="locale === 'en' ? 'text-left' : 'text-right'">
                <td class="px-6 py-4 text-sm">{{ formatCurrency(row.total_sales, settings.currency) }}</td>
                <td class="px-6 py-4 text-sm">{{ row.total_transactions }}</td>
                <td class="px-6 py-4 text-sm">{{ row.total_quantity }}</td>
                <td class="px-6 py-4 text-sm text-blue-600">{{ formatCurrency(row.total_profit, settings.currency) }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- 🔷 All Sales -->
<div v-if="isAdmin" class="mt-5 rounded-lg shadow border border-gray-200 bg-white overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
        <h1 class="font-semibold text-lg text-gray-800">{{ t('total_sales') }}</h1>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm tracking-wide" :class="locale === 'en' ? 'text-left' : 'text-right'">
            <tr>
                <th class="px-6 py-3">{{ t('total_sales') }}</th>
                <th class="px-6 py-3">{{ t('total_transaction') }}</th>
                <th class="px-6 py-3">{{ t('total_quantity') }}</th>
                <th class="px-6 py-3">{{ t('total_profit') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <tr v-for="row in allSalesMoney" :key="row.id" class="hover:bg-gray-50 transition" :class="locale === 'en' ? 'text-left' : 'text-right'">
                <td class="px-6 py-4 text-sm">{{ formatCurrency(row.total_sales, settings.currency) }}</td>
                <td class="px-6 py-4 text-sm">{{ row.total_transactions }}</td>
                <td class="px-6 py-4 text-sm">{{ row.total_quantity }}</td>
                <td class="px-6 py-4 text-sm text-blue-600">{{ formatCurrency(row.total_profit, settings.currency) }}</td>
            </tr>
        </tbody>
    </table>
</div>
    
    <footer class="bg-gray-800 text-white py-5 mt-3 rounded-lg">
      <div class="text-center border-gray-700">
        <p class="text-gray-400">&copy; {{ new Date().getFullYear() }} Item System. All rights reserved.</p>
      </div>
  </footer>
</template>