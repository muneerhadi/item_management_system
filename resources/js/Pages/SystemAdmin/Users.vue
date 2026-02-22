<script setup>
import DashboardLayout from '@/Pages/SystemAdmin/DashboardLayout.vue';
import { Head, useForm, router, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { useToast } from 'vue-toastification';
import { useI18n } from 'vue-i18n';
import { PencilIcon, TrashIcon, MagnifyingGlassIcon } from '@heroicons/vue/20/solid';

defineOptions({
  layout: DashboardLayout,
});

const props = defineProps({
  companies: Array,
  success: String,
  error: String,
  userRole: String,
});

const toast = useToast();
if (props.success) toast.success(props.success);
if (props.error) toast.error(props.error);

const { t, locale } = useI18n();
const searchQuery = ref('');
const isEditModalOpen = ref(false);
const isDeleteModalOpen = ref(false);
const selectedCompany = ref(useForm({
  id: null,
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  is_locked: 0,
}));
const companyIdToDelete = ref(null);

// Filtered list
const filteredCompanies = computed(() => {
  if (!searchQuery.value) return props.companies;
  const q = searchQuery.value.toLowerCase();
  return props.companies.filter(c =>
    c.name.toLowerCase().includes(q) ||
    c.email.toLowerCase().includes(q)
  );
});

// Open & populate the edit form
function openUpdateModal(company) {
  selectedCompany.value = useForm({
    id: company.id,
    name: company.name,
    email: company.email,
    password: '',
    password_confirmation: '',
    is_locked: company.is_locked ? 1 : 0,
  });
  isEditModalOpen.value = true;
}

// Always reset & close
function closeEditModal() {
  selectedCompany.value.reset();
  isEditModalOpen.value = false;
}

// Submit via Inertia
function submitUpdate() {
  selectedCompany.value.put(
    `/companies/${selectedCompany.value.id}`,
    {
      onSuccess: () => closeEditModal(),
    }
  );
  selectedCompany.value.put(
    route('companies.update', selectedCompany.value.id),
    {
      onSuccess: () => {
        toast.success(t('company_updated'));
        closeEditModal();
      },
      onError: (errors) => {
        toast.error(t('validation_failed'));
      },
    }
  );
};

// Delete logic unchanged…
function openDeleteModal(id) {
  companyIdToDelete.value = id;
  isDeleteModalOpen.value = true;
}
function closeDeleteModal() {
  companyIdToDelete.value = null;
  isDeleteModalOpen.value = false;
}
function confirmDelete() {
  router.delete(`/companies/${companyIdToDelete.value}`, {
    onSuccess: () => closeDeleteModal(),
  });
}

// Load system settings (optional)
const settings = ref({ currency: '', language: '' });
onMounted(async () => {
  try {
    const { data } = await axios.get('/api/system-settings');
    settings.value = data;
    locale.value = data.language;
  } catch (e) {
    console.error('Could not load system settings', e);
  }
});
</script>

<template>
    <Head :title="$t('manage_companies')" />

    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="p-6 space-y-6">
      <!-- Header Section -->
      <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">{{ $t('company_management') }}</h1>
        <Link href="/register" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-5 py-2 rounded-xl hover:shadow-lg transition">
           {{ $t('new_company') }}
        </Link>
      </div>

      <!-- Search -->
      <div class="relative">
        <input
          v-model="searchQuery"
          type="text"
          :placeholder="$t('search_placeholder')"
          class="w-full px-4 py-2 border border-gray-300 rounded-full shadow-sm focus:ring-purple-400 focus:border-purple-400"
        />
        <MagnifyingGlassIcon class="h-5 w-5 absolute right-3 top-2.5 text-gray-400" />
      </div>

      <!-- Table -->
      <div class="bg-white shadow-xl rounded-xl overflow-x-auto">
        <table class="min-w-full text-sm text-gray-700">
          <thead 
          :class="locale === 'en' ? 'text-left' : 'text-right'"
          class="bg-gradient-to-r from-purple-100 to-pink-100 text-gray-600 uppercase text-xs font-semibold">
            <tr>
              <th class="px-6 py-4">{{ $t('name') }}</th>
              <th class="px-6 py-4">{{ $t('email') }}</th>
              <th class="px-6 py-4">{{ $t('lock') }}</th>
              <th class="px-6 py-4">{{ $t('actions') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="company in filteredCompanies" :key="company.id" class="border-t hover:bg-gray-50">
              <td class="px-6 py-4">{{ company.name }}</td>
              <td class="px-6 py-4">{{ company.email }}</td>
              <td class="px-6 py-4">{{ company.is_locked }}</td>
              <td class="px-6 py-4">
                <button @click="openUpdateModal(company)" class="text-blue-600 hover:text-blue-800 transition">
                  <PencilIcon class="w-5 h-5 inline" />
                </button>
                <button @click="openDeleteModal(company.id)" class="text-red-600 hover:text-red-800 transition">
                  <TrashIcon class="w-5 h-5 inline" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  <!-- Edit Modal -->
  <transition name="fade">
    <div
      v-if="isEditModalOpen"
      class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      :dir="locale === 'fa' || locale === 'pa' ? 'rtl' : 'ltr'"
    >
      <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">{{ t('update_company') }}</h2>

        <form
          :key="selectedCompany.id"
          @submit.prevent="submitUpdate"
          class="space-y-4"
        >
          <div>
            <label class="block text-gray-700 font-semibold mb-1">
              {{ t('name') }}
            </label>
            <input
              v-model="selectedCompany.name"
              name="name"
              type="text"
              class="w-full px-4 py-2 border rounded-lg"
              required
            />
            <div v-if="selectedCompany.errors.name" class="text-red-600 text-sm">
              {{ selectedCompany.errors.name }}
            </div>
          </div>

          <div>
            <label class="block text-gray-700 font-semibold mb-1">
              {{ t('email') }}
            </label>
            <input
              v-model="selectedCompany.email"
              name="email"
              type="email"
              class="w-full px-4 py-2 border rounded-lg"
              required
            />
            <div v-if="selectedCompany.errors.email" class="text-red-600 text-sm">
              {{ selectedCompany.errors.email }}
            </div>
          </div>

          <div>
            <label class="block text-gray-700 font-semibold mb-1">
              {{ t('new_password') }}
            </label>
            <input
              v-model="selectedCompany.password"
              name="password"
              class="w-full px-4 py-2 border rounded-lg"
            />
          </div>

          <div>
            <label class="block text-gray-700 font-semibold mb-1">
              {{ t('confirm_password') }}
            </label>
            <input
              v-model="selectedCompany.password_confirmation"
              name="password_confirmation"
              class="w-full px-4 py-2 border rounded-lg"
            />
            <div v-if="selectedCompany.errors.password_confirmation" class="text-red-600 text-sm">
              {{ selectedCompany.errors.password_confirmation }}
            </div>
          </div>

          <div>
            <label class="block text-gray-700 font-semibold mb-1">
              {{ t('status') }}
            </label>
            <select
              v-model.number="selectedCompany.is_locked"
              name="is_locked"
              class="border border-blue-500 text-gray-700 rounded-lg px-3 py-2 w-full"
            >
              <option :value="1">{{ t('lock') }}</option>
              <option :value="0">{{ t('unlock') }}</option>
            </select>
          </div>

          <div class="flex justify-end space-x-4" :class="locale === 'fa' || locale === 'ps' ? 'space-x-reverse' : ''">
            <button
              type="button"
              @click="closeEditModal"
              class="px-4 mx-1 py-2 bg-gray-300 rounded hover:bg-gray-400"
            >
              {{ t('cancel') }}
            </button>
            <button
              type="submit"
              class="px-4 mx-1 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
            >
              {{ t('update') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </transition>

    <!-- Delete Modal -->
    <transition name="fade">
      <div v-if="isDeleteModalOpen" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30">
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h2 class="text-xl font-bold mb-4">{{ $t('confirm_delete') }}</h2>
          <p>{{ $t('delete_confirmation') }}</p>
          <div class="mt-4 flex justify-end space-x-4" :class="locale === 'fa' ? 'space-x-reverse' : ''">
            <button @click="confirmDelete" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">{{ $t('yes') }}</button>
            <button @click="closeDeleteModal" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">{{ $t('no') }}</button>
          </div>
        </div>
      </div>
    </transition>
</template>