<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from 'vue';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon, EllipsisVerticalIcon, ServerStackIcon } from '@heroicons/vue/20/solid';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

defineOptions({
  layout: UserDashboardLayout,
});
defineProps(['userRole']);
const currentPage = ref(1);
const totalPages = ref(1);
const loading = ref(true);
const showModal = ref(false);
const supplierData = ref({
  name: '',
  contact_person: '',
  phone_number: '',
  email: '',
  address: '',
  join_date: '',
  total_money: 0,
  received_money: 0,
  remaining_money: 0,
});

// Supplier list to display in the table
const suppliers = ref([]);
const searchQuery = ref('');

// Get CSRF token
const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};

// Fetch supplier data
const fetchSuppliers = async () => {
  const toast = useToast();
  loading.value = true;
  try {
    const response = await axios.get(`http://127.0.0.1:8000/api/suppliers`, {
      params: {
            page: currentPage.value,
            search: searchQuery.value, // Send search query to the backend
        },
    });

    suppliers.value = response.data.data;
    totalPages.value = response.data.last_page;
    } catch (error) {
    toast.error('An error occurred. Please try again later.', {
      position: 'top-right',
      timeout: 5000,
    });
  }finally {
    loading.value = false;  // Stop loading once data is fetched
  }
};

watch(searchQuery, () => {
       currentPage.value = 1; 
       fetchSuppliers();
   });

const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchSuppliers();
  }
};

//===========================================================================
// Open and Close Modal
const openModal = () => {
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
};


const resetForm = () => {
  supplierData.value = {
    name: '',
    contact_person: '',
    phone_number: '',
    email: '',
    address: '',
    join_date: '',
    total_money: 0,
    received_money: 0,
    remaining_money: 0,
  };
  closeModal(); // Close the modal after resetting the form
};

// Add Supplier Function
const addSupplier = async () => {
  const toast = useToast();

  const formData = new FormData();
  formData.append('name', supplierData.value.name);
  formData.append('contact_person', supplierData.value.contact_person);
  formData.append('phone_number', supplierData.value.phone_number);
  formData.append('email', supplierData.value.email);
  formData.append('address', supplierData.value.address);
  formData.append('join_date', supplierData.value.join_date);
  formData.append('total_money', supplierData.value.total_money);
  formData.append('received_money', supplierData.value.received_money);
  formData.append('remaining_money', supplierData.value.remaining_money);

  try {
    const response = await fetch('http://127.0.0.1:8000/api/suppliers', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(), // Ensure CSRF token is included
      },
      body: formData, // Send formData with all fields
    });

    if (response.ok) {
      const data = await response.json();
      toast.success('Supplier added successfully!', {
        position: 'top-right',  // Position of the toaster
        timeout: 3000,          // Duration for the toast to stay visible (in milliseconds)
      });

      resetForm(); // Reset the form and close modal after success
      fetchSuppliers(); // Close the modal on success

      // Reset the form
      supplierData.value = {
        name: '',
        contact_person: '',
        phone_number: '',
        email: '',
        address: '',
        join_date: '',
        total_money: 0,
        received_money: 0,
        remaining_money: 0,
      };
       // Refresh the supplier list after adding
    } else {
      console.error('Error adding supplier:', response.statusText);
    }
  } catch (error) {
    console.error('An error occurred during the supplier addition process:', error);
    toast.error('An error occurred. Please try again later.', {
      position: 'top-right',
      timeout: 5000,
    });
  }
};

// Fetch supplier data when the component is mounted
onMounted(() => {
  fetchSuppliers();
});

//$$$$$$$$$$$$$$$$$$$$$$$$$$$$$  Printing $$$$$$$$$$$$4

const isPrinting = ref(false);
const toPDF = () => { 
    isPrinting.value = true;
    setTimeout(()=>{
        window.print();
        isPrinting.value = false;
    }, 100);
     
};

//================================
const isModalOpen = ref(false);
const supplierToDelete = ref(null); // ID of the supplier to delete
const showUpdateModal = ref(false);
const supplierToUpdate = ref(null); // Store the supplier to update
const dropdownMenus = ref(null);
const activesupplierId = ref(null);

const closeUpdateModal = () => {
  showUpdateModal.value = false;
};

const closeDropdown = () => {
  activesupplierId.value = null;
};


