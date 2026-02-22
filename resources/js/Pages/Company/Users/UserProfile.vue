<script setup>
import { ref,watch, onMounted, computed } from 'vue';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { UserIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';

const { t, locale } = useI18n();
defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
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
  

///////////////////////////// Update profile data

const isModalOpen = ref(false);
const profileImage = ref(null);

const openModal = () => isModalOpen.value = true;
const closeModal = () => isModalOpen.value = false;

const handleFileUpload = (event) => {
  profileImage.value = event.target.files[0];
};

const updateProfile = async () => {
  try {
    const formData = new FormData();
    formData.append('name', userProfile.value.name);
    formData.append('email', userProfile.value.email);
    formData.append('phone_number', userProfile.value.phone_number);
    formData.append('address', userProfile.value.address);
    if (profileImage.value) {
      formData.append('profile_image', profileImage.value);
    }

    const response = await axios.post('http://127.0.0.1:8000/api/update-user-profile', formData, {
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`,
        'Content-Type': 'multipart/form-data'
      }
    });

    closeModal();
    fetchUser();
  } catch (error) {
    console.error("Update failed:", error);
  }
};
</script>


<template>
      <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex items-center justify-center">
    <div class="left flex flex-col lg:w-1/2 h-screen ml-4 my-5 bg-white rounded-lg shadow-xl transition-transform transform hover:scale-101">
      <div class="flex items-center justify-center pt-5 rounded-t-lg">
        <img
          v-if="userProfile?.profile_image"
          :src="`/storage/${userProfile.profile_image}`"
          alt="Company Logo"
          class="w-36 h-36 rounded-full shadow-md border-4 border-indigo-200"
        />
        <div v-else class="w-36 h-36 rounded-full shadow-md border-4 border-indigo-200">
          <UserIcon/>
        </div>
      </div>

      <!-- Company Name -->
      <div class="text-center mt-3 px-6">
        <h1 class="text-2xl font-extrabold text-gray-800">
          {{ userProfile?.name || 'User Name' }}
        </h1>
        <p class="text-sm text-gray-500 italic">{{ t('try') }}</p>
      </div>

      <!-- Contact Information -->
      <div class="px-6 py-2 space-y-4">
        <div class="flex">
          <span class="font-medium text-gray-700">{{ t('user_address') }}: </span>
          <p class="text-gray-600 truncate mx-2">{{ userProfile?.address || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="font-medium text-gray-700">{{ t('user_email') }}: </span>
          <p class="text-gray-600 truncate mx-2">{{ userProfile?.email || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="font-medium text-gray-700">{{ t('user_phone') }}: </span>
          <p class="text-gray-600 mx-2">{{ userProfile?.phone_number || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="font-medium text-gray-700">{{ t('user_role') }}:  </span>
          <p class="text-gray-600 mx-2">{{ userProfile?.role || 'N/A' }}</p>
        </div>
        <div class="flex items-center">
          <span class="font-medium text-gray-700">{{ t('user_register_date') }}: </span>
          <p class="text-gray-600 mx-2">{{ userProfile?.register_date || 'No date available.' }}</p>
        </div>
      </div>

      <!-- Conditional Buttons -->
      <div class="px-6 py-2">
        <div class="text-center">
          <button  
            @click="openModal" 
            class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700"
          >
          {{ t('update_profile') }}
          </button>
        </div>
      </div>


      <!-- Footer -->
      <div class="text-center text-gray-400 text-xs bg-gray-50 py-3 rounded-b-lg">
        © {{ new Date().getFullYear() }} . All rights reserved.
      </div>
    </div>


    <Transition name="fade">
      <div :dir="locale === 'en' ? 'ltr' : 'rtl'" v-if="isModalOpen" class="fixed inset-0 bg-black bg-opacity-70 flex justify-center items-center">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
          <h2 class="text-lg font-semibold mb-4">{{ t('update_profile') }}</h2>
          <form @submit.prevent="updateProfile">
            <div class="mb-3">
              <label class="block text-gray-700">{{ t('profile_image') }}</label>
              <input type="file" @change="handleFileUpload" class="w-full border px-3 py-2 rounded" />
            </div>
            <div class="mb-3">
              <label class="block text-gray-700">{{ t('user_name') }}</label>
              <input type="text" v-model="userProfile.name" class="w-full border px-3 py-2 rounded" />
            </div>
            <div class="mb-3">
              <label class="block text-gray-700">{{ t('user_email') }}</label>
              <input type="email" v-model="userProfile.email" class="w-full border px-3 py-2 rounded" />
            </div>
            <div class="mb-3">
              <label class="block text-gray-700">{{ t('user_phone') }}</label>
              <input type="number" v-model="userProfile.phone_number" class="w-full border px-3 py-2 rounded" />
            </div>
            <div class="mb-3">
              <label class="block text-gray-700">{{ t('user_address') }}</label>
              <input type="text" v-model="userProfile.address" class="w-full border px-3 py-2 rounded" />
            </div>
            <div class="flex justify-between">
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ t('save') }}</button>
              <button @click="closeModal" type="button" class="px-4 py-2 bg-gray-400 text-white rounded">{{ t('cancel') }}</button>
            </div>
          </form>
        </div>
      </div>
    </Transition>
  </div>
</template>


