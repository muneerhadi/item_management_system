<script setup>
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { ref, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { useI18n } from 'vue-i18n';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import BackupButton from '@/Components/BackupButton.vue';



const toast = useToast();
defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});

// Define refs to store the fetched company data
const companyProfile = ref(null);
const errorMessage = ref('');
const formData = ref({
  id: null,
  name: '',
  address: '',
  phone_number: '',
  email: '',
  website: '',
  about: '',
  logo: null,
  logoPreview: null, // For displaying logo preview
});
// Fetch the company profile data on component mount
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/company-profiles');
    
    if(response.data) {
      companyProfile.value = response.data;

      formData.value = {
        id: response.data.id,
        name: response.data.name,
        address: response.data.address,
        phone_number: response.data.phone_number,
        email: response.data.email,
        website: response.data.website,
        about: response.data.about,
        logo: null,
        logoPreview: response.data.logo ? `/storage/${response.data.logo}` : null,
      };
    };

  } catch (error) {
    errorMessage.value = 'Failed to load company profile data.';
    console.error(error);
  }
});


//============================ Currency and Language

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
//========================= language support


</script>

<template>
      <div class="flex justify-around">
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="lg:w-5/6 w-full h-auto bg-gradient-to-r from-gray-100 to-gray-200">
  <!-- Left Half -->
  <div class="flex items-center justify-center">
    <div class="left w-full m-4 bg-white rounded-lg shadow-xl transition-transform transform">
      <!-- Company Logo -->
      <div class="flex items-center justify-center pt-5 rounded-t-lg">
        <img
          v-if="companyProfile?.logo"
          :src="`/storage/${companyProfile.logo}`"
          alt="Company Logo"
          class="w-36 h-36 rounded-full shadow-md border-4 border-indigo-200"
        />
        <img
          v-else
          src="/assets/pharmacy.png"
          alt="Default Logo"
          class="w-36 h-36 rounded-full shadow-md border-4 border-indigo-200"
        />
      </div>

      <!-- Company Name -->
      <div class="text-center mt-3 px-6">
        <h1 class="text-2xl font-extrabold text-gray-800">
          {{ companyProfile?.name || 'Company Name' }}
        </h1>
        <p class="text-sm text-gray-500 italic">{{ t('try') }}</p>
      </div>

      <!-- Contact Information -->
      <div class="px-6 py-2 space-y-4">
        <div class="flex items-center">
          <span class="w-24 font-medium text-gray-700">{{ t('company_address') }}</span>
          <p class="text-gray-600 truncate">{{ companyProfile?.address || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="w-24 font-medium text-gray-700">{{ t('company_email') }}</span>
          <p class="text-gray-600 truncate">{{ companyProfile?.email || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="w-24 font-medium text-gray-700">{{ t('company_phone') }}</span>
          <p class="text-gray-600">{{ companyProfile?.phone_number || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="w-24 font-medium text-gray-700">{{ t('company_website') }}</span>
          <p>
            <a :href="companyProfile?.website" target="_blank" class="text-indigo-500 underline">
              {{ companyProfile?.website || 'N/A' }}
            </a>
          </p>
        </div>
      </div>

      <!-- About Us -->
      <div class="px-6 py-2">
        <h2 class="text-lg font-bold text-gray-800">{{ t('about_company') }}</h2>
        <p class="text-gray-600 text-sm leading-relaxed">
          {{ companyProfile?.about || 'No description available.' }}
        </p>
      </div>

      <!-- Conditional Buttons -->
      <div class="px-6 py-2">
        <div class="text-center">
          <Link 
            v-if="companyProfile?.id" 
            href="/userdashboard/add_profiles" 
            class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700"
          >
          {{ t('update_profile') }}
          </Link>
          <Link 
            v-else 
            href="/userdashboard/add_profiles" 
            class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700"
          >
          {{ t('add_profile') }}
          </Link>
        </div>
      </div>
      <!-- Footer -->
      <div class="text-center text-gray-400 text-xs bg-gray-50 py-3 rounded-b-lg">
        © {{ new Date().getFullYear() }} {{ companyProfile?.name || 'Company Name' }}. All rights reserved.
      </div>
    </div>
  </div>
</div>



<div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="h-auto bg-gradient-to-r from-gray-100 to-gray-200">
  <div class="flex flex-col p-6 m-5 space-y-4 bg-white opacity-4 w-96 shadow-md rounded-lg">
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

    <label class="block">
      <span class="text-gray-700">{{ t('stock_status_amount') }}</span>
      <input type="number" v-model="settings.stock_amount_status" class="mt-1 block w-full">
    </label>

    <button @click="updateSettings" class="bg-indigo-600 text-white px-4 py-2 rounded">{{ t('save_settings') }}</button>

    <div class="flex justify-center bg-gray-800 p-1 rounded">
        <BackupButton class="hover flex flex-row items-center text-center text-white"/>
        <span class="flex text-white my-auto">{{ t('get_backup') }}</span>
  </div>
  </div>
</div>
      </div>
</template>

<style scoped>

.left:hover{
  font-weight: bold;
}
</style>
