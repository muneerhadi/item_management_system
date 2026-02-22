
<script setup>
defineProps({
    class: {
        type: String,
        default: ''
    }
});
</script>

<template>
    <div :class="['bg-white rounded-lg shadow px-4 py-3']">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center">
                <h3 class="text-sm font-medium text-slate-700">
                    Filters (فیلتر)
                </h3>
            </div>
            <div>
                <button onclick="window.location.reload()" class="btn bg-green-800 rounded-lg px-2 py-1 text-white">Filter Now</button>
            </div>
            <div>
                <slot name="filters"></slot>
            </div>
        </div>
    </div>
</template>