const toggleActions = (supplierId) => {
  activesupplierId.value = activesupplierId.value === supplierId ? null : supplierId;
};

const editsupplier = (supplierId) => {

const supplier = suppliers.value.find(p => p.id === supplierId);
if (supplier) {
  supplierToUpdate.value = { ...supplier }; // Clone supplier to avoid direct mutations
  showUpdateModal.value = true; // Show the modal
} else {
  console.warn('Not found');
}
};

const updateSupplier = async () => {

  const toast = useToast();
  const form = new FormData();
  form.append('name', supplierToUpdate.value.name);
  form.append('contact_person', supplierToUpdate.value.contact_person);
  form.append('phone_number', supplierToUpdate.value.phone_number);
  form.append('email', supplierToUpdate.value.email);
  form.append('address', supplierToUpdate.value.address);
  form.append('join_date', supplierToUpdate.value.join_date);
  form.append('total_money', supplierToUpdate.value.total_money);
  form.append('received_money', supplierToUpdate.value.received_money);
  form.append('remaining_money', supplierToUpdate.value.remaining_money);


  if(supplierToUpdate.value.id){
    form.append('_method', 'PUT');
  }

  try {
    let response;
    if (supplierToUpdate.value.id) {
      // Update existing profile
      response = await axios.post(`http://127.0.0.1:8000/api/suppliers/${supplierToUpdate.value.id}`, form, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      console.log('supplier updated successfully:', response.data);
      showUpdateModal.value = false;
      fetchSuppliers();
      toast.success('Supplier updated successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,
      });
      
    } else {
      // Create new profile
      console.log('Error accured:', response.data);
    }
  } catch (error) {
    console.error('Error saving profile:', error);
  }
};


//================================


// Open the delete confirmation modal
const openDeleteModal = (supplierId) => {
  supplierToDelete.value = supplierId; // Set the supplier to delete
  isModalOpen.value = true; // Open the modal
};

const closeDeleteModal = () => {
  supplierToDelete.value = null; // Reset the supplier ID
  isModalOpen.value = false; // Close the modal
};

