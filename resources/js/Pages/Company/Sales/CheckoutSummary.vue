<script setup>
import { computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/inertia-vue3';
import { Inertia } from '@inertiajs/inertia';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { PhoneIcon } from '@heroicons/vue/20/solid';


const { props } = usePage();
const products = ref([]);
const customerName = ref('');
const phoneNumber = ref('');
const customerType = ref('');
const email = ref('');
const address = ref('');
const saleDate = ref('');
const amountPaid = ref('');

// Validate error
const errors = ref({
  customerName: '',
  phoneNumber: '',
  customerType: '',
  email: '',
  address: '',
  saleDate: '',
  amountPaid: '',
  products: '',
})
//===== Go back ===

const goBack = () => {
  window.history.back();
};

//============= Print bill and storing data in local storage ======

const navigateToBill = async () => {

    errors.value = {
    customerName: '',
    phoneNumber: '',
    customerType: '',
    email: '',
    address: '',
    saleDate: '',
    amountPaid: '',
    products: '',
  };

  let valid = true;

  // validate
  if (!customerName.value.trim()){
    errors.value.customerName = 'Customer name is required';
    valid = false;
  }
  if (!customerType.value.trim()){
    errors.value.customerType = 'Customer type is required';
    valid = false;
  }
  if (!phoneNumber.value.trim()){
    errors.value.phoneNumber = 'Phone number is required';
    valid = false;
  }
  if (!saleDate.value){
    errors.value.saleDate = 'Date of sale is required';
    valid = false;
  }
  if (!amountPaid.value || amountPaid.value <= 0){
    errors.value.amountPaid = 'Amount paid must be greater than 0';
    valid = false;
  }
  if (products.value.length === 0){
    errors.value.products = 'No product available for sale.';
    valid = false;
  }

  if(customerType.value === 'partial'){
    if(!email.value.trim()){
      errors.value.email = 'Email is required for partisal customers';
      valid = false;
    }
    if(!address.value.trim()){
      errors.value.address = 'Address is required for partisal customers';
      valid = false;
    }
  }

  if (!valid) return;


  const customerDetails = {
    customerName: customerName.value,
    phoneNumber: phoneNumber.value,
    customerType: customerType.value,
    email: email.value,
    address: address.value,
    saleDate: saleDate.value,
    amountPaid: amountPaid.value,
    totalAmount: totalPrice.value,
  };
  localStorage.setItem('customerDetails', JSON.stringify(customerDetails));
  Inertia.post('/api/sales', {
    ...customerDetails,
    products: products.value,
});

  await fetch('/api/update-stock', {
    method: 'POST', 
    headers: { 
      'Content-Type': 'application/json', 
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: JSON.stringify({ products: products.value }) 
  });
  
};
//====== displaying data from local storage ======

onMounted(()=>{

  const today = new Date().toISOString().split('T')[0];
  saleDate.value = today;

  const storedProducts = localStorage.getItem('checkoutProducts');
  if(storedProducts){
    products.value = JSON.parse(storedProducts);
    amountPaid.value = totalPrice.value;
  }else{
    console.log('No product available for checkout!');
  }
})

//========== Total Price ========

const totalPrice = computed(() => {
  return products.value.reduce((total, row) => {
    return total + row.sales_price * row.quantity; // Multiply price by quantity
  }, 0).toFixed(2); // Ensures two decimal places for currency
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

//================================

//============================ Customer Lists Partial
const PartialCustomerList = ref([]);
const selectedPartialCustomerId = ref('');
const PartialCustomerId = ref(null);

const fetchPartialCustomerList = async () => {
  try {
    const response = await axios.get(`/api/partial-customers-list`);
    PartialCustomerList.value = response.data;
  } catch (error) {
    console.error('Error fetching partial customers:', error);
  }
};

const handlePartialCustomerSelection = () => {
  if (selectedPartialCustomerId.value) {
    const selected = PartialCustomerList.value.find(
      c => c.id === selectedPartialCustomerId.value
    );
    if (selected) {
      customerName.value = selected.customer_name;
      email.value = selected.email || '';
      phoneNumber.value = selected.phone_number || '';
      address.value = selected.address || '';
      PartialCustomerId.value = selected.id || '';
    }
  } else {
    customerName.value = '';
    email.value = '';
    phoneNumber.value = '';
    address.value = '';
    PartialCustomerId.value = null;
  }
};

onMounted(fetchPartialCustomerList);
</script> 
<template>
  <h1 class="text-3xl font-bold text-center text-purple-600 m-4">{{ t('final_process') }}</h1>
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex flex-col lg:flex-row lg:space-x-4 p-6 bg-gray-50 min-h-screen">
    <!-- Customer Details Section -->
     
    <div class="w-full lg:w-1/2 bg-white shadow-lg rounded-lg p-6">
      <h2 class="text-2xl font-bold text-purple-600 mb-4">{{ t('customer_details') }}</h2>
      <form @submit.prevent="">
        <div class="mb-4">
          <label class="block text-gray-700 font-medium mb-2" for="customerType">{{ t('customer_type') }}</label>
          <select v-model="customerType" :disabled="selectedPartialCustomerId !== ''" id="customerType" class="form-select mt-1 block w-full focus:ring focus:ring-purple-300 rounded-lg">
            <option value="walk-in">{{ t('walk_in_customer') }}</option>
            <option value="partial">{{ t('partial') }}</option>
          </select>
          <p v-if="errors.customerType" class="text-red-500 text-sm mt-1">{{ errors.customerType }}</p>
        </div>

        <div class="mb-4 justify-between" :class="customerType === 'partial' ? 'flex' : ''">
          <!-- Dropdown for selecting partial customer -->
          <div class="mx-1" v-if="customerType === 'partial'">
            <label class="text-gray-700 font-medium" for="selectedPartialCustomer">{{ t('select_customer') }}</label>
            <select v-model="selectedPartialCustomerId" id="selectedPartialCustomer"
                    class="form-select mt-1 w-full focus:ring focus:ring-purple-300 rounded-lg"
                    @change="handlePartialCustomerSelection">
              <option value="">{{ t('no_existing_customer') }}</option>
              <option v-for="customer in PartialCustomerList" :key="customer.id" :value="customer.id">
                {{ customer.customer_name }}
              </option>
            </select>
          </div>

          <!-- Input for customer name, editable if not using existing -->
          <div class="mx-1">
            <label class="text-gray-700 font-medium" for="customerName">{{ t('customer_name') }}</label>
            <input
              type="text"
              id="customerName"
              v-model="customerName"
              :readonly="selectedPartialCustomerId !== ''"
              class="border border-gray-300 rounded-lg mt-1 w-full focus:outline-none focus:ring focus:ring-purple-300"
              :placeholder="t('enter_customer_name')"
            />
            <p v-if="errors.customerName" class="text-red-500 text-sm mt-1">{{ errors.customerName }}</p>
          </div>
        </div>

        <!-- Phone Number -->
        <div class="mb-4" :class="selectedPartialCustomerId !== '' ? 'hidden' : ''">
          <label class="block text-gray-700 font-medium mb-2" for="phoneNumber">{{ t('phone_number') }}</label>
          <input
            type="text"
            id="phoneNumber"
            v-model="phoneNumber"
            :readonly="selectedPartialCustomerId !== ''"
            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:ring-purple-300"
            :placeholder="t('phone_number_placeholder')"
          />
          <p v-if="errors.phoneNumber" class="text-red-500 text-sm mt-1">{{ errors.phoneNumber }}</p>
        </div>

        <!-- Email -->
        <div class="mb-4" v-if="customerType === 'partial'" :class="selectedPartialCustomerId !== '' ? 'hidden' : ''">
          <label class="block text-gray-700 font-medium mb-2" for="email">{{ t('email') }}</label>
          <input
            type="email"
            id="email"
            v-model="email"
            :readonly="selectedPartialCustomerId !== ''"
            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:ring-purple-300"
            :placeholder="t('email_placeholder')"
          />
          <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email }}</p>
        </div>

        <!-- Address -->
        <div class="mb-4" v-if="customerType === 'partial'" :class="selectedPartialCustomerId !== '' ? 'hidden' : ''">
          <label class="block text-gray-700 font-medium mb-2" for="address">{{ t('address') }}</label>
          <input
            type="text"
            id="address"
            v-model="address"
            :readonly="selectedPartialCustomerId !== ''"
            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:ring-purple-300"
            :placeholder="t('address_placeholder')"
          />
          <p v-if="errors.address" class="text-red-500 text-sm mt-1">{{ errors.address }}</p>
        </div>


        <div class="mb-4 hidden">
          <label class="block text-gray-700 font-medium mb-2" for="saleDate">{{ t('date_of_sale') }}</label>
          <input
            type="date"
            id="saleDate"
            v-model="saleDate"
            readonly
            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:ring-purple-300"
          />
          <p v-if="errors.saleDate" class="text-red-500 text-sm mt-1">{{ errors.saleDate }}</p>
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 font-medium mb-2" for="amountPaid">{{ t('amount_paid') }}</label>
          <input
            type="number"
            id="amountPaid"
            v-model="amountPaid"
            :disabled = "customerType == 'walk-in'"
            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:ring-purple-300"
            :placeholder="t('enter_amount_paid')"
          />
          <p v-if="errors.amountPaid" class="text-red-500 text-sm mt-1">{{ errors.amountPaid }} </p>
        </div>
      
        <button 
        @click="navigateToBill" 
        class="w-full bg-purple-500 text-white font-bold py-2 rounded-lg hover:bg-purple-600 transition" > 
      {{ t('pay_now') }}
      </button>
      <p v-if="errors.products" class="text-red-500 text-sm mt-1">{{ errors.products }}</p>
      </form>
    </div>

    <!-- Order Details Section -->
    <div class="w-full lg:w-1/2 bg-white shadow-lg rounded-lg p-6 mt-6 lg:mt-0">
      <h2 class="text-2xl font-bold text-purple-600 mb-4 text-center">{{ t('order_details') }}</h2>
      <table class="w-full border-collapse border border-gray-200">
        <thead>
          <tr class="bg-gray-100">
            <th class="border border-gray-200 p-2 text-gray-700">{{ t('product_name') }}</th>
            <th class="border border-gray-200 p-2 text-gray-700">{{ t('price') }}</th>
            <th class="border border-gray-200 p-2 text-gray-700">{{ t('quantity') }}</th>
            <th class="border border-gray-200 p-2 text-gray-700">{{ t('total_price') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="products.length === 0">
            <td colspan="4" class="text-center p-4 text-gray-500">{{ t('no_product_display') }}</td>
          </tr>
          <tr v-else v-for="product in products" :key="product.id">
            <td class="border border-gray-200 p-2">{{ product.product_name }}</td>
            <td class="border border-gray-200 p-2">{{ formatCurrency( product.sales_price , settings.currency) }}</td>
            <td class="border border-gray-200 p-2">{{ product.quantity }}</td>
            <td class="border border-gray-200 p-2">{{ formatCurrency((product.sales_price * product.quantity).toFixed(2), settings.currency) }}</td>
          </tr>
          <tr v-if="products.length > 0">
            <td colspan="4" class="py-4 text-center font-semibold">{{ t('total_price') }}: {{ formatCurrency( totalPrice , settings.currency) }}</td>
            <td></td> <!-- Empty cell to balance the layout -->
        </tr>
        </tbody>
      </table>
      <div class="text-center mt-6">
        <button
          @click="goBack"
          class="bg-gray-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-600 transition"
        >
      {{ t('goBack') }}
        </button>
      </div>
    </div>
  </div>
</template>

