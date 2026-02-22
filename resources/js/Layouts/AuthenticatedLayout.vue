<script setup>
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import BackupButton from '@/Components/BackupButton.vue';
import BackupSystemAdmin from '@/Components/SystemAdmin/BackupSystemAdmin.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { ref, computed, onMounted, watchEffect } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import axios from 'axios';

import {
  UserIcon,
  UserCircleIcon,
  TrashIcon,
  ExclamationTriangleIcon,
  XCircleIcon,
  CogIcon,
  PowerIcon,
} from '@heroicons/vue/20/solid';
import CompanyProfiles from '@/Pages/SystemAdmin/CompanyProfiles.vue';

// defineProps(['userRole']);

const { props } = usePage();
const toast = useToast();

// Roles
const userRole = ref(props.userRole);
watchEffect(() => {
  userRole.value = props.userRole;
});
const isAdmin = computed(() => userRole.value === 'admin');
const isCompany = computed(() => userRole.value === 'admin' || userRole.value === 'sale_person' || userRole.value === 'purchase_person');
const isSalePerson = computed(() =>  userRole.value === 'sale_person');
const isPurchasePerson = computed(() =>  userRole.value === 'purchase_person');
const isSystemAdmin = computed(() =>  userRole.value === 'system_admin');

// Dropdown toggle
const showingNavigationDropdown = ref(false);

// Settings
const showSettingsModal = ref(false);

const fetchSettings = ()=>{
  showSettingsModal.value = true;
}

const settings = ref({
  currency: '',
  language: '',
  stock_amount_status: '',
});
const { t, locale } = useI18n();

