<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div v-show="message">
        <p class="text-sm text-white-600 border-b bg-gray-700 p-1 rounded-lg">
            ایمل یا پسوورد اشتباه است، لطفا دوباره تلاش کنید
        </p>
    </div>
</template>
