<script setup>
import { ref, watch, onMounted } from 'vue';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ArrowDownIcon, MagnifyingGlassIcon, EllipsisVerticalIcon, ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/20/solid';
import axios from 'axios';
import { useToast } from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import { useI18n } from 'vue-i18n';

const toast = useToast();
const { t, locale } = useI18n();
defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});

// UI State
const loading = ref(true);
const showModal = ref(false);
const isModalOpen = ref(false);
const showUpdateModal = ref(false);
const showExcelModal = ref(false);
const isPrinting = ref(false);

// Product state
const products = ref([]);
const pagination = ref({});
const currentPage = ref(1);
const totalPages = ref(1);
const activeProductId = ref(null);
const productToDelete = ref(null);
const productToUpdate = ref(null);
const dropdownMenus = ref({});
const categories = ref([]);
const medicineTypes = ref([]);
const selectedCategory = ref('all');
const selectedMedicineType = ref('all');
const selectedModalCategory = ref('');
const selectedModalMedicineType = ref('');
const expiredOnly = ref(false);
const activeOnly = ref(false);
const searchQuery = ref('');

// Form fields
const productName = ref('');
const productQuantity = ref(0);
const productPurchasePrice = ref(0);
const productSalePrice = ref(0);
const productManufactureDate = ref('');
const productExpiryDate = ref('');
const productBarcode = ref('');
const productImage = ref(null);
const barcodeError = ref('');

// Settings
const settings = ref({
  currency: '',
  language: '',
  stock_amount_status: '',
});
const stock_amount_status = ref('');

// Modal handling
const closeModal = () => showModal.value = false;
const toggleModal = () => showModal.value = true;
const resetAddForm = () => {
  productName.value = '';
  productQuantity.value = 0;
  productPurchasePrice.value = 0;
  productSalePrice.value = 0;
  productManufactureDate.value = '';
  productExpiryDate.value = '';
  productBarcode.value = '';
  productImage.value = null;
  selectedModalCategory.value = '';
  selectedModalMedicineType.value = '';
  barcodeError.value = '';
};
const openDeleteModal = (productId) => {
  productToDelete.value = productId;
  isModalOpen.value = true;
};
const closeDeleteModal = () => {
  productToDelete.value = null;
  isModalOpen.value = false;
};
const excelModal = () => showExcelModal.value = true;
const excelCloseModal = () => showExcelModal.value = false;

// CSRF token helper (if using session-based auth)
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Fetch categories and medicine types
const fetchCategories = async () => {
  try {
    const base = window.location?.origin || '';
    const response = await fetch(`${base}/api/categories/show`, { credentials: 'include' });
    if (response.status === 401) {
      toast.error('Session expired. Please log in again.');
      window.location.href = '/login';
      return;
    }
    const data = await response.json();
    categories.value = Array.isArray(data) ? data : [];
  } catch (error) {
    console.error("Error fetching categories:", error);
    toast.error('Failed to load categories');
  }
};

const fetchTypes = async () => {
  try {
    const base = window.location?.origin || '';
    const response = await fetch(`${base}/api/medicine-types/show`, { credentials: 'include' });
    if (response.status === 401) {
      toast.error('Session expired. Please log in again.');
      window.location.href = '/login';
      return;
    }
    const data = await response.json();
    medicineTypes.value = Array.isArray(data) ? data : [];
  } catch (error) {
    console.error("Error fetching medicine types:", error);
    toast.error('Failed to load medicine types');
  }
};

// Fetch system settings
const fetchSettings = async () => {
  try {
    const response = await axios.get('system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
      stock_amount_status.value = settings.value.stock_amount_status;
    }
  } catch (error) {
    console.error(error);
    toast.error('Failed to load system settings');
  }
};

// Fetch product list (use path relative to axios baseURL so same-origin + credentials work)
const fetchProducts = async () => {
  loading.value = true;
  try {
    const response = await axios.get('products', {
      params: {
        page: currentPage.value,
        search: searchQuery.value,
        category_id: selectedCategory.value,
        medicine_type_id: selectedMedicineType.value,
        expired: expiredOnly.value ? 1 : 0,
        active: activeOnly.value ? 1 : 0,
      },
    });
    products.value = response.data.data ?? [];
    totalPages.value = response.data.last_page ?? 1;
  } catch (error) {
    if (error.response?.status === 401) {
      toast.error('Session expired. Please log in again.');
      window.location.href = '/login';
      return;
    }
    console.error('Error fetching products:', error);
    toast.error(error.response?.data?.message || 'Failed to load products');
  } finally {
    loading.value = false;
  }
};