// Fetch system settings on mount
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
      stock_amount_status.value = settings.value.stock_amount_status;
    }
  } catch (error) {
    errorMessage.value = 'Failed to load system settings.';
    console.error(error);
  }
});
const updateSettings = async () => {
  showSettingsModal.value = false;
  locale.value = settings.value.language;
  try {
    await axios.post('http://127.0.0.1:8000/api/system-settings', settings.value);
    toast.success('Setting updated successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
  } catch (error) {
    errorMessage.value = 'Failed to update settings.';
    console.error(error);
  }
};

// Data states
const expiredProducts = ref([]);
const nearExpiredProducts = ref([]);
const outOfStockProducts = ref([]);
const userActivity = ref([]);
const activeUsers = ref([]);

const expiredCount = ref(0);
const nearExpiredCount = ref(0);
const outOfStockCount = ref(0);
const latestUserCount = ref(0);
const activeUserCount = ref(0);

// Modals
const showExpiredModal = ref(false);
const showNearExpiredModal = ref(false);
const showOutOfStockModal = ref(false);
const showUserActivityModal = ref(false);
const showActiveUsersModal = ref(false);

// Fetch data counts
const fetchExpiredCount = async () => {
  try {
    const { data } = await axios.get('/api/expired');
    expiredProducts.value = data;
    expiredCount.value = data.length;
  } catch (err) {
    console.error('Error fetching expired:', err);
  }
};

const fetchNearExpiredCount = async () => {
  try {
    const { data } = await axios.get('/api/near-expired');
    nearExpiredProducts.value = data;
    nearExpiredCount.value = data.length;
  } catch (err) {
    console.error('Error:', err);
  }
};

const fetchOutOfStockCount = async () => {
  try {
    const { data } = await axios.get('/api/out-of-stock-products');
    outOfStockProducts.value = data;
    outOfStockCount.value = data.length;
  } catch (err) {
    console.error('Error:', err);
  }
};

const fetchUserActivityCount = async () => {
  try {
    const { data } = await axios.get('/api/users-list');
    userActivity.value = data;
    latestUserCount.value = data.length;
  } catch (err) {
    console.error('Error:', err);
  }
};

const fetchActiveUserCount = async () => {
  try {
    const { data } = await axios.get('/api/active-users');
    activeUsers.value = data;
    activeUserCount.value = data.length;
  } catch (err) {
    console.error('Error:', err);
  }
};

// Show modals
const fetchExpiredProducts = () => showExpiredModal.value = true;
const fetchNearExpiredProducts = () => showNearExpiredModal.value = true;
const fetchOutOfStockProducts = () => showOutOfStockModal.value = true;
const fetchUserActivity = () => showUserActivityModal.value = true;
const fetchActiveUsers = () => showActiveUsersModal.value = true;

// Init on mount
onMounted(() => {
  fetchExpiredCount();
  fetchNearExpiredCount();
  fetchOutOfStockCount();
  fetchUserActivityCount();
  fetchActiveUserCount();
});


//==========================
/////////////////////////////// Fetch profile data 

const userProfile = ref({});
const loading = ref(true);

// Fetch companyUsers from the API
const fetchUser = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/get-user-profile', {
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`,
      },
    });

    if (!response.ok) {
      const errorMessage = await response.text();
      throw new Error(`Network response was not ok: ${errorMessage}`);
    }
    userProfile.value = await response.json();
  } catch (error) {
    console.error("Error fetching companyUsers:", error);
  }finally {
    loading.value = false;  // Stop loading once data is fetched
  }
};

onMounted(fetchUser);

//=====================================
const companyProfile = ref(null);
const errorMessage = ref('');
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/company-profiles');
    companyProfile.value = response.data;
    console.log(companyProfile.value);
  } catch (error) {
    errorMessage.value = 'Failed to load company profile data.';
    console.error(error);
  }
});
</script>

<template>
    <div>
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="min-h-screen">
            <nav class="bg-layout bg-white fixed w-full h-16 hide-on-print">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex" :class="locale === 'en' ? 'ml-48' : 'mr-48'">
                          <button v-if="isAdmin || isSystemAdmin" title="Settings" @click="fetchSettings" class="hover px-5">
                                    <CogIcon class="h-9 w-9 text-black my-auto"/>
                            </button>
                              <button v-if="isAdmin" title="Active Users" @click="fetchActiveUsers" class="hover relative">
                                <UserIcon class="h-9 w-9 text-black mx-2"/>
                                <span v-if="activeUserCount >= 0" class="absolute top-2 right-0 bg-red-600 text-white text-[10px] font-bold px-2 rounded-full">
                                  {{ activeUserCount > 0 ? activeUserCount + '+' : activeUserCount }}
                                </span>
                              </button>

                              <button v-if="isAdmin" title="Users Activity" @click="fetchUserActivity" class="hover relative">
                                <UserCircleIcon class="h-9 w-9 text-black mx-2"/>
                                <span v-if="latestUserCount >= 0" class="absolute top-2 right-0 bg-red-600 text-white text-[10px] font-bold px-2 rounded-full">
                                  {{ latestUserCount > 99 ? '99+' : latestUserCount }}
                                </span>
                              </button>

                              <button v-if="isCompany" title="Expired Products" @click="fetchExpiredProducts" class="hover relative">
                                <TrashIcon class="h-9 w-9 text-black mx-2"/>
                                <span v-if="expiredCount >= 0" class="absolute top-2 right-0 bg-red-600 text-white text-[10px] font-bold px-2 rounded-full">
                                  {{ expiredCount > 99 ? '99+' : expiredCount + '+' }}
                                </span>
                              </button>

                              <button v-if="isCompany" title="Near Expired Products" @click="fetchNearExpiredProducts" class="hover relative">
                                <ExclamationTriangleIcon class="h-10 w-10 text-black mx-2"/>
                                <span v-if="nearExpiredCount >= 0" class="absolute top-2 right-0 bg-red-600 text-white text-[10px] font-bold px-2 rounded-full">
                                  {{ nearExpiredCount > 99 ? '99+' : nearExpiredCount + '+' }}
                                </span>
                              </button>

                              <button v-if="isCompany" title="Out of Stock Products" @click="fetchOutOfStockProducts" class="hover relative">
                                <XCircleIcon class="h-10 w-10 text-black mx-2"/>
                                <span v-if="outOfStockCount >= 0" class="absolute top-2 right-0 bg-red-600 text-white text-[10px] font-bold px-2 rounded-full">
                                  {{ outOfStockCount > 99 ? '99+' : outOfStockCount }}
                                </span>
                              </button>
                            </div>
                        <!-- Dropdown and Navigation -->
                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <!-- Settings Dropdown -->            
                            <div class="ms-3 relative">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-black focus:outline-none transition ease-in-out duration-150"
                                            >
                                                {{ $page.props.auth.user.name }}
                                                <svg
                                                    class="ms-2 -me-0.5 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink 
                                        class="flex"
                                        :href="route('profile.edit')" >
                                        <UserIcon class="w-4 h-4 text-white mx-2 my-auto" /> 
                                             {{ t('auth_profile') }}
                                            </DropdownLink>
                                        <DropdownLink 
                                            :href="route('logout')" 
                                            method="post" 
                                            as="button" 
                                            class="hover:text-white-900 flex"
                                        >
                                        <PowerIcon class="w-4 h-4 text-white mx-2 my-auto" />
                                            {{ t('auth_logout') }}
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                            <div class="">
                              <img
                                  v-if="isAdmin && companyProfile?.logo"
                                  :src="`/storage/${companyProfile.logo}`"
                                  alt="Logo"
                                  class="w-12 h-12 rounded-full border-indigo-200"
                                />

                              <img
                                  v-else-if="isSalePerson && userProfile?.profile_image"
                                  :src="`/storage/${userProfile.profile_image}`"
                                  alt="Profile"
                                  class="w-12 h-12 rounded-full border-indigo-200"
                                />

                                <img
                                  v-else-if="isPurchasePerson && userProfile?.profile_image"
                                  :src="`/storage/${userProfile.profile_image}`"
                                  alt="Profile"
                                  class="w-12 h-12 rounded-full border-indigo-200"
                                />

                                <img
                                  v-else-if="isSystemAdmin"
                                  src="@/assets/pro2.png"
                                  alt="Profile"
                                  class="w-12 h-12 rounded-full border-indigo-200"
                                />
                                
                                <span v-else>
                                    <UserCircleIcon class="w-12 h-12 rounded-full"/>
                                </span>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="showingNavigationDropdown = !showingNavigationDropdown"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out"
                            >
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex': !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex': showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Responsive Navigation Menu -->
                <div
                    :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                    class="sm:hidden"
                >
                    <div class="pt-4 pb-1 border-t bg-gray-700 border-gray-800 dark:border-gray-600">
                        <div class="px-4">
                            <div class="font-medium text-base text-gray-300 dark:text-gray-200">
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="font-medium text-sm text-gray-400">{{ $page.props.auth.user.email }}</div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')" class="flex">
                                <UserIcon class="w-4 h-4 text-white mx-2 my-auto" />
                                  {{ t('auth_profile') }}
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('logout')" method="post" as="button" class="flex">
                                <PowerIcon class="w-4 h-4 text-white mx-2 my-auto" />
                                {{ t('auth_logout') }}
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main id="printableTable" class="">
                <slot />
            </main>
        </div>


        
<!-- Expired Products Modal -->
<transition name="fade">
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="showExpiredModal" class="fixed top-0 w-full h-screen bg-black bg-opacity-10 flex justify-center p-5 z-50">
  <div class="bg-white bg-opacity-60 backdrop-blur-lg p-5 rounded-lg shadow-lg animate-slide-in" >
    <button @click="showExpiredModal = false" class="block w-full bg-red-500 text-white mt-4 py-2 rounded-lg hover:bg-red-600 transition">{{ t('close') }}</button>
    <h2 class="text-lg font-semibold text-gray-800 text-center">{{ t('expired_product') }}</h2>
    <div class="overflow-x-auto overflow-y-auto pr-2" style="height:80%">
    <table class="w-full border-collapse mt-3">
      <thead>
        <tr class="bg-white bg-opacity-30">
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('product_image') }}</th>
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('product_name') }}</th>
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('expiry_date') }}</th>
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('expiry') }}</th>
        </tr>
      </thead>
      <tbody v-if="expiredProducts.length > 0">
        <tr v-for="product in expiredProducts" :key="product.id" class="hover:bg-gray-100">
          <td class="border border-gray-300 p-2 text-gray-800 flex justify-center">
            <img :src="'/storage/' + product.product_image" alt="Product Image" class="w-16 h-16 object-cover rounded-md">
          </td>
          <td class="border border-gray-300 p-2 text-gray-800 font-bold">{{ product.name }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.expiration_date }}</td>
          <td class="border border-gray-300 p-2 text-red-800 font-bold">{{ t('expired') }}</td>
        </tr>
      </tbody>
    </table>
    <div class="text-xl text-center" v-if="expiredProducts.length === 0">
      <h1 class="font-bold text-center">{{ t('no_expired_yet') }}</h1>
    </div>
  </div>
    
  </div>
</div>
</transition>
<!-- Near-To-Expired Products Modal -->

<transition name="fade">
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="showNearExpiredModal" class="fixed top-0 w-full bg-black bg-opacity-10 flex justify-center p-5 z-50">
  <div class="bg-white bg-opacity-60 backdrop-blur-lg p-5 rounded-lg shadow-lg animate-slide-in overflow-hidden overflow-y-auto" style="width: auto; height: auto">
    <button @click="showNearExpiredModal = false" class="block w-full bg-yellow-500 text-white mt-4 py-2 rounded-lg hover:bg-yellow-600 transition">{{ t('close') }}</button>
    <h2 class="text-lg font-semibold text-gray-800 text-center">{{ t('near_expired') }}</h2>
     <div class="overflow-x-auto overflow-y-auto pr-2" style="height:80%">
      <table class="w-full border-collapse mt-3">
      <thead>
        <tr class="bg-white bg-opacity-30">
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('product_image') }}</th>
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('product_name') }}</th>
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('expiry_date') }}</th>
          <th class="border border-gray-300 p-2 text-left text-gray-700">{{ t('expiry') }}</th>
        </tr>
      </thead>
      <tbody v-if="nearExpiredProducts.length > 0">
        <tr v-for="product in nearExpiredProducts" :key="product.id" class="hover:bg-gray-100">
          <td class="border border-gray-300 p-2 text-gray-800 flex justify-center">
            <img :src="'/storage/' + product.product_image" alt="Product Image" class="w-16 h-16 object-cover rounded-md">
          </td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.name }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.expiration_date }}</td>
          <td class="border font-bold border-gray-300 p-2 text-yellow-800">{{ product.days_to_expiry }}</td>
        </tr>
      </tbody>
    </table>
        <div class="text-xl text-center mt-4" v-if="nearExpiredProducts.length === 0">
      <h1 class="font-bold text-center">{{ t('no_near_expired') }}</h1>
    </div>
  </div>
    </div>
</div>
</transition>


<transition name="fade">
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="showOutOfStockModal" class="fixed top-0 w-full bg-black bg-opacity-10 flex justify-center p-5 z-50">
  <div class="bg-white bg-opacity-60 backdrop-blur-lg p-5 rounded-lg shadow-lg animate-slide-in overflow-hidden overflow-y-auto" style="width: auto; height: auto">
    <button @click="showOutOfStockModal = false" class="block w-full bg-yellow-500 text-white mt-4 py-2 rounded-lg hover:bg-yellow-600 transition">{{ t('close') }}</button>
    <h2 class="text-lg font-semibold text-gray-800 text-center">{{ t('out_of_stock') }}</h2>
    <div class="overflow-x-auto overflow-y-auto pr-2" style="height:80%">
    <table class="w-full border-collapse mt-3">
      <thead>
        <tr class="bg-white bg-opacity-30">
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('product_image') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('product_name') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('sale_price') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('purchase_price') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('expiration_date') }}</th>
        </tr>
      </thead>
      <tbody v-if="outOfStockProducts.length > 0">
        <tr v-for="product in outOfStockProducts" :key="product.id" class="hover:bg-gray-100">
          <td class="border border-gray-300 p-2 text-gray-800 flex justify-center">
            <img :src="'/storage/' + product.product_image" alt="Product Image" class="w-16 h-16 object-cover rounded-md">
          </td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.name }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.sales_price }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.purchase_price }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ product.expiration_date }}</td>
        </tr>
      </tbody>
    </table>
    <div class="text-xl text-center mt-4" v-if="outOfStockProducts.length === 0">
      <h1 class="font-bold text-center">{{ t('no_stock_yet') }}</h1>
    </div>
  </div>
</div>
</div>
</transition>


<transition name="fade">
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="showUserActivityModal" class="fixed top-0 w-full bg-black bg-opacity-10 flex justify-center p-5 z-50">
  <div class="bg-white bg-opacity-60 backdrop-blur-lg p-5 rounded-lg shadow-lg animate-slide-in overflow-hidden overflow-y-auto" style="width: auto; height: auto">
    <button @click="showUserActivityModal = false" class="block w-full bg-yellow-500 text-white mt-4 py-2 rounded-lg hover:bg-yellow-600 transition">{{ t('close') }}</button>
    <h2 class="text-lg font-semibold text-gray-800 text-center">{{ t('user_activity') }}</h2>
    <div class="overflow-x-auto overflow-y-auto pr-2" style="height:80%">
    <table class="w-full border-collapse mt-3">
      <thead>
        <tr class="bg-white bg-opacity-30">
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('profile_image') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_name') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_email') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_phone') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_address') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_reg_date') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_last_seen') }}</th>
        </tr>
      </thead>
      <tbody v-if="userActivity.length > 0">
        <tr v-for="User in userActivity" :key="User.id" class="hover:bg-gray-100">
          <td class="border border-gray-300 p-2 text-gray-800 flex justify-center">
            <img v-if="User.profile_image" :src="'/storage/' + User.profile_image" alt="profile image" class="w-16 h-16 object-cover rounded-full">
            <UserIcon v-else class="w-16 h-16 object-cover rounded-full"/>
          </td>
          <td class="border border-gray-300 p-2 text-gray-800 font-bold">{{ User.name }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.email }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.phone_number || 'No Phone' }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.address || 'No Address' }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.register_date || 'No Date' }}</td>
          <td class="border border-gray-300 p-2 text-blue-800 font-bold">{{ User.last_seen }}</td>
        </tr>
      </tbody>
    </table>
    <div class="text-xl text-center mt-4" v-if="userActivity.length === 0">
      <h1 class="font-bold text-center">{{ t('no_user_yet') }}</h1>
    </div>
  </div>
  </div>
</div>
</transition>


<transition name="fade">
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="showActiveUsersModal" class="fixed top-0 w-full bg-black bg-opacity-10 flex justify-center p-5 z-50">
  <div class="bg-white bg-opacity-60 backdrop-blur-lg p-5 rounded-lg shadow-lg animate-slide-in overflow-hidden overflow-y-auto" style="width: auto; height: auto">
    <button @click="showActiveUsersModal = false" class="block w-full bg-yellow-500 text-white mt-4 py-2 rounded-lg hover:bg-yellow-600 transition">{{ t('close') }}</button>
    <h2 class="text-lg font-semibold text-gray-800 text-center">{{ t('active_users') }}</h2>
    <div class="overflow-x-auto overflow-y-auto pr-2" style="height:80%">
    <table class="w-full border-collapse mt-3">
      <thead>
        <tr class="bg-white bg-opacity-30">
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('profile_image') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_name') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_email') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_phone') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_address') }}</th>
          <th class="border border-gray-300 p-2 text-gray-700">{{ t('user_reg_date') }}</th>
        </tr>
      </thead>
      <tbody v-if="activeUsers.length > 0">
        <tr v-for="User in activeUsers" :key="User.id" class="hover:bg-gray-100">
          <td class="border border-gray-300 p-2 text-gray-800 flex justify-center">
            <img v-if="User.profile_image" :src="'/storage/' + User.profile_image" alt="profile image" class="w-16 h-16 object-cover rounded-full">
            <UserIcon v-else class="w-16 h-16 object-cover rounded-full"/>
          </td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.name }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.email }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.phone_number || 'No Phone' }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.address || 'No Address' }}</td>
          <td class="border border-gray-300 p-2 text-gray-800">{{ User.register_date || 'No Date' }}</td>
        </tr>
      </tbody>
    </table>
    <div class="text-xl text-center mt-4" v-if="activeUsers.length === 0">
      <h1 class="font-bold text-center">{{ t('no_active_user_yet') }}</h1>
    </div>
  </div>
</div>
</div>
</transition>


<transition name="fade">
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" :class="locale==='en' ? 'left-0' : 'right-0'" v-if="showSettingsModal" class="fixed top-0 h-auto bg-black bg-opacity-5 flex items-start justify-end z-50">
  <div class="flex flex-col p-6 m-5 space-y-4 bg-gray-400 opacity-4 w-96 shadow-md rounded-lg">
    <button @click="showSettingsModal = false" class="block w-full bg-yellow-500 text-white mt-4 py-2 rounded-lg hover:bg-yellow-600 transition">{{ t('close') }}</button>
    <h2 class="text-xl font-semibold">{{ t('system_settings') }} </h2>

    <label class="block">
      <span class="text-gray-700">{{ t('app_currency') }}</span>
      <!-- <input v-model="settings.currency" type="text" class="form-input mt-1 block w-full"/> -->
      <select v-model="settings.currency" class="form-select mt-1 block w-full">
        <option value="AF">{{ t('afghani') }}</option>
        <option value="$">{{ t('dollar') }}</option>
      </select>
    </label>

    <label class="block">
      <span class="text-gray-700">{{ t('app_language') }}</span>
      <select v-model="settings.language" class="form-select mt-1 block w-full">
        <option value="en">{{ t('english') }}</option>
        <option value="fa">{{ t('farsi') }}</option>
        <option value="pa">{{ t('pashto') }}</option>
      </select>
    </label>

    <label v-if="!isSystemAdmin" class="block">
      <span class="text-gray-700">{{ t('stock_status_amount') }}</span>
      <input type="number" v-model="settings.stock_amount_status" class="mt-1 block w-full">
    </label>

    <button @click="updateSettings" class="bg-indigo-600 text-white px-4 py-2 rounded">{{ t('save_settings') }}</button>

    <div v-if="isAdmin" class="flex justify-center bg-gray-800 p-1 rounded">
        <BackupButton class="hover flex flex-row items-center text-center text-white"/>
        <span class="flex text-white my-auto">{{ t('get_backup') }}</span>
  </div>

  <div v-if="isSystemAdmin" class="flex justify-center bg-gray-800 p-1 rounded">
        <BackupSystemAdmin class="hover flex flex-row items-center text-center text-white"/>
        <span class="flex text-white my-auto">{{ t('get_backup') }}</span>
  </div>
  </div>
</div>
</transition>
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

  #printableTable{
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
  }

  .hide-on-print {
    display: none !important;
  }
}



@keyframes slide-in {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to{
        transform: translateX(0);
        opacity: 1;
    }
}

.animated-slide-in {
    animation: slide-in 0.3s ease-in-out;
}


.bg-layout{
    z-index: 2;
}

</style>
