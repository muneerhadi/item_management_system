<script setup>
import { ref, onMounted, nextTick } from "vue";
import JsBarcode from "jsbarcode";
import { useI18n } from 'vue-i18n';

const productId = ref(null);
const product = ref(null);

const goBack = () => {
  window.history.back();
};

const generateBarcode = async () => {
  await nextTick(); // Ensure the DOM is updated before generating the barcode
  if (product.value && product.value.barcode) {
    JsBarcode("#barcode", product.value.barcode, {
      format: "CODE128",
      displayValue: true,
      width: 2,
      height: 50,
    });

  }
};

const fetchproductData = () => {
  fetch(`http://127.0.0.1:8000/api/products/${productId.value}`)
    .then((res) => res.json())
    .then((data) => {
      product.value = data;
      generateBarcode();
    })
    .catch((err) => console.error("Error fetching product:", err));
};

onMounted(() => {
  productId.value = sessionStorage.getItem("productId");
  if (productId.value) {
    fetchproductData();
  }
});

//============================

const isPrinting = ref(false);
const printBarcode = () => { 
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
  <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="p-6" style="width: 60%; margin: auto;">
    <h1 class="text-2xl text-center font-bold mt-5 hide-on-print">{{ t('barcode_page') }}</h1>

    <div class="text-center hide-on-print">
      <button
        @click="goBack"
        class="bg-gray-500 text-white font-bold py-2 px-6 m-4 rounded-lg hover:bg-gray-600 transition"
      >
        {{ t('goBack') }}
      </button>
    </div>

    <div v-if="product" class="shadow-lg p-4 rounded-lg mt-4">
      <div class="flex hide-on-print">
        <div class="p-4 rounded-full">
            <img :src="'/storage/' + product.product_image" alt="Product Image" class="w-28 h-28 object-cover rounded-full">
        </div>
        <div>
            <p><strong>{{ t('product_name') }}:</strong> {{ product.name }}</p>
            <p><strong>{{ t('purchase_price') }}:</strong> {{ product.purchase_price }}</p>
            <p><strong>{{ t('sale_price') }}:</strong> {{ product.sales_price }}</p>
            <p><strong>{{ t('expiry_date') }}:</strong> {{ product.expiration_date }}</p>
            <p><strong>{{ t('quantity') }}:</strong> {{ product.quantity }}</p>
            <p><strong>{{ t('barcode_number') }}:</strong> {{ product.barcode }}</p>
        </div>
      </div>

      <!-- Barcode Section -->
      
      <div class="mt-4 flex justify-center">
            <div class="">
                <svg id="barcode"></svg>
                <p class="text-center">{{ product.name }}</p>
            </div>
        </div>

      <!-- Print Button -->
      <div class="text-center mt-4 hide-on-print">
        <button
          @click="printBarcode"
          class="bg-blue-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-600 transition"
        >
        {{ t('print_barcode') }}
        </button>
      </div>
    </div>
  </div>
</template>

<style scoped>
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