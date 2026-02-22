<script setup>
import { ref,watch, onMounted, computed } from 'vue';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import axios from 'axios';


defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
const showModal = ref(false);
const showUpdateModal = ref(false);

const toggleModal = () => {
    showModal.value = !showModal.value;
};

// Refs for form data
const searchQuery = ref('');
const medicineTypeName = ref('');
const medicineTypeAbbreviation = ref('');
const medicineTypeDescription = ref('');
const updatedmedicineTypeName = ref('');
const updatedmedicineTypeAbbreviation = ref('');
const updatedmedicineTypeDescription = ref('');
const editingId = ref(null);  // Store the ID of the medicine type being edited
const medicineTypeToUpdate = ref(null);
const medicineTypeToDelete = ref(null);
const deleteModalOpen = ref(false);

// Fetch existing medicine types
const medicineTypes = ref([]);
const currentPage = ref(1);
const totalPages = ref(1);
const loading = ref(true);


const toggleUpdateModal = (medicineType) => {
  medicineTypeToUpdate.value = medicineType; // Set the selected medicineType
  updatedmedicineTypeName.value = medicineType.name; // Populate the name field
  updatedmedicineTypeAbbreviation.value = medicineType.abbreviation;
  updatedmedicineTypeDescription.value = medicineType.description; // Populate the description field
  editingId.value = medicineType.id;
  showUpdateModal.value = true; // Open the update modal
};

const closeUpdateModal = () => {
  showUpdateModal.value = false; // Hide the modal
};

const openDeleteModal = (typeId) => {
  medicineTypeToDelete.value = typeId; // Store the ID of the medicineType to delete
  deleteModalOpen.value = true; // Show the modal
};

const closeDeleteModal = () => {
  deleteModalOpen.value = false; // Hide the modal
  medicineTypeToDelete.value = null; // Reset the medicineType ID
};

// Fetch all medicine types
const fetchMedicineTypes = async () => {
  loading.value = true;
       try {
           const response = await axios.get(`http://127.0.0.1:8000/api/medicine-types`, {
               params: {
                   page: currentPage.value,
                   search: searchQuery.value, // Send search query to the backend
               },
           });
           medicineTypes.value = response.data.data;
           totalPages.value = response.data.last_page;
       } catch (error) {
           console.error("Error fetching medicine type:", error);
       } finally {
           loading.value = false;
       }
};

watch(searchQuery, () => {
       currentPage.value = 1; // Reset to the first page when searching
       fetchMedicineTypes();
   });


