<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { ref, computed, onMounted, watchEffect } from 'vue';

//=======================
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

//===============================================
const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header className="mb-8">
                <h2 className="text-2xl font-bold text-blue-900 mb-2">{{ $t('password_update.title') }}</h2>
                <p className="text-blue-600">
                    {{ $t('password_update.description') }}
                </p>
            </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <div>
                <InputLabel for="current_password" :value="$t('password_update.current')" class="block text-sm font-medium text-indigo-700 mb-2" />

                <TextInput
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="w-full px-4 py-3 rounded-lg border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    autocomplete="current-password"
                />

                <InputError :message="form.errors.current_password" class="mt-1 text-sm text-red-500" />
            </div>

            <div>
                <InputLabel for="password" :value="$t('password_update.new')" class="block text-sm font-medium text-indigo-700 mb-2" />

                <TextInput
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="w-full px-4 py-3 rounded-lg border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    autocomplete="new-password"
                />

                <InputError :message="form.errors.password" class="mt-1 text-sm text-red-500" />
            </div>

            <div>
                <InputLabel for="password_confirmation" :value="$t('password_update.confirm')" class="block text-sm font-medium text-indigo-700 mb-2" />

                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="w-full px-4 py-3 rounded-lg border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    autocomplete="new-password"
                />

                <InputError :message="form.errors.password_confirmation" class="mt-1 text-sm text-red-500" />
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition">
                    {{ form.processing ? $t('common.updating') : $t('common.update') }}
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out duration-150"
                    enter-from-class="opacity-0 translate-x-2"
                    leave-active-class="transition ease-in-out duration-150"
                    leave-to-class="opacity-0 translate-x-2"
                >
                <p v-if="form.recentlySuccessful" className="text-sm text-green-600 flex items-center">
                    <svg className="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                    </svg>
                    {{ $t('password_update.updated') }}
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
