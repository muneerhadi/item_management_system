<template>
  <h1 class="font-bold text-xl p-4 mb-1 rounded text-center">{{ t('bar_chart') }}</h1>
  <div class="chart-container bg-white">
    <canvas ref="barChart"></canvas>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { Chart, registerables } from 'chart.js';
import { useI18n } from 'vue-i18n';

//======================================== Currency 

const settings = ref({
currency: 'USD',
language: 'en'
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

Chart.register(...registerables);

const barChart = ref(null);
const chartInstance = ref(null);
const salesData = ref([]);

onMounted(async () => {
  try {
    // Fetch sales data from the API
    const response = await axios.get('/api/barchart-today-sales');
    const sales = response.data.sales;

    // console.log(sales);

    // Convert sale timestamps to local hours
    const hourlySales = Array(24).fill(0);
   
    sales.forEach(sale => {
      const hour = sale.sale_hour; // Converts to local system time
      // const localDate = new Date(date.toLocaleString());
      // const hour = date.getHours(); // Extracts the local hour
      hourlySales[hour] += sale.total_sales; // Sum sales for that hour

      console.log('local timestamp:', sale.sale_hour);
    });

    
    // Generate labels for 24 hours
    const labels = Array.from({ length: 24 }, (_, i) => `${i.toString().padStart(2, '0')}:00`);
    salesData.value = hourlySales;

    // Initialize the chart
    const ctx = barChart.value.getContext('2d');
    chartInstance.value = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Sales',
          data: hourlySales,
          backgroundColor: 'rgba(75, 192, 192, 0.6)',
          borderColor: 'rgba(75, 192, 192, 1)',
          borderWidth: 1,
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });

  } catch (error) {
    console.error('Error fetching sales data:', error);
  }
});
</script>

<style scoped>
.chart-container {
  position: relative;
  width: 100%;
  height: 500px; /* Adjust height as needed */
}

canvas {
  width: 100%;
  height: 400px !important;
  max-width: 100%;
}
</style>