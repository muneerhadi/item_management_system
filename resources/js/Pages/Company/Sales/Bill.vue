<script setup>
import { ref, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import axios from "axios";


const queryParams = new URLSearchParams(window.location.search);

const customerDetails = ref({ invoiceNumber: '', customerName: '', customerType: '', saleDate: '', amountPaid: ''});
const products = ref([]);
const isPrinting = ref(false);
const invoiceNumber = queryParams.get("invoiceNumber") || "N/A";

defineProps({
  companyDetails: Object
});

onMounted(() => {
  const storedProducts = localStorage.getItem('checkoutProducts');
  const storedCustomerDetails = localStorage.getItem('customerDetails');
  if (storedProducts || storedCustomerDetails) {
    products.value = JSON.parse(storedProducts);
    customerDetails.value = JSON.parse(storedCustomerDetails);
    localStorage.removeItem('checkoutProducts');
    localStorage.removeItem('customerDetails');
  }
});

const totalPrice = computed(() => {
  return products.value.reduce((total, row) => {
    return total + row.sales_price * row.quantity;
  }, 0).toFixed(2);
});

const printBill = () => {
  isPrinting.value = true;
  setTimeout(() => {
    window.print();
    isPrinting.value = false;
  }, 100);
};

const goBack = () => {
  window.history.back();
};

//=======================================

const settings = ref({
  currency: '',
  language: ''
});

const { t, locale } = useI18n();

onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language; // Change language dynamically
    }
  } catch (error) {
    console.error('Failed to load system settings.', error);
  }
});

const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
};
</script>

<template>
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="bg-white text-sm max-w-md mx-auto px-4 py-3 print:shadow-none rounded-md shadow border border-gray-300">

    <!-- Company Logo & Name -->
    <div class="text-center mb-1">
      <!-- Uncomment below if you want to use a logo -->
      <div class="text-center mb-1">
        <img v-if="companyDetails?.logo" :src="`/storage/${companyDetails.logo}`" alt="Logo" class="h-16 w-16 rounded-full mx-auto mb-1" />
        <h1 class="text-lg font-bold text-purple-700">{{ companyDetails?.name }}</h1>
      </div>
    </div>

    <!-- Sale Info -->
    <div class="flex justify-between text-gray-600 text-xs mb-2 border-b pb-1">
      <span>{{ t('saleDate') }}: {{ customerDetails.saleDate }}</span>
      <span>{{ t('invoiceNumber') }}: {{ invoiceNumber }}</span>
      <span>{{ new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit', hour12:true }).replace(/(am|pm)/i, m => m.toUpperCase()) }}</span>
    </div>

    <!-- Customer Info -->
    <div class="flex justify-between mb-2 text-gray-800">
      <span><strong>{{ t('name') }}:</strong> {{ customerDetails.customerName }}</span>
      <span><strong>{{ t('type') }}:</strong> {{ customerDetails.customerType }}</span>
      <span><strong>{{ t('paid') }}:</strong> {{ formatCurrency(customerDetails.amountPaid, settings.currency) }}</span>
    </div>

    <!-- Order Details -->
    <table class="w-full text-xs  mt-2">
      <thead class="bg-gray-100 text-gray-700" :class="locale === 'en' ? 'text-left' : 'text-right'">
        <tr>
          <th class="border-b border-gray-300 p-1">{{ t('productName') }}</th>
          <th class="border-b border-gray-300 p-1">{{ t('price') }}</th>
          <th class="border-b border-gray-300 p-1">{{ t('quantity') }}</th>
          <th class="border-b border-gray-300 p-1">{{ t('total') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(product, index) in products" :key="index">
          <td class="border-b border-gray-300 p-1">{{ product.product_name }}</td>
          <td class="border-b border-gray-300 p-1">{{ formatCurrency(product.sales_price, settings.currency) }}</td>
          <td class="border-b border-gray-300 p-1 text-center">{{ product.quantity }}</td>
          <td class="border-b border-gray-300 p-1">{{ formatCurrency((product.sales_price * product.quantity).toFixed(2), settings.currency) }}</td>
        </tr>
      </tbody>
    </table>

    <!-- Summary Row -->
    <div class="grid grid-cols-3 text-xs text-gray-800 font-semibold mt-2 border-t pt-2">
      <div>{{ t('grandTotal') }}: <span class="text-purple-700">{{ formatCurrency(totalPrice, settings.currency) }}</span></div>
      <div>{{ t('paid') }}: <span class="text-green-700">{{ formatCurrency(customerDetails.amountPaid, settings.currency) }}</span></div>
      <div>{{ t('remaining') }}: <span class="text-red-600">{{ formatCurrency((totalPrice - customerDetails.amountPaid).toFixed(2), settings.currency) }}</span></div>
    </div>

    <!-- Footer -->
    <div class="text-[11px] mt-2 text-gray-500 border-t pt-2">
      <span class="font-bold">{{ t('companyAddress') }}</span> : {{  companyDetails.address}}
    </div>

    <!-- Buttons (Not for print) -->
    <div v-show="!isPrinting" class="flex justify-between mt-3 print:hidden">
      <button @click="goBack" class="bg-gray-500 text-white px-4 py-1 rounded hover:bg-gray-600 text-sm">{{ t('goBack') }}</button>
      <button @click="printBill" class="bg-purple-600 text-white px-4 py-1 rounded hover:bg-purple-700 text-sm">{{ t('printBill') }}</button>
    </div>
  </div>
</template>

<style scoped>
@media print {
  button {
    display: none !important;
  }
}
</style>