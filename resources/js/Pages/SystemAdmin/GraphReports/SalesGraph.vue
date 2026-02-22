<template>
    <div class="chart-container">
        <h1 class="font-bold text-xl mb-1 p-4 rounded">{{ t('basic_line_graph') }}</h1>
        <div class="bg-white" style="height: calc(150% - 4rem);">
        <canvas ref="chartCanvas"></canvas>
        </div>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted, onBeforeUnmount } from 'vue';
  import axios from 'axios';
  import { Chart, registerables } from 'chart.js';
  import { useI18n } from 'vue-i18n';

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

  Chart.register(...registerables);
  
  const chartCanvas = ref(null);
  let chartInstance = null;
  
  onMounted(async () => {
    try {
      const response = await axios.get('/api/system-barchart-month-sales');
      const { labels, data } = response.data;
  
      chartInstance = new Chart(chartCanvas.value, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Sales',
            data: data,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            fill: true,
          }],
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    } catch (error) {
      console.error('Error fetching monthly sales data:', error);
    }
  });
  
  onBeforeUnmount(() => {
    if (chartInstance) {
      chartInstance.destroy();
    }
  });
  </script>
  
  <style scoped>

  .char-container{
    height: 90%;
  }

  canvas {
    width: 100%;
    height: 100%;
    max-width: 100%;
  }
  </style>