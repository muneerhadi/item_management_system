<script setup>
import { ref, onMounted, computed } from "vue";
import { useI18n } from 'vue-i18n';
import axios from 'axios';
import {ArrowLeftIcon } from '@heroicons/vue/20/solid';



//============================ Language and Currency
const goBack = () => window.history.back();

const settings = ref({ currency: '', language: '' });
const { t, locale } = useI18n();

// Fetch system settings
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
    }
  } catch (error) {
    console.error('Failed to load system settings.', error);
  }
});
// Format currency
const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
}

//============================ Customer Handling
const searchQuery = ref('');
const PartialCustomer = ref([]);
const selectedCustomer = ref(null);
const payAmount = ref('');
const warningMessage = ref('');
const successMessage = ref('');

const fetchCustomer = async () => {
  try {
    const response = await axios.get(`/api/partial-customers`);
    PartialCustomer.value = response.data;
  } catch (error) {
    console.error('Error fetching partial customers:', error);
  }
};

onMounted(fetchCustomer);


const filteredCustomers = computed(()=>{
    return PartialCustomer.value.filter(customer =>
        customer.customer_name.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
});


//================= pagination

const currentPage = ref(1);
const itemsPerPage = 10;

const paginatedCustomers = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  return filteredCustomers.value.slice(start, end);
});

const totalPages = computed(() => {
  return Math.ceil(filteredCustomers.value.length / itemsPerPage);
});

const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
};

// Show form on Pay Now
const showPaymentForm = (customer) => {
  const remaining = customer.total_amount - customer.amount_paid;
  if (remaining <= 0) {
    warningMessage.value = 'This customer has no remaining amount.';
    selectedCustomer.value = null;
    return;
  }
  warningMessage.value = '';
  selectedCustomer.value = { ...customer };
  payAmount.value = '';
};

// Submit payment
const submitPayment = async () => {
  const remaining = selectedCustomer.value.total_amount - selectedCustomer.value.amount_paid;
  const pay = parseFloat(payAmount.value);

  if (isNaN(pay) || pay <= 0) {
    warningMessage.value = 'Please enter a valid positive amount.';
    return;
  }

  if (pay > remaining) {
    warningMessage.value = 'You cannot pay more than the remaining amount.';
    return;
  }

  try {
    await axios.put(`/api/pay-customer/${selectedCustomer.value.id}`, {
      amount_paid: pay
    });

    successMessage.value = 'Payment successful!';
    warningMessage.value = '';
    selectedCustomer.value = null;
    await fetchCustomer(); // Refresh list
  } catch (error) {
    console.error('Payment failed:', error);
    warningMessage.value = 'Payment submission failed.';
  }
};

//============================ Customer Lists Partial
const PartialCustomerList = ref([]);
const selectedCustomers = ref(null);
const customerPayments = ref([]);
const isModalVisible = ref(false);
const isPaymentVisible = ref(false);
const isPaidVisible = ref(false);
const isWalinProductVisible = ref(false);

const openProductModal = (customer) => {
    selectedCustomers.value = { ...customer, products: [] };
    isModalVisible.value = true;

    axios
      .get(`/api/partial-customers/${customer.id}/products`)
      .then((response) => {
        selectedCustomers.value.products = response.data;
      })

      console.log('selected:', selectedCustomers.value)

      .catch((error) => {
        console.error("Failed to load products:", error);
      });
};

const showProductModal = (customer) => {
  selectedCustomers.value = customer; // Set the selected customer
  isPaymentVisible.value = true; // Show the modal
};

const openWalkinProductModal = (customer) => {
  selectedCustomers.value = customer; // Set the selected customer
  isWalinProductVisible.value = true; // Show the modal
};

const openPaidModal = async (customer) => {
  selectedCustomers.value = customer;
  isPaidVisible.value = true;

  try {
    const response = await axios.get(`/api/customers/${customer.customer_name}/payments`);
    customerPayments.value = response.data;
  } catch (error) {
    console.error('Error fetching payments:', error);
  }
}

