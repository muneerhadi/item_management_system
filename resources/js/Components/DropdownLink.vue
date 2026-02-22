<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="block w-full px-4 py-2 text-start text-sm leading-5 text-white dark:text-gray-100 hover:bg-gray-600 dark:hover:bg-gray-600 focus:outline-none focus:bg-gray-300 dark:focus:bg-gray-800 bg-gray-800"
    >
        <slot />
    </Link>
</template>
