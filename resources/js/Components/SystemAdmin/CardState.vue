<script setup>
defineProps({
    title: {
        type: String,
        required: true
    },
    value: {
        type: [String, Number],
        required: true
    },
    subtitle: {
        type: String,
        default: ''
    },
    icon: {
        type: String,
        default: 'ri-line-chart-line'
    },
    color: {
        type: String,
        default: 'bg-blue-500'
    }
});
</script>

<template>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 truncate">
                    {{ title }}
                </p>
                <p class="mt-1 text-2xl font-semibold text-slate-800">
                    {{ value }}
                </p>
                <p v-if="subtitle" class="mt-1 text-xs text-slate-500">
                    {{ subtitle }}
                </p>
            </div>
            <div :class="['p-3 rounded-full', color, 'text-white']">
                <i :class="[icon, 'text-xl']"></i>
            </div>
        </div>
    </div>
</template>