const paymentSummary = computed(() => {
  const uniqueSales = new Map();
  let paidAmount = 0;

  customerPayments.value.forEach(payment => {
    paidAmount += parseFloat(payment.paid_amount);

    if (!uniqueSales.has(payment.sale_id)) {
      uniqueSales.set(payment.sale_id, parseFloat(payment.total_amount));
    }
  });

  const totalAmount = Array.from(uniqueSales.values()).reduce((sum, amt) => sum + amt, 0);
  const remainingAmount = totalAmount - paidAmount;

  return {
    totalAmount,
    paidAmount,
    remainingAmount
  };
});

const closeModal = () => {
  isModalVisible.value = false; // Hide the modal
  isPaymentVisible.value = false;
  isPaidVisible.value = false;
  isWalinProductVisible.value = false;
  selectedCustomers.value = null;
};


const fetchPartialCustomerList = async () => {
  try {
    const response = await axios.get(`/api/partial-customers-list`);
    PartialCustomerList.value = response.data;
  } catch (error) {
    console.error('Error fetching partial customers:', error);
  }
};

onMounted(fetchPartialCustomerList);

//============================ Customer Lists Walk-in
const WalkInCustomerList = ref([]);

const fetchWalkInCustomerList = async () => {
  try {
    const response = await axios.get(`/api/walk-in-customers-list`);
    WalkInCustomerList.value = response.data;
  } catch (error) {
    console.error('Error fetching WalkIn customers:', error);
  }
};

onMounted(fetchWalkInCustomerList);


