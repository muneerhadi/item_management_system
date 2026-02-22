<script setup>
import { ref, onMounted, computed, watch, reactive } from 'vue';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { MagnifyingGlassIcon, ArrowDownIcon, EllipsisVerticalIcon } from '@heroicons/vue/20/solid';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import { useI18n } from 'vue-i18n';

defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
const showModal = ref(false);
const loading = ref(true);
const products = ref([]);
const suppliers = ref([]);
const searchQuery = ref('');
const toast = useToast();

// Correct usage of reactive (no `.value`)
const purchaseForm = reactive({
  product_id: '',
  supplier_id: '',
  quantity: '',
  total_amount: '',
  purchase_date: '',
});

// Fetch products and suppliers
const fetchData = async () => {
  try {
    const productResponse = await axios.get('/api/products');
    const supplierResponse = await axios.get('/api/get-supplier-data');

    if (productResponse.data && Array.isArray(productResponse.data.data)) {
      products.value = productResponse.data.data;
    } else {
      console.error('Invalid product data:', productResponse.data);
    }

    if (supplierResponse.data && Array.isArray(supplierResponse.data)) {
      suppliers.value = supplierResponse.data;
    } else {
      console.error('Invalid supplier data:', supplierResponse.data);
    }
  } catch (error) {
    console.error('Error fetching data:', error);
  } finally {
    loading.value = false;
  }
};

// Toggle modal visibility
const openModal = () => {
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
};

// Handle form submission
const handleSubmit = async () => {
  const data = {
    product_id: purchaseForm.product_id,
    supplier_id: purchaseForm.supplier_id,
    quantity: purchaseForm.quantity,
    total_amount: purchaseForm.total_amount,
    purchase_date: purchaseForm.purchase_date,
  };

  try {
    const response = await axios.post('/api/purchases', data);

    if (response.data.success) {
      toast.success('Purchase added successfully!', {
        position: 'top-right',
        timeout: 2000,
      });

      if (typeof fetchPurchases === 'function') {
        fetchPurchases(); // make sure this exists
      }

      closeModal();

      // Reset form
      purchaseForm.product_id = '';
      purchaseForm.supplier_id = '';
      purchaseForm.quantity = '';
      purchaseForm.total_amount = '';
      purchaseForm.purchase_date = '';
    } else {
      toast.error('Failed to add purchase. Please try again.');
      console.error('Failed to add purchase:', response.data.message);
    }
  } catch (error) {
    toast.error('Error submitting purchase.');
    console.error('Submission error:', error);
  }
};

// Fetch data on mount
onMounted(() => {
  fetchData();
});


// ========================
// Fetch data on component mount
// ========================
onMounted(() => {
  fetchData();
}
);

// ========================
// Fetch purchases data
// ========================

const purchases = ref([]); // This will store the fetched purchase data

const fetchPurchases = async () => {
  try {
    const response = await fetch('/api/purchases');
    const data = await response.json();
    if (response.ok) {
      purchases.value = data.map(purchase => ({
        ...purchase,
        product_name: purchase.product.name,
        supplier_name: purchase.supplier.name,
      }));
    } else {
      console.error('Failed to fetch purchases:', data.message);
    }
  } catch (error) {
    console.error('Error fetching purchases:', error);
  }finally {
    loading.value = false;  // Stop loading once data is fetched
  }
};


// Fetch purchases on component mount
onMounted(() => {
  fetchPurchases();
});


const filteredPurchases = computed(() => {
  if (!searchQuery.value) return purchases.value;
  const query = searchQuery.value.toLowerCase();
  return purchases.value.filter( purchase =>
    purchase.product_name.toLowerCase().includes(query) ||
    purchase.supplier_name.toLowerCase().includes(query)
  );
});


const currentPage = ref(1)
const itemsPerPage = 8


// Calculate total pages
const totalPages = computed(() => Math.ceil(filteredPurchases.value.length / itemsPerPage))

// Paginated data
const paginatedPurchases = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return filteredPurchases.value.slice(start, end)
})

const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

//$$$$$$$$$$$$$$$$$$$$$$$$$$$$$  Printing $$$$$$$$$$$$4

const isPrinting = ref(false);
const toPDF = () => { 
    isPrinting.value = true;
    setTimeout(()=>{
        window.print();
        isPrinting.value = false;
    }, 100);
     
};

//=======================================================================================



