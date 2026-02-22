<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import AlertBox from '@/Components/AlertBox.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';

defineProps({
    canResetPassword: {
        type: Boolean,
        required: true,
    },
    resetPasswordUrl: {
        type: String,
        required: false, // Make it optional if not always needed
    },
    status: {
        type: String,
    },
    loginError: String
});


const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        // preserveScroll: true,
        // preserveState: true,
        onFinish: () => form.reset('password'),
    });
};

const errors = usePage().props.errors;

//=================
const settings = ref({
  currency: '',
  language: '',
  stock_amount_status: '',
});
const { t, locale } = useI18n();

// Fetch system settings on mount (relative URL for deployment)
onMounted(async () => {
  try {
    const base = window.location.origin;
    const response = await axios.get(`${base}/api/system-settings`);
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
    }
  } catch (error) {
    console.error('Failed to load system settings.', error);
  }
});
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
            {{ status }}
        </div>

        <AlertBox v-if="loginError" :message="loginError" type="error" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" :value="t('email')" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />
            </div>

            <div class="mt-4">
                <InputLabel for="password" :value="t('password')" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />
            </div>

                <InputError class="mt-3" :message="form.errors.email" />

            <!-- Role Selection Field -->
            

            <div class="block mt-4">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm text-gray-300">{{ t('remember_me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                <Link
                    v-if="canResetPassword"
                    :href="resetPasswordUrl"
                    class="underline text-sm text-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                    {{ t('forgot_password') }}
                </Link>


                <PrimaryButton class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ t('login') }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
