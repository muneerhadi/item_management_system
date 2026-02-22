<template>
    <div class="">
        <h1 class="font-bold text-xl mb-1 p-4 rounded"> {{ t('basic_circle_graph') }}</h1>
        <div class="chart-container bg-white">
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
  
  const chartCanvas = ref(null);
  let chartInstance = null;
  
  onMounted(async () => {
    try {
      // Fetch the sales data from your API
      const response = await axios.get('/api/barchart-month-sales');
      const { labels, data } = response.data;
  
      // Define background colors for each segment
      const backgroundColors = [
        'rgba(255, 99, 132, 0.6)',   // Red
        'rgba(54, 162, 235, 0.6)',   // Blue
        'rgba(255, 206, 86, 0.6)',   // Yellow
        'rgba(75, 192, 192, 0.6)',   // Green
        'rgba(153, 102, 255, 0.6)',  // Purple
        'rgba(255, 159, 64, 0.6)',   // Orange
        'rgba(199, 199, 199, 0.6)',  // Grey
        'rgba(83, 102, 255, 0.6)',   // Light Blue
        'rgba(255, 99, 255, 0.6)',   // Pink
        'rgba(99, 255, 132, 0.6)',   // Light Green
        'rgba(255, 206, 132, 0.6)',  // Light Yellow
        'rgba(132, 159, 64, 0.6)'    // Olive
      ];
  
      // Create the pie chart
      chartInstance = new Chart(chartCanvas.value, {
        type: 'pie', // Change to 'doughnut' for a doughnut chart
        data: {
          labels: labels,
          datasets: [{
            label: 'Sales',
            data: data,
            backgroundColor: backgroundColors,
            borderColor: 'rgba(255, 255, 255, 1)',
            borderWidth: 1,
          }],
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'top',
            },
            tooltip: {
              callbacks: {
                label: function(tooltipItem) {
                  const value = tooltipItem.raw;
                  return `Sales: ${value}`;
                }
              }
            }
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

.chart-container {
  position: relative;
  width: 100%;
  height: 500px; /* Adjust height as needed */
}

  canvas {
    width: 100%;
    height: 500px;
    max-width: 100%;
  }

  </style>