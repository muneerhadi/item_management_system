<script setup>
import DashboardLayout from '@/Pages/SystemAdmin/DashboardLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import {
  ChevronLeftIcon, ChevronRightIcon,
  MagnifyingGlassIcon, ArrowDownIcon, UserIcon
} from '@heroicons/vue/20/solid';


// Props from Inertia

// defineOptions({
//   layout: DashboardLayout,
// });

const props = defineProps({
  profiles: Array,
});


const companyProfile = ref(props.profiles);
const searchQuery = ref('');
const currentPage = ref(1);
const rowsPerPage = 8;

const filteredProfiles = computed(() => {
  if (!searchQuery.value) return companyProfile.value;
  const query = searchQuery.value.toLowerCase();
  return companyProfile.value.filter(user =>
    user.name?.toLowerCase().includes(query) ||
    user.address?.toLowerCase().includes(query)
  );
});

const totalPages = computed(() =>
  Math.ceil(filteredProfiles.value.length / rowsPerPage)
);

const paginatedProfiles = computed(() => {
  const start = (currentPage.value - 1) * rowsPerPage;
  return filteredProfiles.value.slice(start, start + rowsPerPage);
});

const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
  }
};


//===================================================================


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
  <DashboardLayout>
    <Head :title="$t('profiles')" />
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 p-1 pt-0 overflow-auto">
      <div class="p-1 text-center rounded-md mb-2">
        <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
          <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
            <h1 class="text-2xl font-semibold text-gray-800">{{ $t('company_profiles') }}</h1>
            <h4 style="font-weight: bold; color: blueviolet;">{{ $t('dashboard') }} > {{ $t('company_profiles') }}</h4>
          </div>

          <div class="w-full lg:w-96 relative">
            <input
              v-model="searchQuery"
              type="text"
              :placeholder="$t('search_company_placeholder')"
              class="border border-blue-500 rounded-lg px-10 py-2 w-full"
            />
            <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
            <ArrowDownIcon class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
          </div>
        </div>
      </div>

      <div class="border border-gray-300 rounded-lg">
        <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
          <table class="min-w-full bg-white border-collapse">
            <thead class="uppercase text-sm">
              <tr class="bg-gray-200" :class="locale === 'en' ? 'text-left' : 'text-right'">
                <th class="px-4 border-b border-gray-300">#</th>
                <th class="px-4 border-b border-gray-300">{{ $t('logo') }}</th>
                <th class="px-4 border-b border-gray-300">{{ $t('company_name') }}</th>
                <th class="px-4 border-b border-gray-300">{{ $t('email') }}</th>
                <th class="px-4 border-b border-gray-300">{{ $t('address') }}</th>
                <th class="px-4 border-b border-gray-300">{{ $t('phone_number') }}</th>
                <th class="px-4 border-b border-gray-300">{{ $t('website') }}</th>
                <th class="px-4 border-b border-gray-300">{{ $t('about') }}</th>
              </tr>
            </thead>

            <tbody>
              <tr v-if="paginatedProfiles.length > 0" v-for="(user, index) in paginatedProfiles" :key="user.id" class="hover:bg-gray-100 text-sm" :class="locale === 'en' ? 'text-left' : 'text-right'">
                <td class="py-1 px-4 border-b border-gray-300">{{ (currentPage - 1) * rowsPerPage + index + 1 }}</td>
                <td class="py-1 px-4 border-b border-gray-300">
                  <img v-if="user.logo" :src="'/storage/' + user.logo" alt="User Image" class="w-12 h-12 object-cover rounded-full">
                  <div v-else class="w-11 h-11 object-cover rounded-full">
                    <UserIcon />
                  </div>
                </td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.name }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.email }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.address }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.phone_number }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.website }}</td>
                <td class="py-1 px-4 border-b border-gray-300">{{ user.about ? user.about.slice(0, 30) + '...' : user.about }}</td>
              </tr>
            </tbody>
          </table>

          <div class="text-center" v-if="!loading && filteredProfiles.length === 0">
            <h1 class="text-xl font-bold text-center p-4">{{ $t('no_company') }}</h1>
          </div>
        </div>

        <div class="mt-4 flex justify-center space-x-2 hide-on-print" :class="locale === 'fa' ? 'space-x-reverse' : ''">
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400"
          >
            <ChevronRightIcon v-if="locale === 'fa'" class="h-5 w-5 text-gray-700" />
            <ChevronLeftIcon v-else class="h-5 w-5 text-gray-700" />
          </button>

          <span>{{ $t('page') }} {{ currentPage }} {{ $t('of') }} {{ totalPages }}</span>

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
    </DashboardLayout>
</template>