// Pagination
const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchProducts();
  }
};

// Add product
const addProduct = async () => {
  barcodeError.value = '';

  const formData = new FormData();
  formData.append('name', productName.value);
  formData.append('category_id', selectedModalCategory.value);
  formData.append('medicine_type_id', selectedModalMedicineType.value);
  formData.append('product_image', productImage.value);
  formData.append('quantity', productQuantity.value);
  formData.append('purchase_price', productPurchasePrice.value);
  formData.append('sales_price', productSalePrice.value);
  formData.append('manufacturing_date', productManufactureDate.value);
  formData.append('expiration_date', productExpiryDate.value);
  formData.append('barcode', productBarcode.value);

  try {
    await axios.post('products', formData, {
      headers: { 'Accept': 'application/json' },
    });

    toast.success('Product added successfully!');
    showModal.value = false;
    resetAddForm();
    fetchProducts();
  } catch (error) {
    if (error.response?.status === 401) {
      toast.error('Session expired. Please log in again.');
      window.location.href = '/login';
      return;
    }
    if (error.response?.data?.errors?.barcode) {
      barcodeError.value = error.response.data.errors.barcode[0];
    } else if (error.response?.data?.errors) {
      const firstError = Object.values(error.response.data.errors).flat()[0];
      toast.error(firstError || 'Failed to add product');
    } else {
      console.error('Error adding product:', error);
      toast.error(error.response?.data?.message || 'Failed to add product');
    }
  }
};

// Delete product
const confirmDelete = async () => {
  if (!productToDelete.value) return;
  try {
    const base = window.location?.origin || '';
    const response = await fetch(`${base}/api/products/${productToDelete.value}`, {
      method: 'DELETE',
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });
    if (response.ok) {
      toast.success('Deleted successfully!');
      fetchProducts();
    } else {
      toast.error('Failed to delete product');
    }
  } catch (error) {
    console.error('Error deleting product:', error);
    toast.error('Error deleting product');
  } finally {
    closeDeleteModal();
  }
};

// Edit product
const editProduct = (productId) => {
  const product = products.value.find(p => p.id === productId);
  if (product) {
    productToUpdate.value = { ...product };
    showUpdateModal.value = true;
  } else {
    toast.warning('Product not found');
  }
};

const updateProduct = async () => {
  const form = new FormData();
  form.append('name', productToUpdate.value.name);
  form.append('category_id', productToUpdate.value.category_id);
  form.append('medicine_type_id', productToUpdate.value.medicine_type_id);
  if (productToUpdate.value.product_image instanceof File) {
    form.append('product_image', productToUpdate.value.product_image);
  } else {
    form.append('product_image', '');
  }
  form.append('quantity', productToUpdate.value.quantity);
  form.append('purchase_price', productToUpdate.value.purchase_price);
  form.append('sales_price', productToUpdate.value.sales_price);
  form.append('manufacturing_date', productToUpdate.value.manufacturing_date);
  form.append('expiration_date', productToUpdate.value.expiration_date);
  form.append('barcode', productToUpdate.value.barcode);

  if (productToUpdate.value.id) {
    form.append('_method', 'PUT');
  }

  try {
    await axios.post(`products/${productToUpdate.value.id}`, form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    toast.success('Product updated successfully!');
    showUpdateModal.value = false;
    fetchProducts();
  } catch (error) {
    console.error('Error saving product:', error);
    toast.error('Failed to update product');
  }
};

// Handle image changes
const handleImageChange = (e) => {
  const file = e.target.files[0];
  productImage.value = file || null;
};
const handleImageUpdateChange = (e) => {
  const file = e.target.files[0];
  if (file) productToUpdate.value.product_image = file;
};

// Utility functions
const getStockStatusClass = (status) => {
  switch (status) {
    case "High Stock": return "bg-green-500";
    case "Low Stock": return "bg-yellow-500";
    case "Out of Stock": return "bg-red-500";
    default: return "";
  }
};

const getDaysToExpiry = (expirationDate, localeVal) => {
  if (!expirationDate) return null;
  const today = new Date();
  const expiration = new Date(expirationDate);
  const diffInDays = Math.floor((expiration - today) / (1000 * 60 * 60 * 24));

  if (diffInDays < 0)
    return localeVal === 'fa' ? `${Math.abs(diffInDays)} روز قبل` : `${Math.abs(diffInDays)} days ago`;
  if (diffInDays === 0)
    return localeVal === 'fa' ? `امروز منقضی میشود` : `today become Expired`;

  return localeVal === 'fa' ? `${diffInDays} روز مانده` : `${diffInDays} days`;
};

const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
};

