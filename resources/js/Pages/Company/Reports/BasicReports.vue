<script setup>
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watchEffect } from 'vue';
import axios from 'axios';
import SalesChart from '@/Components/Reports/BasicReport/SalesChart.vue'; // Import the chart component
import SalesGraph from '@/Components/Reports/BasicReport/SalesGraph.vue';
import CircleGraph from '@/Components/Reports/BasicReport/CircleGraph.vue';
import { useI18n } from 'vue-i18n';

defineProps(['userRole']);
defineOptions({
  layout: UserDashboardLayout,
});
//==================================================
const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};


//=================================
const salesData = ref([]);
const labels = ref([]);
const bestFiveSale = ref([]);

const fetchProducts = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/five-best-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      bestFiveSale.value = data.message; // Paginated products are inside `data`
      console.log('five best selling:', bestFiveSale);
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

onMounted(()=>{
  fetchProducts();
});

//=================================

const recentSales = ref([]);

const fetchRecentSales = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/recent-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      recentSales.value = data.message; // Paginated products are inside `data`
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

onMounted(()=>{
  fetchRecentSales();
});

//=========================================================

const currentMonthSales = ref([]);
const allSales = ref({});



const fetchSalesData = async () => {
  try {
    const responseMonth = await fetch(`http://127.0.0.1:8000/api/current-month-sales`);
    const responseAll = await fetch(`http://127.0.0.1:8000/api/all-sales`);

    if(responseMonth.ok && responseAll.ok){
      currentMonthSales.value = await responseMonth.json();
      allSales.value = await responseAll.json();
    }

  }catch(error){
    console.error('Error fetching data');
  }
}

onMounted(fetchSalesData);

//================

const allProductSales = ref([]);

const fetchAllProducts = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/all-product-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      allProductSales.value = data.message; // Paginated products are inside `data`
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

onMounted(()=>{
    fetchAllProducts();
});

//=====================  Current month sales single

const allCurrentMonthProductSales = ref([]);

