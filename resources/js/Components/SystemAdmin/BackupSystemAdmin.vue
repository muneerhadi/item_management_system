
<script setup>
import { ref, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';


import {
  ArchiveBoxIcon,
  } from '@heroicons/vue/20/solid';
  
//============================ Currency and Language

const settings = ref({
  currency: 'AF',
  language: 'en'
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

</script>

<template>
    <div class="flex justify-center">
      <button title="Backup Now" @click="openSystemBackupModal" class="text-white">
        <ArchiveBoxIcon class="h-9 w-9 text-gray-300 mx-2"/>
      </button>
    </div>



    <transition name="fade">
      <div
        v-if="isModalOpen"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      >
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h2 class="text-2xl font-bold mb-4">{{ t('confirm_backup') }}</h2>
          <p class="font-bold">{{ t('confirm_backup_message') }}</p>
          <p class="mt-5 font-bold">{{ t('backup_path') }}</p>
          <p>C://backup/SystemAdminBackupData</p>
          <div class="mt-4 flex justify-end space-x-4">
            <button
              @click="getBackup"
              class="px-4 py-2 mx-2 bg-red-500 text-white rounded hover:bg-red-600"
            >
              {{ t('yes') }}
            </button>
            <button
              @click="closeSystemBackupModal"
              class="px-4 py-2 mx-2 bg-gray-300 rounded hover:bg-gray-400"
            >
              {{ t('no') }}
            </button>
          </div>
        </div>
      </div>
    </transition>
  </template>
  
  <script>
  import axios from 'axios';
  import { useToast } from 'vue-toastification';
  import 'vue-toastification/dist/index.css';
  const toast = useToast();

  const isModalOpen = ref(false);
  // Backup category modal functions
  const openSystemBackupModal = () => {
    isModalOpen.value = true; // Show the modal
  };

  const closeSystemBackupModal = () => {
    isModalOpen.value = false; // Hide the modal
  };

  export default {
    data() {
      return {
        message: ''
      };
    },
    methods: {
      async getBackup() {
        this.message = '';
        closeSystemBackupModal();
        try {
          const response = await axios.post('http://127.0.0.1:8000/api/full-system-backup');
          this.message = response.data.message;
          toast.success('Backup is gotten successfully!', {
            position: 'top-right',  // Position of the toaster
            timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
          });
        } catch (error) {
          toast.warning('Failed backup!', {
            position: 'top-right',  // Position of the toaster
            timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
          });
        }
      }
    }
  };
  </script>