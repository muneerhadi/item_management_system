<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import axios from 'axios';

const toast = useToast();
defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
// Modal visibility state
const showModal = ref(false);
const isModalOpen = ref(false);
const showUpdateModal = ref(false);
const categoryToDelete = ref(null);
const loading = ref(true);

// Form data for new category
const categoryName = ref('');
const categoryDescription = ref('');

// Form data for updating category
const updatedCategoryName = ref('');
const updatedCategoryDescription = ref('');

// Category list and pagination
const categories = ref([]);
const currentPage = ref(1);
const totalPages = ref(1);
const searchQuery = ref('');

// CSRF Token
const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};

// Toggle modal
const toggleModal = () => {
  showModal.value = !showModal.value;
};

// Fetch categories from API
const fetchCategories = async () => {
  loading.value = true;
  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/categories`, {
      params: {
        page: currentPage.value,
        search: searchQuery.value,
      },
    });
    categories.value = response.data.data;
    totalPages.value = response.data.last_page;
  } catch (error) {
    console.error("Error fetching categories:", error);
  } finally {
    loading.value = false;
  }
};

// Watch search input and reset page
watch(searchQuery, () => {
  currentPage.value = 1;
  fetchCategories();
});

// Handle new category submit
const addCategory = async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/categories', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
      body: JSON.stringify({
        name: categoryName.value,
        description: categoryDescription.value,
      }),
      credentials: 'same-origin',
    });

    if (!response.ok) {
      throw new Error('Error adding category');
    }

    // Refresh the list
    await fetchCategories();

    // Reset form and close modal
    categoryName.value = '';
    categoryDescription.value = '';
    showModal.value = false;

    toast.success('Category added successfully!', {
      position: 'top-right',
      timeout: 2000,
    });
  } catch (error) {
    console.error('Error adding category:', error);
    toast.error('Failed to add category.', {
      position: 'top-right',
    });
  }
};

// Handle pagination
const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchCategories();
  }
};

// On mount fetch initial data
onMounted(() => {
  fetchCategories();
});


// Declare a ref for the category being updated
const categoryToUpdate = ref(null); // To store the selected category for updating

// Open the update modal and populate the fields with the selected category's data
const openUpdateModal = (category) => {
  categoryToUpdate.value = category; // Set the selected category
  updatedCategoryName.value = category.name; // Populate the name field
  updatedCategoryDescription.value = category.description; // Populate the description field
  showUpdateModal.value = true; // Open the update modal
};

// Close the update modal and reset fields
const closeUpdateModal = () => {
  showUpdateModal.value = false; // Hide the modal
  categoryToUpdate.value = null; // Clear the selected category
  updatedCategoryName.value = ''; // Reset the name field
  updatedCategoryDescription.value = ''; // Reset the description field
};

// Handle category update
const updateCategory = async () => {
  if (!categoryToUpdate.value) return; // Ensure there's a category to update

  try {
    const response = await fetch(
      `http://127.0.0.1:8000/api/categories/${categoryToUpdate.value.id}`, // API endpoint
      {
        method: 'PUT', // HTTP method
        headers: {
          'Content-Type': 'application/json', // Request content type
          'X-CSRF-TOKEN': getCsrfToken(), // Include CSRF token
        },
        body: JSON.stringify({
          name: updatedCategoryName.value, // Updated name
          description: updatedCategoryDescription.value, // Updated description
        }),
        credentials: 'same-origin', // Include same-origin credentials
      }
    );

    if (!response.ok) {
      const error = await response.json();
      throw new Error(error.message || 'Error updating category');
    }

    const updatedCategory = await response.json();

    // Update the local categories list with the updated category
    const index = categories.value.findIndex(
      (category) => category.id === updatedCategory.id
    );
    if (index !== -1) {
      categories.value[index] = updatedCategory; // Replace the category in the list
    }

    closeUpdateModal(); // Close the modal after a successful update
    toast.success('Category updated successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
  } catch (error) {
    console.error('Error updating category:', error);
  }
};


// Delete category modal functions
const openDeleteModal = (categoryId) => {
  categoryToDelete.value = categoryId; // Store the ID of the category to delete
  isModalOpen.value = true; // Show the modal
};

