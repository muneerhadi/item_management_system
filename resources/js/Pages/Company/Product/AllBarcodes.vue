<script setup>
import { ref, onMounted, nextTick } from "vue";
import JsBarcode from "jsbarcode";
import { useI18n } from 'vue-i18n';

const products = ref([]);

// Fetch CSRF Token
const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};

// Fetch Products from API
const fetchProducts = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/products`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      products.value = data.data; // Assuming paginated data
      await nextTick(); // Ensure DOM updates before generating barcodes
      generateBarcodes();
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

// Generate Barcodes for all products
const generateBarcodes = () => {
  products.value.forEach((product) => {
    if (product.barcode) {
      JsBarcode(`#barcode-${product.id}`, product.barcode, {
        format: "CODE128",
        displayValue: true,
        width: 2,
        height: 50,
      });
    }
  });
};

// Print Barcode Functionality
const isPrinting = ref(false);
const printBarcode = () => {
  isPrinting.value = true;
  setTimeout(() => {
    window.print();
    isPrinting.value = false;
  }, 100);
};

// Go Back Function
const goBack = () => {
  window.history.back();
};

// Fetch products on mount
onMounted(() => {
  fetchProducts();
});

//============================================= Language support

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
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="rounded p-2 bg-gray-200" style="width: 40%; margin: auto;">
    <h1 class="text-2xl text-center font-bold mt-5 hide-on-print">{{ t('all_barcode') }}</h1>

    <div class="text-center hide-on-print">
      <button
        @click="goBack"
        class="bg-gray-500 text-white font-bold py-2 px-6 m-4 rounded-lg hover:bg-gray-600 transition"
      >
      {{ t('goBack') }}
      </button>
    </div>

    <div class="text-center mt-4 hide-on-print">
      <button
        @click="printBarcode"
        class="bg-blue-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-600 transition"
      >
        {{ t('print_barcode') }}
      </button>
    </div>

    <!-- Barcode Section -->
    <div class="mt-4 flex justify-center">
      <div v-if="products.length > 0">
        <div v-for="product in products" :key="product.id" class="barcode-container mt-5 bg-white px-10 rounded">
          <svg :id="`barcode-${product.id}`"></svg>
          <p>{{ product.name }}</p>
        </div>
      </div>
    </div>

  </div>
</template>

<style scoped>
.barcode-container {
  margin-bottom: 50px;
  text-align: center;
  box-shadow: dimgray;
}

@media print {
  body * {
    visibility: hidden;
  }

  #printableTable, #printableTable * {
    visibility: visible;
  }

  #printableTable {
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