// Dropdown handlers
const toggleActions = (productId) => {
  activeProductId.value = activeProductId.value === productId ? null : productId;
};
const closeDropdown = () => activeProductId.value = null;
const setDropdownMenu = (el) => {
  if (el) dropdownMenus.value[el.dataset.id] = el;
};

// Barcode
const printBarcode = (productId) => {
  sessionStorage.setItem("productId", productId);
  window.location.href = '/userdashboard/product-barcode';
};
const GetAllBarcodes = () => {
  window.location.href = '/userdashboard/all-barcodes';
};

// Printing
const toPDF = () => {
  isPrinting.value = true;
  setTimeout(() => {
    window.print();
    isPrinting.value = false;
  }, 100);
};

// Watchers
watch([searchQuery, selectedCategory, selectedMedicineType, expiredOnly, activeOnly], () => {
  currentPage.value = 1;
  fetchProducts();
});

// Initial mount
onMounted(async () => {
  await fetchCategories();
  await fetchTypes();
  await fetchProducts();
  await fetchSettings();
});
</script>


<template>
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" @click="closeDropdown()">
    <div lass="flex-1 shadow-2xl">
      <div class="p-3 text-center rounded-md mb-2 hide-on-print">
  <div class="flex flex-col lg:flex-row justify-around items-center space-y-4 lg:space-y-0">
    <!-- Heading Section -->
    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center">
      <h1 class="text-2xl font-semibold text-gray-800">{{ t('add_product') }}</h1>
      <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard') }} > {{ t('add_product') }}</h4>
    </div>

    <!-- Search Input (stacked on small screens) -->
      <div class="w-96 lg:w-64 relative">
        <!-- Search Input with Icon -->
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="t('search_placeholder')"
          class="border border-blue-500 rounded-lg px-10 py-2 w-full"
        />

        <!-- Icon positioned inside the input -->
        <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
        <ArrowDownIcon  class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
      </div>

    <!-- Add New Category Button -->
    <div class="w-full lg:w-auto">
            <button @click="GetAllBarcodes" class="w-full lg:w-auto px-3 m-1 py-2 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gray-700">
              {{ t('barcodes') }}
            </button>
            <button @click="toPDF" class="w-full lg:w-auto px-3 m-1 py-2 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gray-700">
              {{ t('pdf') }}
            </button>
            <!-- <button @click="excelModal" class="w-full lg:w-auto px-3 m-1 py-2 text-sm font-semibold text-white bg-gray-500 rounded-lg shadow-lg hover:bg-gray-700">
              {{ t('upload_excel') }}
            </button> -->
            <button @click="toggleModal" class="w-full lg:w-auto px-3 m-1 py-2 text-sm font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-700">
              {{ t('add_new_product') }}
            </button>
          </div>
  </div>
</div>


      <!-- Search Bar -->
      

      <!-- Categories Table -->
  <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
  <!-- Show loading message when data is being fetched -->

  <div class="flex flex-wrap gap-4 mb-4">
  <!-- Category Filter -->
  <select v-model="selectedCategory" class="border p-2 rounded">
    <option value="all">{{ t('all_categories') }}</option>
    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
  </select>

  <!-- Medicine Type Filter -->
  <select v-model="selectedMedicineType" class="border p-2 rounded">
    <option value="all">{{ t('all_medicine_types') }}</option>
    <option v-for="type in medicineTypes" :key="type.id" :value="type.id">{{ type.name }}</option>
  </select>

  <!-- Expired Filter -->
  <label class="flex items-center space-x-2">
    <input type="checkbox" v-model="expiredOnly" />
    <span>{{ t('show_expired_only') }}</span>
  </label>

  <!-- Active Filter -->
  <label class="flex items-center space-x-2">
    <input type="checkbox" v-model="activeOnly" />
    <span>{{ t('show_active_only') }}</span>
  </label>