//=============Pagination for partial customers and walkin customers
// For Partial Customers
const partialCurrentPage = ref(1);
const paginatedPartialCustomers = computed(() => {
  const start = (partialCurrentPage.value - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  return PartialCustomerList.value.slice(start, end);
});
const partialTotalPages = computed(() => Math.ceil(PartialCustomerList.value.length / itemsPerPage));

// For Walk-in Customers
const walkinCurrentPage = ref(1);
const paginatedWalkInCustomers = computed(() => {
  const start = (walkinCurrentPage.value - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  return WalkInCustomerList.value.slice(start, end);
});
const walkinTotalPages = computed(() => Math.ceil(WalkInCustomerList.value.length / itemsPerPage));

</script>

<template>
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="container mx-auto p-4 lg:p-6">
  <div>
    <button @click="goBack" class="bg-gray-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-600 transition">
      <ArrowLeftIcon class="w-12 h-5 text-white" />
    </button>
  </div>

  <h1 class="text-2xl font-bold text-center text-blue-900">{{ t('customers') }}</h1>

  <div class="flex flex-col lg:flex-row gap-5 mt-6">
    <!-- Customer Table -->
    <div class="lg:w-2/3 w-full overflow-x-auto">
      <div class="mb-4">
        <input
          v-model="searchQuery"
          :placeholder="t('search_customer')"
          type="text"
          class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <table class="min-w-full bg-white border rounded-lg shadow">
        <thead>
          <tr class="bg-gray-800 text-white">
            <th class="py-2 px-4">{{ t('tables.index') }}</th>
            <th class="py-2 px-4">{{ t('tables.customer_name') }}</th>
            <th class="py-2 px-4">{{ t('tables.total_amount') }}</th>
            <th class="py-2 px-4">{{ t('tables.amount_paid') }}</th>
            <th class="py-2 px-4">{{ t('tables.remain') }}</th>
            <th class="py-2 px-4">{{ t('tables.action') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(customer, index) in paginatedCustomers" :key="customer.id" class="hover:bg-gray-100 border-t">
            <td class="py-2 px-4 text-center">{{ index + 1 }}</td>
            <td class="py-2 px-4 text-center">{{ customer.customer_name }}</td>
            <td class="py-2 px-4 text-center">{{ formatCurrency(customer.total_amount, settings.currency) }}</td>
            <td class="py-2 px-4 text-center">{{ formatCurrency(customer.amount_paid, settings.currency) }}</td>
            <td class="py-2 px-4 text-center">
              {{ formatCurrency(customer.total_amount - customer.amount_paid, settings.currency) }}
            </td>
            <td class="py-2 px-4 text-center flex">
              <button @click="showProductModal(customer)"
                class="bg-green-700 text-white px-2 mx-1 py-1 rounded hover:bg-green-800 transition">
                {{ t('tables.details') }}
              </button>
              <button @click="showPaymentForm(customer)"
                class="bg-green-700 text-white px-2 mx-1 py-1 rounded hover:bg-green-800 transition">
                {{ t('tables.pay') }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="mt-4 flex justify-center items-center gap-2">
        <button
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400 disabled:opacity-50"
        >
          {{ t('pagination.prev') }}
        </button>

        <button
          v-for="page in totalPages"
          :key="page"
          @click="goToPage(page)"
          :class="[
            'px-3 py-1 rounded',
            currentPage === page ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'
          ]"
        >
          {{ page }}
        </button>

        <button
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400 disabled:opacity-50"
        >
          {{ t('pagination.next') }}
        </button>
      </div>
    </div>

    <!-- Payment Form -->
    <div class="lg:w-1/3 w-full bg-white border rounded shadow-lg px-4">
      <h2 class="text-lg font-bold mb-2">{{ t('payment_form.title') }}</h2>

      <div v-if="warningMessage" class="bg-yellow-100 text-yellow-700 p-2 rounded mb-3">
        {{ warningMessage }}
      </div>
      <div v-if="successMessage" class="bg-green-100 text-green-700 p-2 rounded mb-3">
        {{ successMessage }}
      </div>

      <div v-if="selectedCustomer">
        <label class="block mb-2">
          <span class="font-semibold">{{ t('payment_form.customer_name') }}:</span>
          <input
            type="text"
            disabled
            v-model="selectedCustomer.customer_name"
            class="mt-1 block w-full border rounded px-3 py-1 bg-gray-100"
          />
        </label>

        <label class="block mb-2">
          <span class="font-semibold">{{ t('payment_form.total_amount') }}:</span>
          <input
            type="text"
            disabled
            v-model="selectedCustomer.total_amount"
            class="mt-1 block w-full border rounded px-3 py-1 bg-gray-100"
          />
        </label>

        <label class="block mb-2">
          <span class="font-semibold">{{ t('payment_form.amount_to_pay') }}:</span>
          <input
            type="number"
            v-model="payAmount"
            min="0"
            class="mt-1 block w-full border rounded px-3 py-1"
          />
        </label>

        <button
          @click="submitPayment"
          class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition mt-2"
        >
          {{ t('payment_form.submit') }}
        </button>
      </div>
    </div>
  </div>
</div>

<hr class="my-6 border-t-4 border-green-600 rounded">

  <div class="m-5 mb-40" :dir="locale === 'en' ? 'ltr' : 'rtl'">
    <div class="flex justify-around flex-col lg:flex-row">
      <!-- Partial Customers -->
      <div class="flex-col lg:w-1/2 w-full m-2">
        <h1 class="font-bold text-green-700 text-center my-3">{{ t('partial_customers') }}</h1>
        <table class="min-w-full bg-white border rounded-lg shadow">
          <thead>
            <tr class="bg-gray-800 text-white rounded-lg">
              <th class="p-2">#</th>
              <th class="p-2">{{ t('customer_name') }}</th>
              <th class="p-2">{{ t('total_amount') }}</th>
              <th class="p-2">{{ t('amount_paid') }}</th>
              <th class="p-2">{{ t('remain') }}</th>
              <th class="p-2">{{ t('details') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(customer, index) in paginatedPartialCustomers" :key="index" class="hover:bg-gray-100 border-t">
              <td class="p-2 text-center">{{ index + 1 }}</td>
              <td class="p-2 text-center">{{ customer.customer_name }}</td>
              <td class="p-2 text-center">{{ formatCurrency(customer.total_amount, settings.currency) }}</td>
              <td class="p-2 text-center">{{ formatCurrency(customer.amount_paid, settings.currency) }}</td>
              <td class="p-2 text-center">
                {{ formatCurrency(customer.total_amount - customer.amount_paid, settings.currency) }}
              </td>
              <td class="flex">
                <button
                  class="bg-green-600 hover:bg-green-700 text-white text-sm py-1 px-2 mx-1 rounded-full shadow transition duration-200"
                  @click="openPaidModal(customer)"
                >
                  {{ t('paids') }}
                </button>
                <button
                  class="bg-purple-600 hover:bg-purple-700 text-white text-sm py-1 px-2 mx-1 rounded-full shadow transition duration-200"
                  @click="openProductModal(customer)"
                >
                  {{ t('products') }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="flex justify-center mt-3">
          <button
            class="px-3 py-1 mx-1 bg-gray-300 hover:bg-gray-400 rounded"
            :disabled="partialCurrentPage === 1"
            @click="partialCurrentPage--"
          >
            {{ t('prev') }}
          </button>
          <span class="px-2">{{ t('page') }} {{ partialCurrentPage }} {{ t('of') }} {{ partialTotalPages }}</span>
          <button
            class="px-3 py-1 mx-1 bg-gray-300 hover:bg-gray-400 rounded"
            :disabled="partialCurrentPage === partialTotalPages"
            @click="partialCurrentPage++"
          >
            {{ t('next') }}
          </button>
        </div>
      </div>

      <!-- Walk-in Customers -->
      <div class="flex-col lg:w-1/2 w-full m-2">
        <h1 class="font-bold text-green-700 text-center my-3">{{ t('walkin_customers') }}</h1>
        <table class="min-w-full bg-white border rounded shadow">
          <thead>
            <tr class="bg-gray-800 text-white">
              <th class="p-2 text-sm">#</th>
              <th class="p-2 text-sm">{{ t('customer_name') }}</th>
              <th class="p-2 text-sm">{{ t('total_amount') }}</th>
              <th class="p-2 text-sm">{{ t('amount_paid') }}</th>
              <th class="p-2 text-sm">{{ t('sale_date') }}</th>
              <th class="p-2 text-sm">{{ t('products') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(customer, index) in paginatedWalkInCustomers" :key="customer.id" class="hover:bg-gray-100 border-t">
              <td class="p-2 text-sm text-center">{{ index + 1 }}</td>
              <td class="p-2 text-sm text-center">{{ customer.customer_name }}</td>
              <td class="p-2 text-sm text-center">{{ formatCurrency(customer.total_amount, settings.currency) }}</td>
              <td class="p-2 text-sm text-center">{{ formatCurrency(customer.amount_paid, settings.currency) }}</td>
              <td class="p-2 text-sm text-center">{{ customer.sale_date }}</td>
              <td>
                <button
                  class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-1 text-sm px-2 rounded-full shadow hover:shadow-xl transition duration-200"
                  @click="openWalkinProductModal(customer)"
                >
                  {{ t('products') }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="flex justify-center mt-3">
          <button
            class="px-3 py-1 mx-1 bg-gray-300 hover:bg-gray-400 rounded"
            :disabled="walkinCurrentPage === 1"
            @click="walkinCurrentPage--"
          >
            {{ t('prev') }}
          </button>
          <span class="px-2">{{ t('page') }} {{ walkinCurrentPage }} {{ t('of') }} {{ walkinTotalPages }}</span>
          <button
            class="px-3 py-1 mx-1 bg-gray-300 hover:bg-gray-400 rounded"
            :disabled="walkinCurrentPage === walkinTotalPages"
            @click="walkinCurrentPage++"
          >
            {{ t('next') }}
          </button>
        </div>
      </div>
    </div>
  </div>



  <!-- ========================  Modal for Product  -->

  <div
  v-if="isPaymentVisible"
  :dir="locale === 'en' ? 'ltr' : 'rtl'" 
  class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex justify-center items-center z-50"
>
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative">
    <!-- Modal Header -->
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-2xl font-semibold text-gray-800">
        {{ t('products_for') }} <span class="font-bold text-2xl text-purple-800">{{ selectedCustomers?.customer_name }}</span>
      </h3>
      <h4 class="text-md">{{ t('sale_date') }}: <span class="font-bold">{{ selectedCustomers?.sale_date }}</span> </h4>
      <button @click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl font-bold focus:outline-none">
        &times;
      </button>
    </div>

    <!-- Product Table -->
    <div class="overflow-x-auto max-h-80 overflow-y-auto pr-2">
      <table class="w-full text-sm text-left text-gray-700 border border-gray-300 rounded-lg">
        <thead class="text-xs uppercase bg-gray-200 text-gray-600 sticky top-0">
          <tr>
            <th class="px-4 py-3">{{ t('image') }}</th>
            <th class="px-4 py-3">{{ t('product_name') }}</th>
            <th class="px-4 py-3">{{ t('price') }}</th>
            <th class="px-4 py-3">{{ t('quantity') }}</th>
            <th class="px-4 py-3">{{ t('total') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="(product, index) in selectedCustomers?.products || []"
            :key="product.id || index"
            class="bg-white border-b hover:bg-gray-50 transition"
          >
            <td class="px-4 py-3">
              <img :src="'/storage/' + product.product_image" alt="Product Image" class="w-12 h-12 object-cover rounded" />
            </td>
            <td class="px-4 py-3 font-medium">{{ product.product_name }}</td>
            <td class="px-4 py-3">{{ product.sales_price }}</td>
            <td class="px-4 py-3">{{ product.quantity }}</td>
            <td class="px-4 py-3 font-semibold">{{ product.sales_price * product.quantity }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Footer -->
    <div class="mt-6 text-right">
      <button
        @click="closeModal"
        class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-5 rounded-lg transition duration-200 shadow"
      >
        {{ t('close') }}
      </button>
    </div>
  </div>
</div>
<!-- Modal -->
<div
  v-if="isModalVisible"
  :dir="locale === 'en' ? 'ltr' : 'rtl'" 
  class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex justify-center items-center z-50"
>
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative">
    <!-- Modal Header -->
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-2xl font-semibold text-gray-800">
        {{ t('products_for') }} <span class="text-bold text-purple-800">{{ selectedCustomers?.customer_name }}</span>
      </h3>
      <button
        @click="closeModal"
        class="text-gray-400 hover:text-gray-600 text-2xl font-bold focus:outline-none"
      >
        &times;
      </button>
    </div>

    <!-- Product Table -->
    <div class="overflow-x-auto max-h-80 overflow-y-auto pr-2">
      <table class="w-full text-sm text-left text-gray-700 border border-gray-300 rounded-lg">
        <thead class="text-xs uppercase bg-gray-200 text-gray-600 sticky top-0">
          <tr>
            <th class="px-4 py-3">{{ t('image') }}</th>
            <th class="px-4 py-3">{{ t('product_name') }}</th>
            <th class="px-4 py-3">{{ t('price') }}</th>
            <th class="px-4 py-3">{{ t('quantity') }}</th>
            <th class="px-4 py-3">{{ t('total') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="(product, index) in selectedCustomers?.products || []"
            :key="product.id || index"
            class="bg-white border-b hover:bg-gray-50 transition"
          >
            <td class="px-4 py-3">
              <img
                :src="'/storage/' + product.product_image"
                alt="Product Image"
                class="w-12 h-12 object-cover rounded"
              />
            </td>
            <td class="px-4 py-3 font-medium">{{ product.product_name }}</td>
            <td class="px-4 py-3">{{ product.sales_price }}</td>
            <td class="px-4 py-3">{{ product.quantity }}</td>
            <td class="px-4 py-3 font-semibold">
              {{ product.sales_price * product.quantity }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Footer -->
    <div class="mt-6 text-right">
      <button
        @click="closeModal"
        class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-5 rounded-lg transition duration-200 shadow"
      >
        {{ t('close') }}
      </button>
    </div>
  </div>
</div>
<!-- Modal for walkin product 11111111111111111111111111111111111111111111111-->
  <div v-if="isWalinProductVisible" :dir="locale === 'en' ? 'ltr' : 'rtl'" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex justify-center items-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative">
      <div class="flex justify-between items-center mb-4">
        <div class="font-semibold text-gray-800">
          <p>{{ $t('modal.productsFor') }} <span class="text-bold text-purple-800">{{ selectedCustomers?.customer_name }}</span></p>     
          <p>{{ $t('modal.phone') }}: <span class="text-bold">{{ selectedCustomers?.phone_number }}</span></p>
        </div>
        <button @click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl font-bold focus:outline-none">
          &times;
        </button>
      </div>

      <div class="overflow-x-auto max-h-80 overflow-y-auto pr-2">
        <table class="w-full text-sm text-left text-gray-700 border border-gray-300 rounded-lg">
          <thead class="text-xs uppercase bg-gray-200 text-gray-600 sticky top-0">
            <tr>
              <th class="px-2 py-2">{{ $t('table.image') }}</th>
              <th class="px-2 py-2">{{ $t('table.productName') }}</th>
              <th class="px-2 py-2">{{ $t('table.price') }}</th>
              <th class="px-2 py-2">{{ $t('table.quantity') }}</th>
              <th class="px-2 py-2">{{ $t('table.total') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(product, index) in selectedCustomers?.products || []" :key="product.id || index" class="bg-white border-b hover:bg-gray-50 transition">
              <td class="px-4 py-3"><img :src="'/storage/' + product.product_image" alt="Product Image" class="w-12 h-12 object-cover rounded" /></td>
              <td class="px-4 py-3 font-medium">{{ product.product_name }}</td>
              <td class="px-4 py-3">{{ product.sales_price }}</td>
              <td class="px-4 py-3">{{ product.quantity }}</td>
              <td class="px-4 py-3 font-semibold">{{ product.sales_price * product.quantity }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-6 text-right">
        <button @click="closeModal" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-5 rounded-lg transition duration-200 shadow">
          {{ $t('buttons.close') }}
        </button>
      </div>
    </div>
  </div>

  <!-- Paid Modal -->
  <div v-if="isPaidVisible" :dir="locale === 'en' ? 'ltr' : 'rtl'"  class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex justify-center items-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative">
      <div class="text-sm text-gray-600 my-1">
        <p class="text-lg font-semibold text-gray-800">
          <strong>{{ $t('modal.paymentsFor') }}:</strong>
          <span class="text-bold text-purple-800">{{ selectedCustomers?.customer_name }}</span>
        </p>
        <p class="text-sm text-gray-600 mt-1" v-if="customerPayments.length">
          <strong>{{ $t('modal.phone') }}:</strong> {{ customerPayments[0].phone_number }}
        </p>
        <p class="text-sm text-gray-600 mt-1" v-if="customerPayments.length">
          <strong>{{ $t('modal.email') }}:</strong> {{ customerPayments[0].email || 'N/A' }}
        </p>
      </div>

      <div class="overflow-x-auto max-h-80 overflow-y-auto pr-2">
        <table class="w-full text-sm text-left text-gray-700 border border-gray-300 rounded-lg">
          <thead class="text-xs uppercase bg-gray-200 text-gray-600 sticky top-0">
            <tr>
              <th class="px-3 py-3">#</th>
              <th class="px-3 py-3">{{ $t('table.saleId') }}</th>
              <th class="px-3 py-3">{{ $t('table.totalAmount') }}</th>
              <th class="px-3 py-3">{{ $t('table.amountPaid') }}</th>
              <th class="px-3 py-3">{{ $t('table.paymentDate') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(payment, index) in customerPayments" :key="payment.id" class="bg-white border-b hover:bg-gray-50 transition">
              <td class="px-4 py-3">{{ index + 1 }}</td>
              <td class="px-4 py-3">{{ payment.sale_id }}</td>
              <td class="px-4 py-3">{{ payment.total_amount }}</td>
              <td class="px-4 py-3">{{ payment.paid_amount }}</td>
              <td class="px-4 py-3">{{ new Date(payment.paid_at).toLocaleString() }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="flex justify-between">
        <div class="mt-2 border-t pt-2 text-left text-sm text-gray-700">
          <p><strong>{{ $t('summary.totalAmount') }}:</strong> {{ paymentSummary.totalAmount.toFixed(2) }}</p>
          <p><strong>{{ $t('summary.totalPaid') }}:</strong> {{ paymentSummary.paidAmount.toFixed(2) }}</p>
          <p><strong>{{ $t('summary.remaining') }}:</strong> {{ paymentSummary.remainingAmount.toFixed(2) }}</p>
        </div>
        <div class="mt-6 text-right">
          <button @click="closeModal" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-5 rounded-lg transition duration-200 shadow">
            {{ $t('buttons.close') }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
@media (max-width: 768px) {
  table {
    font-size: 14px;
  }
}
</style>