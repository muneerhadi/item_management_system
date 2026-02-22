<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, usePage } from '@inertiajs/vue3';
import UserDashboardLayout from '../Company/UserDashboardLayout.vue';
import DashboardLayout from '../SystemAdmin/DashboardLayout.vue';
import { ref, computed, onMounted, watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';


const userRole = computed(() => usePage().props.userRole);
const isSystemAdmin = computed(() => userRole.value === 'system_admin');
const isCompany = computed(() => userRole.value === 'admin' || userRole.value === 'sale_person' || userRole.value === 'purchase_person');
defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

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
</script>

<template>
    <Head title="Profile" />

    <DashboardLayout v-if="isSystemAdmin">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $t('profile') }}</h2>
        </template>

        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-blue-500">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-blue-500">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </DashboardLayout>

    <UserDashboardLayout v-if="isCompany">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $t('profile') }}</h2>
        </template>

        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-blue-500">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-blue-500">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="p-6 bg-white rounded-xl shadow-lg border-l-4 border-blue-500">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </UserDashboardLayout>
</template>
