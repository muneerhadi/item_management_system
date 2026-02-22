<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    company: {
        type: Object,
        required: true
    },
    rank: {
        type: Number,
        required: true
    },
    metric: {
        type: String,
        default: 'revenue'
    },
    value: {
        type: [Number, String],
        required: true
    }
});

const rankColor = computed(() => {
    switch(props.rank) {
        case 1: return 'bg-amber-500 text-white';
        case 2: return 'bg-slate-500 text-white';
        case 3: return 'bg-amber-700 text-white';
        default: return 'bg-gray-700 text-white';
    }
});

const formattedValue = computed(() => {
    if (props.metric === 'revenue') {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(props.value || 0);
    }
    return new Intl.NumberFormat().format(props.value || 0);
});

const metricIcon = computed(() => {
    switch(props.metric) {
        case 'revenue': return 'ri-money-dollar-circle-line';
        case 'sales': return 'ri-shopping-bag-line';
        case 'products': return 'ri-box-line';
        case 'users': return 'ri-user-line';
        default: return 'ri-line-chart-line';
    }
});
</script>

<template>
    <div class="px-4 py-5 sm:p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <!-- Rank -->
                <div :class="['flex-shrink-0 flex items-center justify-center rounded-full w-10 h-10 font-bold', rankColor]">
                    {{ rank }}
                </div>
               
                <!-- Company Info -->
                <div class="min-w-0">
                    <div class="flex items-center space-x-2">
                        <h2
                            class="text-sm font-medium text-blue-600 hover:underline truncate"
                        >
                            {{ company.name }}
                        </h2>
                        <span
                            v-if="company.role"
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                        >
                            {{ company.role }}
                        </span>
                    </div>
                    <div class="text-sm text-slate-500">
                        {{ company.users_count || 0 }} users
                    </div>
                </div>
            </div>
           
            <!-- Metric Value -->
            <div class="flex items-center space-x-2">
                <div class="text-right">
                    <div class="text-sm font-medium text-slate-800">
                        {{ formattedValue }}
                    </div>
                    <div class="text-xs text-slate-500 capitalize">
                        {{ metric }}
                    </div>
                </div>
                <div :class="['p-2 rounded-full', rank <= 3 ? 'text-white bg-opacity-20' : 'text-blue-500 bg-blue-100']">
                    <i :class="[metricIcon, 'text-lg']"></i>
                </div>
            </div>
        </div>
    </div>
</template>