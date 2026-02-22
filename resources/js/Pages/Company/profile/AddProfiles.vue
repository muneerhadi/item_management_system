<script setup>
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { ref, onMounted } from 'vue';
import axios from 'axios';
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

//==================================

const errors = ref({});
const isLoading = ref(false);
const companyProfile = ref(null); // Stores fetched company profile

// Define reactive form data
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

// Fetch company profile on component mount
onMounted(async () => {
  try {
    const response = await axios.get('/api/company-profiles');
    if (response.data) {
      companyProfile.value = response.data;
      formData.value = {
        id: response.data.id,
        name: response.data.name,
        address: response.data.address,
        phone_number: response.data.phone_number,
        email: response.data.email,
        website: response.data.website,
        about: response.data.about,
        logo: null, // Logo is not fetched directly
        logoPreview: response.data.logo ? `/storage/${response.data.logo}` : null,
      };
    }
  } catch (error) {
    console.error('Error fetching company profile:', error);
  }
});

// Handle form submission for creating or updating the profile
const handleSubmit = async () => {
  isLoading.value = true;
  errors.value = {};

  const form = new FormData();
  form.append('name', formData.value.name);
  form.append('address', formData.value.address);
  form.append('phone_number', formData.value.phone_number);
  form.append('email', formData.value.email);
  form.append('website', formData.value.website);
  form.append('about', formData.value.about);

  if (formData.value.logo) {
    form.append('logo', formData.value.logo);
  }

  if(formData.value.id){
    form.append('_method', 'PUT');
  }

  try {
    let response;
    if (formData.value.id) {
      // Update existing profile
      response = await axios.post(`/api/company-profiles/${formData.value.id}`, form, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      console.log('Profile updated successfully:', response.data);
    } else {
      // Create new profile
      response = await axios.post('/api/company-profiles', form, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      console.log('Profile saved successfully:', response.data);
    }

    window.history.back();
  } catch (error) {
    console.error('Error saving profile:', error);
  } finally {
    isLoading.value = false;
  }
};

// Handle file input change and set the preview
const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    formData.value.logo = file; // Set the selected file in formData
    formData.value.logoPreview = URL.createObjectURL(file); // Generate preview URL
  }
};
</script>

<template>
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-lg">
      <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">
        {{ formData.id ? 'Update Company Profile' : 'Create Company Profile' }}
      </h2>

      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Logo -->
        <div class="flex flex-col items-center">
          <img v-if="formData.logoPreview" :src="formData.logoPreview" alt="Company Logo" class="w-24 h-24 rounded-full shadow-lg border-2 border-gray-300"/>
        </div>

        <div>
          <label for="logo" class="block text-sm font-medium text-gray-700">{{ t('choose_logo') }}</label>
          <input type="file" id="logo" @change="handleFileChange" class="mt-1 block w-full px-4 py-2 border rounded-md"/>
        </div>

        <!-- Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">{{ t('company_name') }}</label>
          <input type="text" id="name" v-model="formData.name" class="mt-1 block w-full px-4 py-2 border rounded-md" placeholder="Enter company name">
        </div>

        <!-- Address -->
        <div>
          <label for="address" class="block text-sm font-medium text-gray-700">{{ t('company_address') }}</label>
          <input type="text" id="address" v-model="formData.address" class="mt-1 block w-full px-4 py-2 border rounded-md" placeholder="Enter company address">
        </div>

        <!-- Phone Number -->
        <div>
          <label for="phone_number" class="block text-sm font-medium text-gray-700">{{ t('company_phone') }}</label>
          <input type="text" id="phone_number" v-model="formData.phone_number" class="mt-1 block w-full px-4 py-2 border rounded-md" placeholder="Enter company phone number">
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">{{ t('company_email') }}</label>
          <input type="email" id="email" v-model="formData.email" class="mt-1 block w-full px-4 py-2 border rounded-md" placeholder="Enter company email">
        </div>

        <!-- Website -->
        <div>
          <label for="website" class="block text-sm font-medium text-gray-700">{{ t('company_website') }}</label>
          <input type="text" id="website" v-model="formData.website" class="mt-1 block w-full px-4 py-2 border rounded-md" placeholder="Enter company website">
        </div>

        <!-- About -->
        <div>
          <label for="about" class="block text-sm font-medium text-gray-700">{{t('about_company') }}</label>
          <textarea id="about" v-model="formData.about" class="mt-1 block w-full px-4 py-2 border rounded-md" placeholder="Write something about your company"></textarea>
        </div>

        <div class="flex justify-center">
          <button type="submit" :disabled="isLoading" class="px-6 py-2 text-white bg-indigo-600 rounded-lg shadow-md hover:bg-indigo-700">
            
            {{ formData.id ? 'Update Profile' : 'Create Profile' }}
          </button>
        </div>
      </form>
    </div>
</template>