<script setup>
import DashboardLayout from '@/Pages/SystemAdmin/DashboardLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, watch, computed, onMounted } from 'vue';
import {
  ChevronLeftIcon,
  ChevronRightIcon,
  MagnifyingGlassIcon,
  ArrowDownIcon,
  UserIcon
} from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';

defineOptions({
  layout: DashboardLayout,
});

const props = defineProps({
  companyUsers: Array,
  companies: Array
}, ['userRole']);


const allUsers = ref(props.companyUsers);
const companies = ref(props.companies);
const selectedCompanyId = ref('');
const searchQuery = ref('');
const currentPage = ref(1);
const rowsPerPage = 8;

// Filter by search and selected company
const filteredUsers = computed(() => {
  let users = allUsers.value;

  if (selectedCompanyId.value) {
    users = users.filter(user => user.company_id == selectedCompanyId.value);
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase();
    users = users.filter(user =>
      user.name.toLowerCase().includes(q) ||
      user.email.toLowerCase().includes(q) ||
      (user.company?.name || '').toLowerCase().includes(q)
    );
  }

  return users;
});

const totalPages = computed(() =>
  Math.max(1, Math.ceil(filteredUsers.value.length / rowsPerPage))
);

const paginatedUsers = computed(() => {
  const start = (currentPage.value - 1) * rowsPerPage;
  return filteredUsers.value.slice(start, start + rowsPerPage);
});

watch([filteredUsers, selectedCompanyId], () => {
  currentPage.value = 1;
});


//=================================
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
    <Head title="Company Users" />
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 p-1 pt-0 overflow-auto">
      <div class="p-1 text-center rounded-md mb-2">
        <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
          <!-- Heading Section -->
          <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
            <h1 class="text-2xl font-semibold text-gray-800">{{ t('company_users') }}</h1>
            <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard') }} &gt; {{ t('company_users') }}</h4>
          </div>

          <!-- Search Input -->
          <div class="w-full lg:w-96 relative">
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="t('search_placeholder')"
              class="border border-blue-500 rounded-lg px-10 py-2 w-full"
              :class="locale === 'fa' ? 'pr-10 pl-3' : 'pl-10 pr-3'"
            />
            <MagnifyingGlassIcon :class="`absolute w-5 h-5 text-blue-500 ${locale === 'fa' ? 'right-3' : 'left-3'} top-1/2 transform -translate-y-1/2`" />
            <ArrowDownIcon :class="`absolute w-5 h-5 text-blue-500 ${locale === 'fa' ? 'left-3' : 'right-3'} top-1/2 transform -translate-y-1/2`" />
          </div>

          <!-- Company Dropdown Filter -->
          <div class="w-full lg:w-64">
            <select
              v-model="selectedCompanyId"
              class="border border-blue-500 text-gray-700 rounded-lg px-3 py-2 w-full"
            >
              <option value="">{{ t('all_companies') }}</option>
              <option
                v-for="company in companies"
                :key="company.id"
                :value="company.id"
              >
                {{ company.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <div class="border border-gray-300 rounded-lg">
        <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
          <div v-if="loading" class="text-center py-4 text-gray-600">
            <span>{{ t('loading') }}</span>
          </div>

          <table v-else class="min-w-full bg-white border-collapse">
            <thead class="text-sm uppercase" :class="locale === 'en' ? 'text-left' : 'text-right'">
              <tr class="bg-gray-200">
                <th class="px-4 border-b border-gray-300">#</th>
                <th class="px-4 border-b border-gray-300">{{ t('profile_image') }}</th>
                <th class="px-4 border-b border-gray-300">{{ t('user_name') }}</th>
                <th class="px-4 border-b border-gray-300">{{ t('email') }}</th>
                <th class="px-4 border-b border-gray-300">{{ t('address') }}</th>
                <th class="px-4 border-b border-gray-300">{{ t('phone_number') }}</th>
                <th class="px-4 border-b border-gray-300">{{ t('company_name') }}</th>
                <th class="px-4 border-b border-gray-300">{{ t('last_seen') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(user, index) in paginatedUsers"
                :key="user.id"
                class="hover:bg-gray-100 text-sm"
                :class="locale === 'en' ? 'text-left' : 'text-right'"
              >
                <td class="py-1 px-4 border-b border-gray-300">
                  {{ (currentPage - 1) * rowsPerPage + index + 1 }}
                </td>
                <td class="py-1 px-4 flex items-center justify-center border-b border-gray-300">
                  <img
                    v-if="user.profile_image"
                    :src="'/storage/' + user.profile_image"
                    :alt="t('user_image')"
                    class="w-12 h-12 object-cover rounded-full"
                  />
                  <div v-else class="w-11 h-11 object-cover rounded-full">
                    <UserIcon />
                  </div>
                </td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.name }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.email }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.address || t('no_address') }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.phone_number || t('no_phone') }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.company.name }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.last_seen || t('never') }}</td>
              </tr>
              <tr v-if="!loading && filteredUsers.length === 0">
                <td colspan="8" class="py-4 text-center text-gray-500">
                  {{ t('no_users_found') }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Controls -->
        <div class="mt-4 flex justify-center space-x-2 hide-on-print">
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400"
          >
            <ChevronRightIcon v-if="locale === 'fa'" class="h-5 w-5 text-gray-700" />
            <ChevronLeftIcon v-else class="h-5 w-5 text-gray-700" />
          </button>

          <span>{{ t('page') }} {{ currentPage }} {{ t('of') }} {{ totalPages }}</span>

          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400"
          >
            <ChevronLeftIcon v-if="locale === 'fa'" class="h-5 w-5 text-gray-700" />
            <ChevronRightIcon v-else class="h-5 w-5 text-gray-700" />
          </button>
        </div>
      </div>
    </div>
</template>
