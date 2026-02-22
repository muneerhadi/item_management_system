<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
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

//====================================================
defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section >
        <header>
            <h2 className="text-2xl font-bold text-indigo-900 mb-2">{{ $t('profile.title') }}</h2>
                <p className="text-indigo-600">
                    {{ $t('profile.description') }}
                </p>
        </header>

        <form @submit.prevent="form.patch(route('profile.update'))" class="mt-6 space-y-6" >
            <div>
                <InputLabel for="name"  :value="$t('profile.name')" class="block text-sm font-medium text-indigo-700 mb-2" />

                <TextInput
                    id="name"
                    type="text"
                    class="w-full px-4 py-3 rounded-lg border border-indigo-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-1 text-sm text-red-500" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" :value="$t('profile.email')" class="block text-sm font-medium text-indigo-700 mb-2" />

                <TextInput
                    id="email"
                    type="email"
                    class="w-full px-4 py-3 rounded-lg border border-indigo-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-1 text-sm text-red-500" :message="form.errors.email" />
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                    <p class="text-yellow-700 text-sm">
                    {{ $t('profile.unverified') }}
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="ml-1 underline text-yellow-700 hover:text-yellow-800"
                    >
                        {{ $t('profile.resend_verification') }}
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm text-green-600"
                >
                    {{ $t('profile.verification_sent') }}
                </div>
                </div>
                
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition">
                    {{ form.processing ? $t('common.saving') : $t('common.save') }}
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out duration-150"
                    enter-from-class="opacity-0 translate-x-2"
                    leave-active-class="transition ease-in-out duration-150"
                    leave-to-class="opacity-0 translate-x-2"
                >
                <p v-if="form.recentlySuccessful" class="text-sm text-green-600 flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                        </svg>
                        {{ $t('profile.saved_success') }}
                </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
