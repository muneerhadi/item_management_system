<script setup>
import { ref, onMounted } from 'vue';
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

const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
}
</script>

<template>
  <div class="enter-system min-h-screen flex items-center justify-center px-4 py-8">
    <div class="enter-system-bg absolute inset-0 -z-10" aria-hidden="true"></div>
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="enter-system-card w-full max-w-md">
      <div class="enter-system-header">
        <div class="enter-system-logo" aria-hidden="true">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
          </svg>
        </div>
        <h1 class="enter-system-title">{{ t('welcome_back') }}</h1>
        <p class="enter-system-subtitle">{{ t('login_or_register_based_on_rule') }}</p>
      </div>
      <div class="enter-system-form">
        <slot />
      </div>
    </div>
  </div>
</template>


<style scoped>
.enter-system {
  --enter-primary: #0d9488;
  --enter-primary-hover: #0f766e;
  --enter-surface: rgba(255, 255, 255, 0.96);
  --enter-text: #1e293b;
  --enter-muted: #64748b;
}
.enter-system-bg {
  background: linear-gradient(135deg, #0f766e 0%, #0d9488 35%, #14b8a6 70%, #2dd4bf 100%);
  background-size: 200% 200%;
  animation: gradient-shift 12s ease infinite;
}
@keyframes gradient-shift {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}
.enter-system-card {
  background: var(--enter-surface);
  border-radius: 1.25rem;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
  padding: 2rem 2rem 2.25rem;
  border: 1px solid rgba(13, 148, 136, 0.15);
}
.enter-system-header {
  text-align: center;
  margin-bottom: 1.75rem;
}
.enter-system-logo {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 4rem;
  height: 4rem;
  border-radius: 1rem;
  background: linear-gradient(135deg, #0d9488, #14b8a6);
  color: white;
  margin-bottom: 1rem;
}
.enter-system-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--enter-text);
  margin: 0 0 0.25rem 0;
}
.enter-system-subtitle {
  font-size: 0.875rem;
  color: var(--enter-muted);
  margin: 0;
}
.enter-system-form :deep(.text-gray-300) {
  color: var(--enter-muted) !important;
}
.enter-system-form :deep(a) {
  color: var(--enter-primary);
}
.enter-system-form :deep(button[type="submit"]) {
  background: var(--enter-primary);
}
.enter-system-form :deep(button[type="submit"]:hover) {
  background: var(--enter-primary-hover);
}
</style>