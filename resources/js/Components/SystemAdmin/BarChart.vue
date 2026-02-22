<script setup>
import { ref, onMounted, watch } from 'vue';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    options: {
        type: Object,
        default: () => ({})
    }
});

const chartRef = ref(null);
const chartInstance = ref(null);

onMounted(() => {
    renderChart();
});

watch(() => props.data, () => {
    if (chartInstance.value) {
        chartInstance.value.data = props.data;
        chartInstance.value.update();
    } else {
        renderChart();
    }
}, { deep: true });

const renderChart = () => {
    if (chartInstance.value) {
        chartInstance.value.destroy();
    }
   
    const ctx = chartRef.value.getContext('2d');
    chartInstance.value = new Chart(ctx, {
        type: 'bar',
        data: props.data,
        options: props.options
    });
};
</script>

<template>
    <canvas ref="chartRef"></canvas>
</template>