</div>
  <div v-if="loading" class="text-center py-4 text-gray-600">
    <span>{{t('loading')}}</span>
  </div>
  <!-- Table - only display when data is available -->
  <table v-else class="min-w-full bg-white border-collapse mt-4">
    <thead>
      <tr class="bg-gray-700 text-white">
        <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('product_id') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('product_image') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('product_name') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('stock_amount') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('stock_status') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('purchase_price') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('sale_price') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('quantity') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('expiry') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('days') }}</th>
              <th class="py-3 px-2 border-b border-gray-300 font-semibold">{{ t('action') }}</th>
      </tr>
    </thead>
    <tbody>
      <tr v-if="products.length > 0" v-for="product in products" :key="product.id" class="hover:bg-purple-50 transition duration-150 ease-in-out text-center">
        <td class="px-2 border-b border-gray-200 text-gray-700 text-sm">{{ product.hashed_id }}</td>
        <td class="px-2 border-b border-gray-200 text-gray-700">
          <img :src="'/storage/' + product.product_image ? '/storage/' + product.product_image : 'No Image'" alt="Product Image" class="w-12 h-12 object-cover rounded-md">
        </td>
        <td class="text-left border-b border-gray-200 text-gray-700">{{ product.name }} <span class="font-bold text-sm">({{ product.medicine_type ? product.medicine_type.abbreviation : 'Unknown' }})</span></td>
        <td class="px-2 border-b border-gray-200 text-gray-700">{{ product.stock_amount }}</td>
        <td class="">
          <span :class="getStockStatusClass(product.stock_status)" class="text-white text-sm rounded-full py-2 px-1 whitespace-nowrap">
          {{ product.stock_status }}
        </span></td>
        <td class="px-2 border-b border-gray-200 text-gray-700">{{ settings ?  formatCurrency(product.purchase_price, settings.currency) : product.purchase_price }}</td>
        <td class="px-2 border-b border-gray-200 text-gray-700">{{ settings ? formatCurrency(product.sales_price, settings.currency)  : product.sales_price}}</td>
        <td class="px-2 border-b border-gray-200 text-gray-700">{{ product.quantity }}</td>
        <td class="px-2 border-b border-gray-200 text-gray-700">
          <span v-if="!product.expiration_date" class="text-black bg-yellow-300 rounded-full p-1 whitespace-nowrap">{{ t('no_date') }}</span>
          <span v-else-if="getDaysToExpiry(product.expiration_date).includes('ago')" class="text-white bg-red-600 rounded-full p-1 whitespace-nowrap">{{ t('expired') }}</span>
          <span v-else class="text-white bg-green-500 rounded-full p-1 whitespace-nowrap"> {{ t('active') }}</span>
        </td>
        <td class="px-4 border-b border-gray-200 text-gray-700">
          <span v-if="!product.expiration_date" class="text-white bg-gray-500 rounded-full p-1 text-semibold whitespace-nowrap">{{ t('no_day') }}</span>
          <span 
          v-else 
          class="text-black-700 p-1 text-left font-semibold whitespace-nowrap"
          :class="getDaysToExpiry(product.expiration_date, $i18n.locale) ? 'bg-red-200 rounded-full p-1' : 'bg-white-500 rounded-full p-1'">
          {{ getDaysToExpiry(product.expiration_date, $i18n.locale) }}</span>
        </td>
          <td class="px-2 border-b border-gray-200 text-center relative hide-on-print">
          <button
            @click.stop="toggleActions(product.id)"
            class="p-2 bg-gray-200 text-gray-600 rounded-full hover:bg-gray-300 transition duration-200"
          >
            <EllipsisVerticalIcon class="w-6 h-6 text-gray-700" />
          </button>

          <!-- Dropdown for Edit and Delete -->
          <div
            v-if="activeProductId === product.id"
            ref="setDropdownMenu"
            class="absolute bottom-0 w-40 bg-gray-300 border border-gray-300 rounded-lg shadow-lg transition-transform duration-200 ease-out transform scale-95"
            :class="{'scale-100 opacity-100': activeProductId === product.id, 'scale-95 opacity-0': activeProductId !== product.id}, locale === 'fa' ? 'left-10 origin-top-right' : 'right-10 origin-top-left'"
          >
            <ul class="divide-y divide-gray-200">
              <li>
                <button
                  @click="editProduct(product.id); closeDropdown()"
                  class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
                >
                  {{t('edit')}}
                </button>
              </li>
              <li>
                <button
                  @click="openDeleteModal(product.id); closeDropdown()"
                  class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
                >
                  {{t('delete')}}
                </button>
              </li>
              <li>
                <button
                  @click="printBarcode(product.id);"
                  class="block w-full px-4 py-2 text-left text-gray-700 hover:bg-gray-100 transition duration-150"
                >
                  {{t('barcode')}}
                </button>
              </li>
            </ul>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
  <div v-if="products.length === 0" class="py-5 text-center">
    <h1 class="text-xl font-bold">{{ t('no_product') }}</h1>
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

    <!-- ============================================================== -->

      <!-- Add Product Modal -->
      <transition name="fade">
  <div
    :dir="locale === 'en' ? 'ltr' : 'rtl'"
    v-if="showModal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
  >
    <div class="bg-gray-200 w-full max-w-3xl p-6 rounded-lg shadow-lg overflow-y-auto relative">
      <button
        @click="closeModal"
        class="absolute top-4 right-4 text-gray-500 hover:text-gray-700"
        aria-label="Close"
      >
        ✖
      </button>
      <h2 class="text-2xl font-bold mb-6 text-center">{{ t('add_product') }}</h2>
      <form @submit.prevent="addProduct" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Product Image -->
        <div class="form-group">
          <label for="product_image" class="font-medium text-gray-700">{{ t('product_image') }}</label>
          <input
            type="file"
            id="product_image"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            @change="handleImageChange"
          />
          <p>{{ t('max_size') }}: 1MB</p>
        </div>

       

        <!-- Product Name -->
        <div class="form-group">
          <label for="product_name" class="font-medium text-gray-700">{{ t('product_name') }}</label>
          <input
            type="text"
            id="product_name"
            v-model="productName"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <div class="form-group">
          <label for="product_type" class="font-medium text-gray-700">{{ t('medicine_type') }}</label>
          <select
            id="product_type"
            v-model="selectedModalMedicineType"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
          >
            <option value="">{{ t('select_medicine_type') }}</option>
            <option v-for="type in medicineTypes" :key="type.id" :value="type.id">
              {{ type.name || 'Unnamed type' }}
            </option>
          </select>
        </div>

        <!-- Product Category -->
        <div class="form-group">
          <label for="product_category" class="font-medium text-gray-700">{{ t('product_category') }}</label>
          <select
            id="product_category"
            v-model="selectedModalCategory"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
          >
            <option value="">{{ t('select_category') }}</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name || 'Unnamed Category' }}
            </option>
          </select>
        </div>



        <!-- Purchase Price -->
        <div class="form-group">
          <label for="purchase_price" class="font-medium text-gray-700">{{ t('purchase_price') }}</label>
          <input
            type="number"
            id="purchase_price"
            v-model="productPurchasePrice"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Selling Price -->
        <div class="form-group">
          <label for="selling_price" class="font-medium text-gray-700">{{ t('sale_price') }}</label>
          <input
            type="number"
            id="selling_price"
            v-model="productSalePrice"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Manufacturing Date -->
        <div class="form-group">
          <label for="manufacture_date" class="font-medium text-gray-700">{{ t('manufacturing_date') }}</label>
          <input
            type="date"
            id="manufacture_date"
            v-model="productManufactureDate"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <!-- Expiry Date -->
        <div class="form-group">
          <label for="expiry_date" class="font-medium text-gray-700">{{ t('expiry_date') }}</label>
          <input
            type="date"
            id="expiry_date"
            v-model="productExpiryDate"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
          />
        </div>


         <!-- Product Quantity -->
         <div class="form-group">
          <label for="product_quantity" class="font-medium text-gray-700">{{ t('quantity') }}</label>
          <input
            type="number"
            id="product_quantity"
            v-model="productQuantity"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
            required
          />
        </div>

        <div class="form-group">
          <label for="barcode" class="font-medium text-gray-700">{{ t('barcode_number') }}</label>
          <input
            type="text"
            id="barcode"
            v-model="productBarcode"
            class="form-control w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"
          />
          <p v-if="barcodeError" class="text-red-500 text-sm mt-1">{{ barcodeError }}</p>
        </div>

        <!-- Submit and Cancel Buttons -->
        <div class="form-group col-span-1 md:col-span-2 flex justify-end items-center gap-4">
          <button
            type="button"
            @click="closeModal"
            class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-md shadow-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400"
          >
            {{ t('cancel') }}
          </button>
          <button
            type="submit"
            class="px-6 py-2 bg-blue-500 text-white font-semibold rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400"
          >
            {{ t('add') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</transition>


        <!-- Add Category Modal -->
        <transition name="fade">
  <div
  :dir="locale === 'en' ? 'ltr' : 'rtl'"
    v-if="showUpdateModal"
    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
  >
    <div class="bg-gray-300 rounded-lg p-6 shadow-lg">
      <h2 class="text-xl font-semibold mb-4">{{ t('update_product') }}</h2>
      <div class="grid grid-cols-2 gap-4">
        <label class="block mb-2 text-gray-700">
          {{ t('product_image') }}
          <input
            type="file"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            @change="handleImageUpdateChange"
          />
        </label>




        <label class="block mb-2 text-gray-700">
          {{ t('product_name') }}
          <input
            type="text"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.name"
            required
          />
        </label>

        <label class="block mb-4 text-gray-700">
          {{ t('medicine_type') }}
          <select v-model="productToUpdate.medicine_type_id" class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none">
            <option value="">{{ t('select_medicine_type') }}</option>
            <option v-for="type in medicineTypes" :key="type.id" :value="type.id">
              {{ type.name || 'Unnamed type' }}
            </option>
          </select>
        </label>

        <label class="block mb-4 text-gray-700">
          {{ t('product_category') }}
          <select v-model="productToUpdate.category_id" class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none">
            <option value="">{{ t('select_category') }}</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name || 'Unnamed Category' }}
            </option>
          </select>
        </label>

        <label class="block mb-2 text-gray-700">
          {{ t('purchase_price') }}
          <input
            type="number"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.purchase_price"
            required
          />
        </label>

        <label class="block mb-4 text-gray-700">
          {{ t('sale_price') }}
          <input
            type="number"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.sales_price"
            required
          />
        </label>

        <label class="block mb-2 text-gray-700">
          {{ t('manufacturing_date') }}
          <input
            type="date"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.manufacturing_date"
            required
          />
        </label>

        <label class="block mb-4 text-gray-700">
          {{ t('expiry_date') }}
          <input
            type="date"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.expiration_date"
            required
          />
        </label>


        <label class="block mb-4 text-gray-700">
          {{ t('quantity') }}
          <input
            type="number"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.quantity"
            required
          />
        </label>

        <label class="block mb-4 text-gray-700">
          {{ t('barcode_number') }}
          <input
            type="text"
            class="border border-gray-300 rounded-lg w-full px-4 py-2 mt-1 focus:outline-none"
            v-model="productToUpdate.barcode"
            required
          />
          <p v-if="barcodeError" class="text-red-500 text-sm mt-1">{{ barcodeError }}</p>
        </label>
      </div>

      <div class="flex items-center justify-end">
        <button
          @click="showUpdateModal = false"
          class="px-4 py-2 mx-2 mr-2 text-sm font-semibold text-gray-600 bg-gray-200 rounded-lg hover:bg-gray-300"
        >
        {{ t('cancel') }}
        </button>
        <button
          @click="updateProduct"
          class="px-4 py-2 mx-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700"
        >
        {{ t('update') }}
        </button>
      </div>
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


    <transition name="fade">
      <div
      :dir="locale === 'en' ? 'ltr' : 'rtl'"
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