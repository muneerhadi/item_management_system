<script setup>
defineProps({
  message: String,
  type: {
    type: String,
    default: 'error' // 'error', 'success', 'info', etc.
  }
});

const typeClasses = {
  error: 'bg-red-100 text-red-700 border-red-400',
  success: 'bg-green-100 text-green-700 border-green-400',
  info: 'bg-blue-100 text-blue-700 border-blue-400',
};
</script>

<template>
  <div v-if="message" :class="`p-3 mb-4 border rounded ${typeClasses[type]}`">
    {{ message }}
  </div>
</template>