// Confirm and delete the supplier via API
const confirmDelete = async () => {
  const toast = useToast();

  if (!supplierToDelete.value) return;

  try {
    const response = await fetch(`http://127.0.0.1:8000/api/suppliers/${supplierToDelete.value}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      toast.success('Supplier deleted successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
        fetchSuppliers(); // Refresh the supplier list
    } else {
      console.error('Error deleting supplier:', response.statusText);
    }
  } catch (error) {
    console.error('Error deleting supplier:', error);
  } finally {
    closeDeleteModal(); // Close the modal after the operation
  }
};

//////////////////////////////////////////////////
// const supplierToPay = ref(null);

const PayMoney = async (supplierId) => {
  sessionStorage.setItem("supplierId", supplierId);
  window.location.href = '/userdashboard/supplier-payment';
}

//======================================== Currency 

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
  <div @click="closeDropdown()">
    <Head title="Supplier Management" />
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 shadow-2xl" >
      <div class="p-2 text-center rounded-md mb-5 hide-on-print">
  <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
      <h1 class="text-2xl font-semibold text-gray-800">{{ t('add_new_supplier') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_add_supplier') }}</h4>
    </div>

    <!-- Search Input (stacked on small screens) -->
      <div class="w-full lg:w-96 relative">
        <!-- Search Input with Icon -->
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="t('search_supplier')"
          class="border border-blue-500 rounded-lg px-10 py-2 w-full"
        />

        <!-- Icon positioned inside the input -->
        <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
        <ArrowDownIcon  class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
      </div>

    <!-- Add New Category Button -->
    <div class="w-full lg:w-auto mr-2">
      <button
        @click="toPDF"
        class="w-full lg:w-auto px-4 py-2 mt-1 mx-1 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gary-900"
      >
      {{ t('pdf') }}
      </button>
      <button
        @click="openModal"
        class="w-full lg:w-auto px-4 py-2 mt-1 mx-1 text-sm font-semibold text-white bg-green-500 rounded-lg shadow-lg hover:bg-green-700"
      >
      {{ t('register_new_supplier') }}
      </button>
    </div>
  </div>
</div>


      <!-- Search Bar -->
      

      <!-- Categories Table -->
  <div class="overflow-x-auto bg-white shadow-lg rounded-lg pt-4">
    <div v-if="loading" class="text-center py-4 text-gray-600">
        <span>{{ t('loading') }}</span>
    </div>
    <table v-else class="min-w-full bg-white border-collapse">
  <!-- Table Header -->
  <thead>
    <tr class="bg-gray-700 text-white">
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">#</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold whitespace-nowrap">{{ t('supplier_name') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_phone') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_address') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_email') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_join_date') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_total_money') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_recieve_money') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_remain_money') }}</th>
      <th class="py-3 px-2 border-b border-gray-300 font-semibold hide-on-print">{{ t('actions') }}</th>
    </tr>
  </thead>
  <!-- Table Body -->
  <tbody>
    <tr v-if="suppliers.length > 0" v-for="(supplier, index) in suppliers" :key="supplier.id" class="hover:bg-purple-50 transition duration-150 ease-in-out">
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ index+1 }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ supplier.name }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ supplier.phone_number }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ supplier.address }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ supplier.email }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700 text-sm">{{ supplier.join_date }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700"> {{ formatCurrency(supplier.total_money, settings.currency) }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ formatCurrency(supplier.received_money, settings.currency) }}</td>
      <td class="py-1 px-2 border border-gray-200 text-gray-700">{{ formatCurrency(supplier.total_money - supplier.received_money, settings.currency) }}</td>
      <td class="py-1 px-2 border border-gray-200 text-center relative hide-on-print">
        <button
          @click.stop="toggleActions(supplier.id)"
          class="p-2 bg-gray-200 text-gray-600 rounded-full hover:bg-gray-300 transition duration-200"
        >
          <EllipsisVerticalIcon class="w-6 h-6 text-gray-700" />
        </button>

        <!-- Dropdown for Edit and Delete -->
        <div
          v-if="activesupplierId === supplier.id"
          ref="setDropdownMenu"
          class="absolute bottom-0 w-40 bg-gray-300 border border-gray-300 rounded-lg shadow-lg transition-transform duration-200 ease-out transform scale-95"
          :class="{'scale-100 opacity-100': activesupplierId === supplier.id, 'scale-95 opacity-0': activesupplierId !== supplier.id},  locale === 'fa' ? 'left-10 origin-top-right' : 'right-10 origin-top-left'"
        >
          <ul class="divide-y divide-gray-200">
            <li>
              <button
                @click="PayMoney(supplier.id);"
                class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
              >
                {{ t('supplier_payment') }}
              </button>
            </li>
            <li>
              <button
                @click="editsupplier(supplier.id); closeDropdown()"
                class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
              >
                {{ t('supplier_edit') }}
              </button>
            </li>
            <li>
              <button
                @click="openDeleteModal(supplier.id); closeDropdown()"
                class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
              >
                {{ t('supplier_delete') }}
              </button>
            </li>
          </ul>
        </div>
      </td>
    </tr>
  </tbody>
</table>
<div v-if="suppliers.length === 0" class="py-5 text-center">
  <h1 class="text-xl font-bold">{{ t('no_supplier') }} </h1>
</div>
</div>

    <!-- Previous Button -->
     <div class="mt-4 p-2 flex justify-center space-x-2 hide-on-print">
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


    <div>
    <div>
    <!-- Add New Stock Button -->

  <!-- Modal -->
  <transition name="fade">
  <div
  :dir="locale === 'en' ? 'ltr' : 'rtl'"
    v-if="showModal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
  >
    <div
      class="bg-gray-200 w-full max-w-3xl p-6 rounded-lg shadow-lg overflow-y-auto relative"
    >
      <button
        @click="closeModal"
        class="absolute top-4 right-4 text-gray-500 hover:text-gray-700"
        aria-label="Close"
      >
        ✖
      </button>
      <h2 class="text-2xl font-bold mb-6 text-center">{{ t('add_new_supplier') }}</h2>
      <form @submit.prevent="addSupplier" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Supplier Name -->
        <div class="form-group">
          <label for="name" class="font-medium text-gray-700">{{ t('supplier_name') }}</label>
          <input
            type="text"
            id="name"
            v-model="supplierData.name"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Contact Person -->
        <div class="form-group">
          <label for="contact_person" class="font-medium text-gray-700">{{ t('contact_person') }}</label>
          <input
            type="text"
            id="contact_person"
            v-model="supplierData.contact_person"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Phone Number -->
        <div class="form-group">
          <label for="phone_number" class="font-medium text-gray-700">{{ t('supplier_phone') }}</label>
          <input
            type="text"
            id="phone_number"
            v-model="supplierData.phone_number"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email" class="font-medium text-gray-700">{{ t('supplier_email') }}</label>
          <input
            type="email"
            id="email"
            v-model="supplierData.email"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Address -->
        <div class="form-group">
          <label for="address" class="font-medium text-gray-700">{{ t('supplier_address') }}</label>
          <input
            type="text"
            id="address"
            v-model="supplierData.address"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Join Date -->
        <div class="form-group">
          <label for="join_date" class="font-medium text-gray-700">{{ t('supplier_join_date') }}</label>
          <input
            type="date"
            id="join_date"
            v-model="supplierData.join_date"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>


        <!-- Submit and Cancel Buttons -->
        <div class="form-group col-span-1 md:col-span-2 flex justify-end items-center gap-4">
          <button
            type="submit"
            class="px-6 py-2 bg-blue-500 text-white font-semibold rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400"
          >
          {{ t('add') }}
          </button>
          <button
            @click="closeModal"
            type="button"
            class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-md shadow-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400"
          >
          {{ t('cancel') }}
          </button>
        </div>
      </form>

    </div>
  </div>
</transition>


    <!-- Update Stock Button -->

  <!-- Modal -->
  <transition name="fade">
  <div
  :dir="locale === 'en' ? 'ltr' : 'rtl'"
    v-if="showUpdateModal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
  >
    <div
      class="bg-gray-200 w-full max-w-3xl p-6 rounded-lg shadow-lg overflow-y-auto relative"
    >
      <button
        @click="closeUpdateModal"
        class="absolute top-4 right-4 text-gray-500 hover:text-gray-700"
        aria-label="Close"
      >
        ✖
      </button>
      <h2 class="text-2xl font-bold mb-6 text-center">{{ t('update_supplier') }}</h2>
      <form @submit.prevent="updateSupplier" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Supplier Name -->
        <div class="form-group">
          <label for="name" class="font-medium text-gray-700">{{ t('supplier_name') }}</label>
          <input
            type="text"
            id="name"
            v-model="supplierToUpdate.name"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Contact Person -->
        <div class="form-group">
          <label for="contact_person" class="font-medium text-gray-700">{{ t('contact_person') }}</label>
          <input
            type="text"
            id="contact_person"
            v-model="supplierToUpdate.contact_person"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Phone Number -->
        <div class="form-group">
          <label for="phone_number" class="font-medium text-gray-700">{{ t('supplier_phone') }}</label>
          <input
            type="text"
            id="phone_number"
            v-model="supplierToUpdate.phone_number"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email" class="font-medium text-gray-700">{{ t('supplier_email') }}</label>
          <input
            type="email"
            id="email"
            v-model="supplierToUpdate.email"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Address -->
        <div class="form-group">
          <label for="address" class="font-medium text-gray-700">{{ t('supplier_address') }}</label>
          <input
            type="text"
            id="address"
            v-model="supplierToUpdate.address"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Join Date -->
        <div class="form-group">
          <label for="join_date" class="font-medium text-gray-700">{{ t('supplier_join_date') }}</label>
          <input
            type="date"
            id="join_date"
            v-model="supplierToUpdate.join_date"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Submit and Cancel Buttons -->
        <div class="form-group col-span-1 md:col-span-2 flex justify-end items-center gap-4">
          <button
            type="submit"
            class="px-6 py-2 bg-blue-500 text-white font-semibold rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400"
          >
          {{ t('update') }}
          </button>
          <button
            @click="closeUpdateModal"
            type="button"
            class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-md shadow-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400"
          >
          {{ t('cancel') }}
          </button>
        </div>
      </form>

    </div>
  </div>
</transition>
  

<transition name="fade">
      <div
      :dir="locale === 'en' ? 'ltr' : 'rtl'"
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
  </div>
</div>

    </div>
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

/* Modal Styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}
.modal-content {
  background: white;
  padding: 20px;
  border-radius: 8px;
  width: 500px;
  max-width: 90%;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}
.form-group {
  margin-bottom: 15px;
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
