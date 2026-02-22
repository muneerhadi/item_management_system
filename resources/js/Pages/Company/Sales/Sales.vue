<script setup>
import { ref, onMounted, computed } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
const products = ref([]); // Data for products
const tableData = ref([]); // Data for table entries
const searchQuery = ref('');
const loading = ref(true);



// Fetch products from the API
const fetchProducts = async () => {
  loading.value = true;
  try {
    const response = await fetch('/api/get-stock-data');
    const data = await response.json();

    if (response.ok) {
      products.value = data; // Extract `data` from paginated response
    } else {
      console.error('Failed to fetch products:', data.message);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }finally{
    loading.value = false;
  }
};

const filteredProducts = computed(() => {
  if (!searchQuery.value) return products.value;
  const query = searchQuery.value.toLowerCase();
  return products.value.filter(product =>
    product.product_name.toLowerCase().includes(query)
  );
});


// Add a product to the table with default quantity
const addToTable = (product) => {
  if (!tableData.value.some((item) => item.id === product.id)) {
    tableData.value.push({ ...product, quantity: 1 });
  }
};

// Remove a product from the table
const removeFromTable = (productId) => {
  tableData.value = tableData.value.filter((product) => product.id !== productId);
};

// Computed property to calculate total price based on tableData (product price * quantity)

const udateQuantity = (row) => {
  const product = products.value.find((p) => p.id === row.id);
  if(row.quantity > product.quantity){
    alert(`Only ${product.quantity} items are available in stock`);
  }
  if(row.quantity < 1){
    alert(`Exuse me! negative number is not valid for quantity`);
  }
};
const totalPrice = computed(() => {
  return tableData.value.reduce((total, row) => {
    return total + row.sales_price * row.quantity; // Multiply price by quantity
  }, 0).toFixed(2); // Ensures two decimal places for currency
});

// Function to handle checkout
const CheckOut = async () => 
{ 
  if (tableData.value && tableData.value.length > 0) {
    for (let row of tableData.value){
      const product = products.value.find((p)=>p.id === row.id);

      if (row.quantity > product.quantity){
        alert(`Error: The selected quantity for ${row.product_name} exceeds available stock (${product.quantity}).`);
        return;
      }
      if(row.quantity < 1 ){
        alert(`Error: Zero or negative number is not valid`);
        return;
      }
    }
     try { 
      const response = await axios.post('/api/purchase/checkout', { products: tableData.value }
      );
      if (response.data.success) { 
        localStorage.setItem('checkoutProducts', JSON.stringify(tableData.value));
        Inertia.visit('/checkout-summary', {
          method: 'get',
          data: {products: tableData.value},
        });
        
     }
       else { console.error('Checkout failed:', response.data.message); } }
        catch (error) { console.error('Error during checkout:', error); } }
        else { console.log('No products selected for checkout'); } 
      };

// Fetch products on component mount
onMounted(() => {
  fetchProducts();
});
  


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

//===================


const PartialCustomers = async () => {
  window.location.href = '/userdashboard/partial-customers';
}
</script>

<template>
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex h-screen">
      <!-- Left Pane: Display Products in Cards -->
      <div class="left w-1/2 overflow-y-scroll bg-gray-200 p-4 shadow-2xl">
        
        <div class="flex justify-between">
          <div class="p-2">
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="t('search_drug')"
              class="border rounded-lg px-10 py-2 w-full"
            />
        </div>
        <div class="p-2">
          <button @click="PartialCustomers" class="bg-blue-800 text-white p-2 rounded-lg font-bold">{{ t('customers') }}</button>
        </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-if="loading" class="text-center py-4 text-gray-600">
            <span>{{ t('loading') }}</span>
          </div>
            <div
              v-for="product in filteredProducts"
              :key="product.hashed_id"
              class="p-4 bg-white shadow-lg rounded flex flex-col items-center border border-gray-800"
            >
                <div class="w-16 h-16 rounded-lg mb-2">
                <img
                    :src="'/storage/' + product.product_image"
                    alt="Product Image"
                    class="w-full h-full object-cover rounded-full"
                />
                </div>
                <h3 class="font-semibold text-sm text-center mb-2">{{ product.product_name }}</h3>
                <p class="text-xs text-red-900 mb-3">{{ t('price') }}: {{ formatCurrency(product.sales_price, settings.currency) }}</p>
                <p class="text-white bg-gray-500 rounded-full p-1"> {{ product.quantity }} {{ t('available') }}</p>
                <button
                class="bg-purple-500 text-white text-xs px-3 py-2 mt-2 rounded hover:bg-purple-600"
                @click="addToTable(product)"
                :disabled="product.quantity === 0"
                >
              {{ t('add_to_card') }}
                </button>
            </div>
            </div>
            <div v-if="filteredProducts.length === 0" class="text-center">
              <h2 class="font-bold text-lg mt-5">{{ t('no_stock_yet') }}</h2>
            </div>
      </div>

      <!-- Right Pane: Table for Selected Products -->
      <div class="right rounded shadow-2xl w-1/2 p-4 overflow-x-auto">
        <!-- Table structure always displayed -->
        <table class="min-w-full bg-white shadow-md rounded">
            <thead>
            <tr class="bg-gray-400 text-dark">
                <th class="py-2 px-4">{{ t('product_name') }}</th>
                <th class="py-2 px-4">{{ t('price') }}</th>
                <th class="py-2 px-4">{{ t('quantity') }}</th>
                <th class="py-2 px-4">{{ t('total') }}</th>
                <th class="py-2 px-4">{{ t('action') }}</th>
            </tr>
            </thead>
            <tbody>
        <!-- Show empty message if tableData is empty -->
        <tr v-if="tableData.length === 0">
            <td colspan="5" class="py-4 text-center text-gray-500">{{ t('empty_card') }}</td>
        </tr>
        <!-- Display actual data when available -->
        <tr
            v-for="row in tableData"
            :key="row.id"
            class="hover:bg-purple-50 transition duration-150 ease-in-out"
        >
            <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
            <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
            <td class="py-2 px-4 border-b text-center">
            <input
                type="number"
                v-model="row.quantity"
                class="w-16 border rounded px-2 py-1 text-center"
                @change="udateQuantity(row)"
            />
            </td>
            <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price * row.quantity, settings.currency) }}</td>
            <td class="py-2 px-4 border-b text-center">
            <button
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                @click="removeFromTable(row.id)"
            >
            {{ t('remove') }}
            </button>
            </td>
        </tr>
        
        <!-- Display Total Price -->
        <tr v-if="tableData.length > 0">
            <td colspan="4" class="py-4 text-right font-semibold">{{ t('total_price') }}: {{ formatCurrency(totalPrice, settings.currency) }}</td>
            <td></td> <!-- Empty cell to balance the layout -->
        </tr>
        </tbody>
  </table>
  <!-- Checkout Button -->
  <div v-if="tableData.length > 0" class="mt-4 text-center">
    <button
        class="bg-purple-500 w-full text-white px-6 py-2 rounded hover:bg-purple-600"
        @click="CheckOut"
    >
        {{ t('checkout') }}
    </button>
</div>
</div>
</div>
</template>