const fetchAllCurrentMonthProducts = async () => {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/all-current-month-sales`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
        'Accept': 'application/json',
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });

    if (response.ok) {
      const data = await response.json();
      allCurrentMonthProductSales.value = data.message; // Paginated products are inside `data`
    } else {
      console.error('Error fetching products:', response.statusText);
    }
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

onMounted(()=>{
    fetchAllCurrentMonthProducts();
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
</script>




<template>
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex flex-row">
          <div class="left">
                <CircleGraph :salesData="salesData" :labels="labels" class=""/>
          </div>
          <div class="right">
                <SalesChart :salesData="salesData" :labels="labels" class=""/>
          </div>
        </div>
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="graph">
            <SalesGraph :salesData="salesData" :labels="labels" class=""/>
        </div>


        <!-- /////////////////////  -->


        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="five-best-selli mt-5 rounded">
          <input type="checkbox" id="toggleTable" class="peer hidden">
          <label 
          for="toggleTable"
          class="block font-bold text-xl mb-1 bg-blue-300 rounded p-3 cursor-pointer w-full text-center">
          {{ t('recent_sales') }}
        </label>
          <table class="w-full bg-white shadow-md rounded hidden peer-checked:table">
            <thead>
            <tr class="bg-gray-200 text-dark">
                <th class="py-2 px-4">#</th>
                <th class="py-2 px-4">{{t('product_name')}}</th>
                <th class="py-2 px-4">{{t('quantity')}}</th>
                <th class="py-2 px-4">{{t('sale_date')}}</th>
                <th class="py-2 px-4">{{t('sale_price')}}</th>
                <th class="py-2 px-4">{{t('total_price')}}</th>
                <th class="py-2 px-4">{{t('profit')}}</th>
            </tr>
            </thead>
            <tbody>
          <tr
              v-for="(row, index) in recentSales"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
          >
              <td class="py-2 px-4 border-b">{{ index+1 }}</td>
              <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
              <td class="py-2 px-4 border-b">{{ row.quantity }}</td>
              <td class="py-2 px-4 border-b">{{ row.sale_date }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_price, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.profit, settings.currency) }}</td>
          </tr>
          </tbody>

    </table>
    </div>

        <!-- //////////////////////////////// -->


      <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="five-best-selli mt-5 rounded">
          <input type="checkbox" id="toggleTable1" class="peer hidden">
          <label 
          for="toggleTable1"
          class="block font-bold text-xl mb-1 bg-blue-300 rounded p-3 cursor-pointer w-full text-center">
      {{ t('top_five_best_products') }}
        </label>
          <table class="w-full bg-white shadow-md rounded hidden peer-checked:table">
            <thead>
            <tr class="bg-gray-200 text-dark">
                <th class="py-2 px-4">#</th>
                <th class="py-2 px-4">{{t('product_name')}}</th>
                <th class="py-2 px-4">{{t('total_quantity')}}</th>
                <th class="py-2 px-4">{{t('total_price')}}</th>
                <th class="py-2 px-4">{{t('total_profit')}}</th>
            </tr>
            </thead>
            <tbody>
          <tr
              v-for="(row, index) in bestFiveSale"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
          >
              <td class="py-2 px-4 border-b">{{ index+1 }}</td>
              <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
              <td class="py-2 px-4 border-b">{{ row.total_quantity }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_sales, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_profit, settings.currency) }}</td>
          </tr>
          </tbody>

    </table>
    </div>


    <!-- ///////////////// Current month sales  /////////////// -->

    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="five-best-selli mt-5 rounded">
      <input type="checkbox" id="toggleTable2" class="peer hidden">
      <label 
          for="toggleTable2"
          class="block font-bold text-xl mb-1 bg-blue-300 rounded p-3 cursor-pointer w-full text-center">
        {{ t('current_month_sales') }}
        </label>
          <table class="w-full bg-white shadow-md rounded hidden peer-checked:table">
            <thead>
            <tr class="bg-gray-200 text-dark">
                <th class="py-2 px-4">{{t('total_sales')}}</th>
                <th class="py-2 px-4">{{t('total_transaction')}}</th>
                <th class="py-2 px-4">{{t('total_quantity')}}</th>
                <th class="py-2 px-4">{{t('total_profit')}}</th>
            </tr>
            </thead>
            <tbody>
          <tr
              v-for="row in currentMonthSales"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
          >
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_sales, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ row.total_transactions }}</td>
              <td class="py-2 px-4 border-b">{{ row.total_quantity }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_profit, settings.currency) }}</td>
          </tr>
          </tbody>
    </table>
    </div>

        <!-- ///////////////// All Sales  /////////////// -->
    

    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="five-best-selli mt-5 rounded">
      <input type="checkbox" id="toggleTable3" class="peer hidden">
      <label 
          for="toggleTable3"
          class="block font-bold text-xl mb-1 bg-blue-300 rounded p-3 cursor-pointer w-full text-center">
        {{ t('total_sales') }}
        </label>
          <table class="min-w-full bg-white shadow-md rounded hidden peer-checked:table">
            <thead>
            <tr class="bg-gray-200 text-dark">
                <th class="py-2 px-4">{{t('total_sales')}}</th>
                <th class="py-2 px-4">{{t('total_transaction')}}</th>
                <th class="py-2 px-4">{{t('total_quantity')}}</th>
                <th class="py-2 px-4">{{t('total_profit')}}</th>
            </tr>
            </thead>
            <tbody>
          <tr
              v-for="row in allSales"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
          >
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_sales, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ row.total_transactions }}</td>
              <td class="py-2 px-4 border-b">{{ row.total_quantity }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_profit, settings.currency) }}</td>
          </tr>
          </tbody>
    </table>
    </div>


            <!-- //////////////////////////////// -->


    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="five-best-selli mt-5 rounded">
      <input type="checkbox" id="toggleTable4" class="peer hidden">
        <label 
          for="toggleTable4"
          class="block font-bold text-xl mb-1 bg-blue-300 rounded p-3 cursor-pointer w-full text-center">
          {{ t('total_sales_details') }}
        </label>
          <table class="min-w-full bg-white shadow-md rounded hidden peer-checked:table">
            <thead>
            <tr class="bg-gray-200 text-dark">
                <th class="py-2 px-4">#</th>
                <th class="py-2 px-4">{{t('product_name')}}</th>
                <th class="py-2 px-4">{{t('quantity')}}</th>
                <th class="py-2 px-4">{{t('sale_price')}}</th>
                <th class="py-2 px-4">{{t('total_price')}}</th>
                <th class="py-2 px-4">{{t('profit')}}</th>
                <th class="py-2 px-4">{{t('sale_date')}}</th>
            </tr>
            </thead>
            <tbody>
          <tr
              v-for="(row, index) in allProductSales"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
          >
              <td class="py-2 px-4 border-b">{{ index + 1 }}</td>
              <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ row.quantity}}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_price, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.profit, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ row.sale_date}}</td>
          </tr>
          </tbody>

    </table>
    </div>



    <!-- //////////////////////////////// -->

        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="five-best-selli mt-5 rounded">
        <input type="checkbox" id="toggleTable5" class="peer hidden">
        <label 
          for="toggleTable5"
          class="block font-bold text-xl mb-1 bg-blue-300 rounded p-3 cursor-pointer w-full text-center">
          {{ t('current_month_sales_details') }}
        </label>
          <table class="min-w-full bg-white shadow-md rounded hidden peer-checked:table">
            <thead>
            <tr class="bg-gray-200 text-dark">
                <th class="py-2 px-4">#</th>
                <th class="py-2 px-4">{{t('product_name')}}</th>
                <th class="py-2 px-4">{{t('quantity')}}</th>
                <th class="py-2 px-4">{{t('sale_price')}}</th>
                <th class="py-2 px-4">{{t('total_price')}}</th>
                <th class="py-2 px-4">{{t('profit')}}</th>
                <th class="py-2 px-4">{{t('sale_date')}}</th>
            </tr>
            </thead>
            <tbody>
          <tr
              v-for="(row, index) in allCurrentMonthProductSales"
              :key="row.id"
              class="hover:bg-purple-50 transition duration-150 ease-in-out text-center"
          >
              <td class="py-2 px-4 border-b">{{ index + 1 }}</td>
              <td class="py-2 px-4 border-b">{{ row.product_name }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.sales_price, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ row.quantity}}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.total_price, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ formatCurrency(row.profit, settings.currency) }}</td>
              <td class="py-2 px-4 border-b">{{ row.sale_date}}</td>
          </tr>
          </tbody>

    </table>
    </div>
    
    <footer class="bg-gray-800 text-white py-5 mt-3 rounded-lg">
      <div class="text-center border-gray-700">
        <p class="text-gray-400">&copy; {{ new Date().getFullYear() }} Item System. All rights reserved.</p>
      </div>
  </footer>
</template>


<style scoped>
.flex{
  display: flex;
  flex-direction: row;
  height: 600px;
}

.left{
  flex: 0 0 35%;
}

.right{
  flex: 0 0 65%;
}

.graph{
  height: 600px;
}




</style>