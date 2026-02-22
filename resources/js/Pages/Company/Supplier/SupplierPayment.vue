<script setup>
import { ref, onMounted } from "vue";
import { useI18n } from 'vue-i18n';




const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};

const supplierId = ref(null);
const supplier = ref(null);
const payments = ref([]);
const showModal = ref(false);
const amount = ref("");
const date = ref("");

const goBack = () => {
  window.history.back();
};

const fetchSupplierData = () => {
  fetch(`http://127.0.0.1:8000/api/suppliers/${supplierId.value}`)
    .then((res) => res.json())
    .then((data) => {
      supplier.value = data;
      fetchPaymentHistory();
    })
    .catch((err) => console.error("Error fetching supplier:", err));
};

const fetchPaymentHistory = () => {
  fetch(`http://127.0.0.1:8000/api/show-payments/${supplierId.value}`)
    .then((res) => res.json())
    .then((data) => {
      payments.value = data.payments;
    })
    .catch((err) => console.error("Error fetching payments:", err));
};

const openModal = () => {
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  amount.value = "";
  date.value = "";
};

const submitPayment = () => {
  if(!amount.value || !date.value){
    alert("Please fill in all fields before submiiting.");
    return;
  }

  const remainingMoney = supplier.value.total_money - supplier.value.received_money;
  if(parseFloat(amount.value) > remainingMoney){
    alert("You cannot pay more than the remaining balance.");
    return;
  }
  
  fetch("http://127.0.0.1:8000/api/store-payments", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      'X-CSRF-TOKEN': getCsrfToken(),
    },
    body: JSON.stringify({
      supplier_id: supplierId.value,
      amount: amount.value,
      date: date.value,
    }),
  })
    .then((res) => res.json())
    .then(() => {
      closeModal();
      fetchSupplierData();
      fetchPaymentHistory();
    })
    .catch((err) => console.error("Error submitting payment:", err));
};

onMounted(() => {
  supplierId.value = sessionStorage.getItem("supplierId");
  if (supplierId.value) {
    fetchSupplierData();
  }
});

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


const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
}
</script>

<template>
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="container  p-6">
    <h1 class="text-2xl font-bold mb-4">{{ t('supplier_payment') }}</h1>
    <div :class="locale === 'en' ? 'text-left' : 'text-right'">
      <button
        @click="goBack"
        class="bg-gray-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-600 transition"
      >
        {{ t('goBack') }}
      </button>
    </div>

    <div v-if="supplier" class="bg-white shadow-md p-4 rounded-lg mt-4 flex justify-between">
      <div class="flex flex-col">
        <div class="flex items-center">
          <span class="p-2 font-medium text-gray-700">{{ t('supplier_name') }}:</span>
          <p class="text-gray-600 truncate">{{ supplier.name }}</p>
        </div>
        <div class="flex items-center">
            <span class="p-2 font-medium text-gray-700">{{ t('supplier_phone') }}:</span>
            <p class="text-gray-600 truncate">{{ supplier.phone_number }}</p>
        </div>
      </div>

      <div class="flex flex-col">
        <div class="flex items-center">
          <span class="p-2 font-medium text-gray-700">{{ t('supplier_address') }}:</span>
          <p class="text-gray-600 truncate">{{ supplier.address }}</p>
        </div>
        <div class="flex items-center">
            <span class="p-2 font-medium text-gray-700">{{ t('supplier_email') }}:</span>
            <p class="text-gray-600 truncate">{{ supplier.email }}</p>
        </div>
      </div>

      <div class="flex flex-col">
        <div class="flex items-center">
          <span class="p-2 font-medium text-gray-700">{{ t('supplier_total_money') }}:</span>
          <p class="text-gray-600 truncate">{{ formatCurrency(supplier.total_money, settings.currency) }}</p>
        </div>
        <div class="flex items-center">
            <span class="p-2 font-medium text-gray-700">{{ t('supplier_recieve_money') }}:</span>
            <p class="text-gray-600 truncate">{{ formatCurrency(supplier.received_money, settings.currency) }}</p>
        </div>
      </div>

      <div class="flex flex-col">
        <div class="flex items-center">
          <span class="p-2 font-medium text-gray-700">{{ t('supplier_remain_money') }}:</span>
          <p class="text-gray-600 truncate">{{ formatCurrency(supplier.total_money - supplier.received_money, settings.currency) }}</p>
        </div>
      </div>
    </div>
    <p v-else>{{ t('loading') }}</p>
    <button
        @click="openModal"
        class="px-4 py-2 bg-green-500 text-white rounded mt-3 hover:bg-green-600"
      >
      {{ t('supplier_payment') }}
      </button>
    

    <!-- Payment Modal -->
    <transition name="fade">
      <div v-if="showModal" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50">
      <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-xl font-bold mb-4">{{ t('make_payment') }}</h2>
        <label class="block mb-2">{{ t('payment_amount') }}</label>
        <input
          v-model="amount"
          type="number"
          class="w-full p-2 border rounded mb-4"
          placeholder="Enter amount"
        />

        <label class="block mb-2">{{ t('payment_date') }}</label>
        <input
          v-model="date"
          type="date"
          class="w-full p-2 border rounded mb-4"
        />

        <div class="flex justify-end">
          <button @click="closeModal" class="mr-2 px-4 py-2 mx-2 bg-gray-400 text-white rounded">{{ t('cancel') }}</button>
          <button @click="submitPayment" class="px-4 py-2 mx-2 bg-blue-500 text-white rounded hover:bg-blue-600">
            {{ t('add') }}
          </button>
        </div>
      </div>
    </div>
    </transition>

    <!-- Payment History -->
    <div v-if="payments" class="bg-gray-100 shadow-lg p-4 rounded-lg mt-6">
      <h2 class="text-lg font-bold mb-4">{{ t('payment_history') }}</h2>
      <table class="w-full border-collapse border bg-gray-200">
        <thead>
          <tr :class="locale === 'fa' ? 'text-right' : 'text-left'" class="bg-gray-400">
            <th class="border p-2">{{ t('payment_number') }}</th>
            <th class="border p-2">{{ t('payment_amount') }}</th>
            <th class="border p-2">{{ t('payment_date') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(payment, index) in payments" :key="payment.id">
            
            <td class="border p-2">
              <div class="flex items-center">
              <span class="p-2 font-medium text-gray-700">{{ t('supplier_payment') }}:</span>
              <p class="text-gray-600 truncate">{{ index + 1 }}</p>
              </div>
            </td>
            <td class="border p-2"> {{ formatCurrency(payment.amount, settings.currency) }}</td>
            <td class="border p-2">{{ payment.date }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-if="payments.length === 0" class="p-3">
      <h1 class="text-center font-bold text-xl">{{ t('no_payment') }}</h1>
    </div>
  </div>
</template>