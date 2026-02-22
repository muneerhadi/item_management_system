<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm , usePage} from '@inertiajs/vue3';
import { ref, computed, onMounted, watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';

const {props} = usePage();
const userRole = computed(() => usePage().props.userRole);
const isSystemAdmin = computed(() => userRole.value === 'system_admin');

const form = useForm({
    name: '',
    email: '',
    password: '',
    role:'',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

//========================

const settings = ref({
  currency: '',
  language: '',
  stock_amount_status: '',
});
const { t, locale } = useI18n();

// Fetch system settings on mount
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/system-settings');
    if (response.data) {
      settings.value = response.data;
      locale.value = settings.value.language;
      stock_amount_status.value = settings.value.stock_amount_status;
    }
  } catch (error) {
    errorMessage.value = 'Failed to load system settings.';
    console.error(error);
  }
});

</script>

<template>
    <GuestLayout>
        <Head :title="t('register')" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" :value="t('name')" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" :value="t('email')" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" :value="t('password')" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel for="password_confirmation" :value="t('confirm_password')" />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div v-if="!isSystemAdmin" class="mt-4">
                <InputLabel for="role" :value="t('role')" />
                <select
                    id="role"
                    v-model="form.role"
                    required
                    class="form-select mt-1 border-0 bg-gray-800 text-white rounded-lg block w-full"
                >
                    <option disabled value="">{{ t('select_role') }}</option>
                    <option value="sale_person">{{ t('sale_person') }}</option>
                    <option value="purchase_person">{{ t('purchase_person') }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.role" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <Link
                    :href="route('login')"
                    class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                >
                    {{ t('already_registered') }}
                </Link>

                <PrimaryButton class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    {{ t('register') }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