const isModalOpen = ref(false);
const purchaseToDelete = ref(null); // ID of the purchase to delete
const showUpdateModal = ref(false);
const purchaseToUpdate = ref(null); // Store the purchase to update
const dropdownMenus = ref(null);
const activepurchaseId = ref(null);

const closeUpdateModal = () => {
  showUpdateModal.value = false;
};

const closeDropdown = () => {
  activepurchaseId.value = null;
};


const toggleActions = (purchaseId) => {
  activepurchaseId.value = activepurchaseId.value === purchaseId ? null : purchaseId;
};

const editpurchase = (purchaseId) => {

const purchase = purchases.value.find(p => p.id === purchaseId);
if (purchase) {
  purchaseToUpdate.value = { ...purchase }; // Clone purchase to avoid direct mutations
  showUpdateModal.value = true; // Show the modal
} else {
  console.warn('Not found');
}
};

const updatepurchase = async () => {

  const toast = useToast();
  const form = new FormData();
  form.append('product_id', purchaseToUpdate.value.product_id);
  form.append('supplier_id', purchaseToUpdate.value.supplier_id);
  form.append('quantity', purchaseToUpdate.value.quantity);
  form.append('total_amount', purchaseToUpdate.value.total_amount);
  form.append('purchase_date', purchaseToUpdate.value.purchase_date);



  if(purchaseToUpdate.value.id){
    form.append('_method', 'PUT');
  }

  try {
    let response;
    if (purchaseToUpdate.value.id) {
      // Update existing profile
      response = await axios.post(`http://127.0.0.1:8000/api/purchases/${purchaseToUpdate.value.id}`, form, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      console.log('purchase updated successfully:', response.data);
      showUpdateModal.value = false;
      fetchPurchases();
      toast.success('Purchase updated successfully!', {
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
const openDeleteModal = (purchaseId) => {
  purchaseToDelete.value = purchaseId; // Set the purchase to delete
  isModalOpen.value = true; // Open the modal
};

const closeDeleteModal = () => {
  purchaseToDelete.value = null; // Reset the purchase ID
  isModalOpen.value = false; // Close the modal
};

// Confirm and delete the purchase via API
const confirmDelete = async () => {
  const toast = useToast();

  if (!purchaseToDelete.value) return;

  try {
    const response = await fetch(`http://127.0.0.1:8000/api/purchases/${purchaseToDelete.value}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      toast.success('Purchase deleted successfully!', {
          position: 'top-right',  // Position of the toaster
          timeout: 2000,          // Duration for the toast to stay visible (in milliseconds)
        });
        fetchPurchases(); // Refresh the purchase list
    } else {
      console.error('Error deleting purchase:', response.statusText);
    }
  } catch (error) {
    console.error('Error deleting purchase:', error);
  } finally {
    closeDeleteModal(); // Close the modal after the operation
  }
};

//================================= Excel

const showExcelModal = ref(null);

const excelModal = ()=>{
  showExcelModal.value = true;
}

const excelCloseModal = ()=>{
  showExcelModal.value = false;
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
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 overflow-auto shadow-2xl">
      <div class="bg-gray-100 p-2 text-center rounded-md hide-on-print">
    <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div  :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
      <h1 class="text-3xl font-semibold text-gray-800">{{ t('add_purchase') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_add_purchase') }}</h4>
    </div>

    <!-- Search Input (stacked on small screens) -->
      <div class="w-full lg:w-96 relative">
        <!-- Search Input with Icon -->
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="t('search_purchase')"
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
        class="w-full lg:w-auto px-1 py-2 m-1 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gary-900"
      >
      {{ t('pdf') }}
      </button>
      <!-- <button
        @click="excelModal"
        class="w-full lg:w-auto px-1 py-2 m-1 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gary-900"
      >
        {{ t('upload_excel') }}
      </button> -->
      <button
        @click="openModal"
        class="w-full lg:w-auto px-1 m-1 py-2 text-sm font-semibold text-white bg-green-500 rounded-lg shadow-lg hover:bg-green-700"
      >
        {{ t('add_purchase') }}
      </button>
    </div>
  </div>
</div>


      <!-- Search Bar -->
      

      <!-- Categories Table -->
  <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
    <div v-if="loading" class="text-center py-4 text-gray-600">
        <span>{{ t('loading') }}</span>
    </div>
    <table v-else class="min-w-full bg-white border-collapse">
    <!-- Table Header -->
    <thead class="uppercase">
      <tr class="bg-gray-700 text-white" :class="locale === 'fa' ? 'text-right' : 'text-left'">
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('product_name') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('supplier_name') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('quantity') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('purchase_price') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('total_amount') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold">{{ t('purchase_date') }}</th>
        <th class="py-1 px-2 border-b border-gray-300 font-semibold hide-on-print">{{ t('action') }}</th>
      </tr>
    </thead>
    
    <!-- Table Body -->
    <tbody :class="locale === 'fa' ? 'text-right' : 'text-left'">
  <tr
    v-if="paginatedPurchases.length > 0"
    v-for="purchase in paginatedPurchases"
    :key="purchase.id"
    class="hover:bg-purple-50 transition duration-150 ease-in-out"
  >
  <td class="py-1 px-2 border border-gray-200 text-gray-700">
    {{ purchase.product_name }}
  </td>
  <td class="py-1 px-2 border border-gray-200 text-gray-700">
    {{ purchase.supplier_name }}
  </td>

    <td class="py-1 px-2 border border-gray-200 text-gray-700">
      {{ purchase.quantity }}
    </td>
    <td class="py-1 px-2 border border-gray-200 text-gray-700">
      {{ formatCurrency(purchase.purchase_price ?? 0, settings.currency) }}
    </td>
    <td class="py-1 px-2 border border-gray-200 text-gray-700">
      {{ formatCurrency(purchase.quantity * purchase.purchase_price, settings.currency) }}
    </td>
    <td class="py-1 px-2 border border-gray-200 text-gray-700">
      {{ purchase.purchase_date }}
    </td>


    <td class="py-1 px-2 border border-gray-200 relative hide-on-print">
          <button
            @click.stop="toggleActions(purchase.id)"
            class="p-2 bg-gray-200 text-gray-600 rounded-full hover:bg-gray-300 transition duration-200"
          >
            <EllipsisVerticalIcon class="w-6 h-6 text-gray-700" />
          </button>

          <!-- Dropdown for Edit and Delete -->
          <div
            v-if="activepurchaseId === purchase.id"
            ref="setDropdownMenu"
            class="absolute bottom-0 w-40 bg-gray-300 border border-gray-300 rounded-lg shadow-lg transition-transform duration-200 ease-out transform scale-95"
            :class="{'scale-100 opacity-100': activepurchaseId === purchase.id, 'scale-95 opacity-0': activepurchaseId !== purchase.id},  locale === 'fa' ? 'left-14 origin-top-right' : 'right-14 origin-top-left'"
          >
            <ul class="divide-y divide-gray-200">
              <li>
                <button
                  @click="editpurchase(purchase.id); closeDropdown()"
                  class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
                >
                  {{ t('edit') }}
                </button>
              </li>
              <li>
                <button
                  @click="openDeleteModal(purchase.id); closeDropdown()"
                  class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
                >
                  {{ t('delete') }}
                </button>
              </li>
            </ul>
          </div>
        </td>
  </tr>
</tbody>
  </table>
  <div v-if="totalPages > 1" class="mt-4 flex justify-center items-center space-x-2">
  <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1"
    class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50">
    Prev
  </button>

  <button
    v-for="page in totalPages"
    :key="page"
    @click="goToPage(page)"
    :class="['px-3 py-1 rounded', currentPage === page ? 'bg-purple-500 text-white' : 'bg-gray-200 hover:bg-gray-300']"
  >
    {{ page }}
  </button>

  <button @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages"
    class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50">
    Next
  </button>
</div>
  <div class="py-5 text-center" v-if="!loading && filteredPurchases.length === 0">
    <h1 class="text-xl font-bold">{{ t('no_purchase') }}</h1>
 </div>
</div>


<!-- //////////////////////////////////////////////   modals //////////////////// -->
  <!-- Modal for Adding New Purchase -->

   <Transition name="fade">
  <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
      <h2 class="text-2xl font-semibold mb-4">{{ t('add_purchase') }}</h2>

      <form @submit.prevent="handleSubmit">
        <!-- Product Name Dropdown -->
        <div class="mb-4">
          <label for="product_name" class="block text-sm font-medium text-gray-700">{{ t('product_name') }}</label>
          <select
            id="product_name"
            v-model="purchaseForm.product_id"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          >
            <option v-for="product in products" :key="product.id" :value="product.id"> <!-- Use product.id as value -->
              {{ product.name }}
            </option>
          </select>
        </div>


        <!-- Supplier Name Dropdown -->
        <div class="mb-4">
          <label for="supplier_name" class="block text-sm font-medium text-gray-700">{{ t('supplier_name') }}</label>
          <select
            id="supplier_name"
            v-model="purchaseForm.supplier_id" 
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          >
            <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id"> <!-- Use supplier.id as value -->
              {{ supplier.name }}
            </option>
          </select>
        </div>


        <!-- Quantity Input -->
        <div class="mb-4">
          <label for="quantity" class="block text-sm font-medium text-gray-700">{{ t('quantity') }}</label>
          <input
            id="quantity"
            v-model="purchaseForm.quantity"
            type="number"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          />
        </div>

        <!-- Purchase Date Input -->
        <div class="mb-4">
          <label for="purchase_date" class="block text-sm font-medium text-gray-700">{{ t('purchase_date') }}</label>
          <input
            id="purchase_date"
            v-model="purchaseForm.purchase_date"
            type="date"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          />
        </div>

        <!-- Modal Actions -->
        <div class="flex justify-end space-x-4">
          <button
            type="button"
            @click="closeModal"
            class="px-4 py-2 mx-2 text-sm font-semibold text-gray-700 bg-gray-300 rounded-lg hover:bg-gray-400"
          >
            {{ t('cancel') }}
          </button>
          <button
            type="submit"
            class="px-4 py-2 mx-2 text-sm font-semibold text-white bg-blue-500 rounded-lg hover:bg-blue-600"
          >
          {{ t('add') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</Transition>



<Transition name="fade">
  <div v-if="showUpdateModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
      <h2 class="text-2xl font-semibold mb-4">{{ t('update_purchase') }}</h2>

      <form @submit.prevent="updatepurchase">
        <!-- Product Name Dropdown -->
        <div class="mb-4">
          <label for="product_name" class="block text-sm font-medium text-gray-700">{{ t('product_name') }}</label>
          <select
            id="product_name"
            v-model="purchaseToUpdate.product_id"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          >
            <option v-for="product in products" :key="product.id" :value="product.id"> <!-- Use product.id as value -->
              {{ product.name }}
            </option>
          </select>
        </div>


        <!-- Supplier Name Dropdown -->
        <div class="mb-4">
          <label for="supplier_name" class="block text-sm font-medium text-gray-700">{{ t('supplier_name') }}</label>
          <select
            id="supplier_name"
            v-model="purchaseToUpdate.supplier_id" 
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          >
            <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id"> <!-- Use supplier.id as value -->
              {{ supplier.name }}
            </option>
          </select>
        </div>


        <!-- Quantity Input -->
        <div class="mb-4">
          <label for="quantity" class="block text-sm font-medium text-gray-700">{{ t('quantity') }}</label>
          <input
            id="quantity"
            v-model="purchaseToUpdate.quantity"
            type="number"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          />
        </div>


        <!-- Purchase Date Input -->
        <div class="mb-4">
          <label for="purchase_date" class="block text-sm font-medium text-gray-700">{{ t('purchase_date') }}</label>
          <input
            id="purchase_date"
            v-model="purchaseToUpdate.purchase_date"
            type="date"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm"
            required
          />
        </div>

        <!-- Modal Actions -->
        <div class="flex justify-end space-x-4">
          <button
            type="button"
            @click="closeUpdateModal"
            class="px-4 py-2 mx-2 text-sm font-semibold text-gray-700 bg-gray-300 rounded-lg hover:bg-gray-400"
          >
          {{ t('cancel') }}
          </button>
          <button
            type="submit"
            class="px-4 py-2 mx-2 text-sm font-semibold text-white bg-blue-500 rounded-lg hover:bg-blue-600"
          >
          {{ t('update') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</Transition>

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

    <transition name="fade">
      <div
        v-if="showExcelModal"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      >
      
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <button
            @click="excelCloseModal"
            class="top-4 right-4 text-gray-500 hover:text-gray-700"
            aria-label="Close"
          >
            ✖
          </button>
          <div class="p-5">
            <h2 class="text-xl font-bold">Choose Excel File</h2>
            <div class="mt-4 flex justify-end space-x-4">
              <input type="file">
            </div>
            <div class="">
              <button
              @click=""
              class="text-xl bg-blue-300 rounded px-2 py-1 mt-3 font-bold"
            >
              Import
            </button>
            </div>
          </div>
        </div>
      </div>
    </transition>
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