// Add new medicine type
const addMedicineType = async () => {
  const toast = useToast();

  try {
    await axios.post('/api/medicine-types', {
      name: medicineTypeName.value,
      abbreviation: medicineTypeAbbreviation.value,
      description: medicineTypeDescription.value,
    });
    showModal.value = false;
    fetchMedicineTypes(); // Refresh the list
    resetForm();
    toast.success('Medicine Type added successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
  } catch (error) {
    console.error('Error adding medicine type:', error);
  }
};


// Update existing medicine type
const updateMedicineType = async () => {
  const toast = useToast();

  try {
    await axios.put(`/api/medicine-types/${editingId.value}`, {
      name: updatedmedicineTypeName.value,
      abbreviation: updatedmedicineTypeAbbreviation.value,
      description: updatedmedicineTypeDescription.value,
    });
    showUpdateModal.value = false;
    fetchMedicineTypes(); // Refresh the list
    resetForm();
    toast.success('Medicine Type updated successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
  } catch (error) {
    console.error('Error updating medicine type:', error);
  }
};

// Reset form
const resetForm = () => {
  medicineTypeName.value = '';
  medicineTypeAbbreviation.value = '';
  medicineTypeDescription.value = '';
  editingId.value = null;
};

// Fetch medicine types on page load
onMounted(() => {
  fetchMedicineTypes();
});


const deleteMedicineType = async () => {
  const toast = useToast();

  try {
    await axios.delete(`/api/medicine-types/${medicineTypeToDelete.value}`);
    closeDeleteModal();
    fetchMedicineTypes(); // Refresh the list
    toast.success('Medicine Type deleted successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
  } catch (error) {
    console.error('Error accured in deleting');
  }
}


const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchMedicineTypes(); // Fetch categories for the selected page
  }
};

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
</script>




<template>
    <Head title="Medicine Type Management" />
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 overflow-auto">
      <div class="p-1 text-center rounded-md mb-2">
        <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
          <!-- Heading Section -->
          <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="ml-2">
            <h1 class="text-2xl font-semibold text-gray-800">{{ t('add_medicine_type') }}</h1>
            <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_add_type') }}</h4>
          </div>

          <!-- Search Input (stacked on small screens) -->
          <div class="w-full lg:w-96 relative">
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="t('search_type')"
              class="border border-blue-500 rounded-lg px-10 py-2 w-full"
            />
            <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
            <ArrowDownIcon class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
          </div>

          <!-- Add New Medicine Type Button -->
          <div class="w-full lg:w-auto mr-2">
            <button
              @click="toggleModal"
              class="w-full lg:w-auto px-4 py-2 text-sm font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-700"
            >
              {{ t('add_new_type') }}
            </button>
          </div>
        </div>
      </div>



      <!-- Medicine Types Table -->
      <div class="bg-gray-200 p-3 rounded shadow-2xl">
        <div v-if="loading" class="text-center py-4 text-gray-600">
            <span>{{ t('loading') }}</span>
        </div>
        <table v-else class="min-w-full bg-white border-collapse">
          <thead>
            <tr class="bg-gray-700 text-white">
              <th class="py-1 px-2 border font-semibold">#</th>
              <th class="py-1 px-2 border font-semibold">{{ t('type_id') }}</th>
              <th class="py-1 px-2 border font-semibold">{{ t('type_name') }}</th>
              <th class="py-1 px-2 border font-semibold">{{ t('abreviation') }}</th>
              <th class="py-1 px-2 border font-semibold">{{ t('desc') }}</th>
              <th class="py-1 px-2 border font-semibold">{{ t('action') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(medicineType, index) in medicineTypes" :key="medicineType.id" class="text-center">
              <td class="py-1 px-2 border">{{ index + 1 }}</td>
              <td class="py-1 px-2 border">{{ medicineType.hashed_id }}</td>
              <td class="py-1 px-2 border">{{ medicineType.name }}</td>
              <td class="py-1 px-2 border">{{ medicineType.abbreviation }}</td>
              <td class="py-1 px-2 border">{{ medicineType.description ? medicineType.description.slice(0, 50) + '...' : medicineType.description }}</td>
              <td class="py-1 px-2 border">
                <button
                  @click="toggleUpdateModal(medicineType)"
                  class="text-sm font-semibold text-white bg-blue-500 rounded-lg px-2 mx-1 py-1 hover:bg-blue-700"
                >
                  {{ t('update') }}
                </button>
                <button
                  @click="openDeleteModal(medicineType.id)"
                  class="text-sm font-semibold text-white bg-red-500 rounded-lg px-2 mx-1 py-1 hover:bg-red-700"
                >
                  {{ t('delete') }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
        <!-- <div v-else class="py-5">
            <h1 class="text-xl font-bold">No Medicine Type!</h1>
        </div> -->
      </div>



            <!-- Pagination Controls -->
  <div class="mt-4 flex justify-center space-x-2 hide-on-print">
    <!-- Previous Button -->
      <button 
        @click="goToPage(currentPage - 1)" 
        :disabled="currentPage === 1" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronRightIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronLeftIcon v-else class="h-5 w-5 text-gray-700" />
      </button>

      <!-- Page Number Display -->
      <span>{{ t('page') }} {{ currentPage }} {{ t('of') }} {{ totalPages }}</span>

      <!-- Next Button -->
      <button 
        @click="goToPage(currentPage + 1)" 
        :disabled="currentPage === totalPages" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronLeftIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronRightIcon v-else class="h-5 w-5 text-gray-700" />
      </button>
    </div>


    <footer class="bg-gray-800 text-white py-5 mt-5 rounded-lg">
      <!-- Copyright -->
      <div class="text-center border-gray-700">
        <p class="text-gray-400">&copy; {{ new Date().getFullYear() }} Item System. All rights reserved.</p>
      </div>
  </footer>
      <!-- /////////////////////// Modals -------- -->

      <transition name="fade">
        <div
          :dir="locale === 'en' ? 'ltr' : 'rtl'"
          v-if="showModal"
          class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 z-50"
        >
          <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg">
            <h2 class="text-xl font-semibold mb-4">{{ t('add_new_type') }}</h2>

            <div class="mb-4">
          <label for="name" class="block text-sm font-semibold">{{ t('type_name') }}</label>
          <input
            v-model="medicineTypeName"
            type="text"
            id="name"
            class="mt-2 p-2 w-full border border-gray-300 rounded"
            :placeholder="t('enter_type_name')"
          />
        </div>
        <div class="mb-4">
          <label for="abbreviation" class="block text-sm font-semibold">{{ t('abreviation') }}</label>
          <input
            v-model="medicineTypeAbbreviation"
            type="text"
            id="abbreviation"
            class="mt-2 p-2 w-full border border-gray-300 rounded"
            :placeholder="t('enter_abreviation')"
          />
        </div>
        <div class="mb-4">
          <label for="description" class="block text-sm font-semibold">{{ t('desc') }}</label>
          <textarea
            v-model="medicineTypeDescription"
            id="description"
            class="mt-2 p-2 w-full border border-gray-300 rounded"
            :placeholder="t('enter_desc')"
          ></textarea>
        </div>

        <div class="flex justify-between">
          <button
            @click="addMedicineType"
            class="px-4 py-2 text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-700"
          >
            {{ t('add_new_type') }}
          </button>

            <button
            @click="toggleModal"
            class="px-4 py-2 text-white bg-gray-600 rounded-lg shadow-lg hover:bg-gray-700"
          >
            {{ t('cancel') }}
          </button>
        </div>
        </div>
    </div>
      </transition>



      <transition name="fade">
        <div
          :dir="locale === 'en' ? 'ltr' : 'rtl'"
          v-if="showUpdateModal"
          class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 z-50"
        >
          <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg">
            <h2 class="text-xl font-semibold mb-4">{{ t('update_type') }}</h2>

            <div class="mb-4">
          <label for="name" class="block text-sm font-semibold">{{ t('type_name') }}</label>
          <input
            v-model="updatedmedicineTypeName"
            type="text"
            id="name"
            class="mt-2 p-2 w-full border border-gray-300 rounded"
            :placeholder="t('enter_type_name')"
          />
        </div>
        <div class="mb-4">
          <label for="abbreviation" class="block text-sm font-semibold">{{ t('abreviation') }}</label>
          <input
            v-model="updatedmedicineTypeAbbreviation"
            type="text"
            id="abbreviation"
            class="mt-2 p-2 w-full border border-gray-300 rounded"
            :placeholder="t('enter_abreviation')"
          />
        </div>
        <div class="mb-4">
          <label for="description" class="block text-sm font-semibold">{{ t('desc') }}</label>
          <textarea
            v-model="updatedmedicineTypeDescription"
            id="description"
            class="mt-2 p-2 w-full border border-gray-300 rounded"
            :placeholder="t('enter_desc')"
          ></textarea>
        </div>

        <div class="flex justify-between">
          <button
            @click="updateMedicineType"
            class="px-4 py-2 text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-700"
          >
            {{ t('update_type') }}
          </button>

            <button
            @click="closeUpdateModal"
            class="px-4 py-2 text-white bg-gray-600 rounded-lg shadow-lg hover:bg-gray-700"
          >
            {{ t('cancel') }}
          </button>
        </div>
        </div>
    </div>
      </transition>

      <transition name="fade">
      <div
        :dir="locale === 'en' ? 'ltr' : 'rtl'"
        v-if="deleteModalOpen"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      >
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h2 class="text-xl font-bold mb-4">{{ t('confirm_delete') }}</h2>
          <p>{{ t('confirm_message') }}</p>
          <div class="mt-4 flex justify-end space-x-4">
            <button
              @click="deleteMedicineType"
              class="px-4 py-2 mx-2 bg-red-500 text-white rounded hover:bg-red-600"
            >
              {{ t('yes') }}
            </button>
            <button
              @click="closeDeleteModal"
              class="px-4 py-2 mx-2 bg-gray-300 rounded hover:bg-gray-400"
            >
              {{ t('no') }}
            </button>
          </div>
        </div>
      </div>
    </transition>

    </div>
</template>