const closeDeleteModal = () => {
  isModalOpen.value = false; // Hide the modal
  categoryToDelete.value = null; // Reset the category ID
};

const confirmDelete = async () => {
  if (!categoryToDelete.value) return;

  try {
    const response = await fetch(
      `http://127.0.0.1:8000/api/categories/${categoryToDelete.value}`,
      {
        method: "DELETE",
        headers: {
          Authorization: `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
          "X-CSRF-TOKEN": getCsrfToken(),
        },
        credentials: "same-origin",
      }
    );

    if (!response.ok) {
      throw new Error("Error deleting category");
    }

    // Remove the deleted category from the categories array
    categories.value = categories.value.filter(
      (category) => category.id !== categoryToDelete.value
    );

    closeDeleteModal(); // Close the modal after successful deletion
    toast.success('Category deleted successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
  } catch (error) {
    console.error("Error deleting category:", error);
  }
};

//$$$$$$$$$$$$$$$$$$$$$$$$$$$$$  Printing $$$$$$$$$$$$4

const isPrinting = ref(false);
const toPDF = () => { 
    isPrinting.value = true;
    setTimeout(()=>{
        window.print();
        isPrinting.value = false;
    }, 100);
     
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
    <Head title="Category Management" />
    <div class="flex-1 overflow-auto">
    <div class="p-1 text-center rounded-md mb-2">
  <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2 hide-on-print">
      <h1 class="text-2xl font-semibold text-gray-800">{{ t('add_new_category') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_add_category') }}</h4>
    </div>

    <!-- Search Input (stacked on small screens) -->
      <div class="w-full lg:w-96 relative hide-on-print">
        <!-- Search Input with Icon -->
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="t('search_category')"
          class="border border-blue-500 rounded-lg px-10 py-2 w-full"
        />

        <!-- Icon positioned inside the input -->
        <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
        <ArrowDownIcon  class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
      </div>

    <!-- Add New Category Button -->
    <div class="w-full lg:w-auto mr-2 hide-on-print">
      <button
        @click="toPDF"
        class="w-full lg:w-auto px-4 py-2 mx-1 mt-1 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gary-900"
      >
      {{ t('pdf') }}

      </button>

      <button
        @click="toggleModal"
        class="w-full lg:w-auto px-4 py-2 mx-1 mt-1 text-sm font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-700"
      >
      {{ t('register_new_category') }}
      </button>
    </div>
  </div>
</div>


      <!-- Search Bar -->
      

      <!-- Categories Table -->
  <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
  <!-- Show loading message when data is being fetched -->
  <div v-if="loading" class="text-center py-4 text-gray-600">
    <span>
      {{ t('loading') }}
    </span>

  </div id="printableTable">
  <table v-else class="min-w-full bg-white border-collapse">
    <!-- Table Header -->
    <thead>
      <tr class="bg-gray-700 text-white">
        <th class="py-1 px-2 border border-gray-300 font-semibold">#</th>
        <th class="py-1 px-2 border border-gray-300 font-semibold">{{t('category_id')}}</th>
        <th class="py-1 px-2 border border-gray-300 font-semibold">{{t('category_name')}}</th>
        <th class="py-1 px-2 border border-gray-300 font-semibold">{{t('category_description')}}</th>
        <th class="py-1 px-2 border border-gray-300 font-semibold hide-on-print">{{t('category_edit')}}</th>
        <th class="py-1 px-2 border border-gray-300 font-semibold hide-on-print">{{t('category_delete')}}</th>
      </tr>
    </thead>
    <!-- Table Body -->
    <tbody>
      <tr
        v-if="categories.length > 0"
        v-for="(category, index) in categories"
        :key="category.id"
        class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
      >
      <td class="py-1 px-2 border border-gray-200 text-gray-700">
          {{ index + 1 }}
      </td>
        <!-- ID Column -->
        <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ category.hashed_id}}</td>
        <!-- Name Column with truncation if longer than 15 characters -->
        <td class="py-1 px-2 border border-gray-200 text-gray-700">
          {{ category.name.length > 20 ? category.name.slice(0, 20) + '...' : category.name }}
        </td>
        <!-- Description Column with truncation if longer than 40 characters -->
        <td class="py-1 px-2 border border-gray-200 text-gray-700">
          {{ category.description ? category.description.slice(0, 40) + '...' : category.description }}
        </td>
        <!-- Actions Column -->
        <td class="py-1 px-2 border border-gray-200 text-center hide-on-print">
          <!-- Edit Button -->
          <button
            @click="openUpdateModal(category)"
            class="mx-1 p-2 bg-yellow-500 text-white rounded-full hover:bg-yellow-600 transition"
          >
            <PencilIcon class="w-5 h-5 text-white" />
          </button>
          <!-- Delete Button -->
          
        </td>
        <td class="py-1 px-2 border border-gray-200 text-center hide-on-print">
        
    <!-- Delete Button -->
    <button
      @click="openDeleteModal(category.id)"
      class="mx-1 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition"
    >
      <TrashIcon class="w-5 h-5 text-white" />
    </button>
     </td>
      </tr>
    </tbody>
  </table>
  <div v-if="categories.length === 0" class="text-center py-5">
      <h1 class="text-xl font-bold">{{ t('no_category') }}</h1>
  </div>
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


      <!-- Add Category Modal -->
      <transition name="fade">
        <div
          v-if="showModal"
          class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 z-50"
        >
          <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg">
            <h2 class="text-xl font-semibold mb-4">{{ t('add_new_category') }}</h2>

            <label class="block mb-2 text-gray-700">
              {{ t('category_name') }}
              <input
                v-model="categoryName"
                type="text"
                class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
                :placeholder="t('enter_category_name')"
                required
              />
            </label>

            <label class="block mb-4 text-gray-700">
              {{ t('category_description') }}
              <input
                v-model="categoryDescription"
                type="text"
                class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
                :placeholder="t('enter_category_desc')"
                required
              />
            </label>

            <div class="flex items-center justify-end">
              <button
                @click="toggleModal"
                class="px-4 py-2 mx-2 mr-2 text-sm font-semibold text-gray-600 bg-gray-200 rounded-lg hover:bg-gray-300"
              >
                {{ t('cancel') }}
              </button>
              <button
                @click="addCategory"
                class="px-4 py-2 mx-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700"
              >
              {{ t('add_category') }}
              </button>
            </div>
          </div>
        </div>
      </transition>

          <!-- Confirmation Modal -->
    <transition name="fade">
      <div
        v-if="isModalOpen"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      >
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h2 class="text-xl font-bold mb-4">{{ t('confirm_delete') }}</h2>
          <p>{{ t('confirm_message') }}</p>
          <div class="mt-4 flex justify-end space-x-4">
            <button
              @click="confirmDelete"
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

      <!-- Update Modal -->
  <transition name="fade">
    <div
      v-if="showUpdateModal"
      class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
    >
      <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg">
        <h2 class="text-xl font-semibold mb-4">{{ t('update_category') }}</h2>

        <!-- Form -->
        <div class="mb-4">
          <label class="block mb-2 text-gray-700">{{ t('category_name') }}</label>
          <input
            v-model="updatedCategoryName"
            type="text"
            class="w-full border rounded px-4 py-2"
            placeholder="Enter category name"
          />
        </div>

        <div class="mb-4">
          <label class="block mb-2 text-gray-700">{{ t('category_description') }}</label>
          <textarea
            v-model="updatedCategoryDescription"
            class="w-full border rounded px-4 py-2"
            placeholder="Enter category description"
          ></textarea>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-4">
          <button
            @click="updateCategory"
            class="px-4 py-2 mx-2 bg-blue-500 text-white rounded hover:bg-blue-600"
          >
            {{ t('update') }}
          </button>
          <button
            @click="closeUpdateModal"
            class="px-4 py-2 mx-2 bg-gray-300 rounded hover:bg-gray-400"
          >
            {{ t('cancel') }}
          </button>
        </div>
      </div>
    </div>
  </transition>
    </div>
</template>

<style scoped>

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.5s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
.fade-enter-to, .fade-leave-from {
  opacity: 1;
}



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


</style>