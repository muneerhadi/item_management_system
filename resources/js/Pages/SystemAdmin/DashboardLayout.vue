<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted, watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';

import {
  HomeIcon,
  UserIcon,
  CogIcon,
  PowerIcon,
  BuildingOfficeIcon,
  DocumentTextIcon,
  DocumentChartBarIcon,
  BuildingOffice2Icon,
  ClockIcon,
  ClipboardDocumentCheckIcon,
  UserGroupIcon,
  UserCircleIcon,
 
} from '@heroicons/vue/20/solid';

const isSidebarOpen = ref(false);

defineProps({
    canRegister: {
        type: Boolean,
    },
    isSystemAdmin: {
        type: Boolean,
        default: true,
    }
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


//================  Dropdown
const isOpen = ref(false);
const isOpen2 = ref(false);
const isOpen3 = ref(false);

const toggleDropdown = () => {
  isOpen.value = !isOpen.value;
  if(isOpen2.value === true){
    isOpen2.value = false;
  }
  if(isOpen3.value === true){
    isOpen3.value = false;
  }
};
const closeDropdown = () => {
  isOpen.value = false;
};
</script>

<template>
    <AuthenticatedLayout :isSystemAdmin="isSystemAdmin">
        <Head :title="$t('dashboard_layout')" />
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex h-screen">
            <!-- Toggle Button -->
            <button @click="isSidebarOpen = !isSidebarOpen" class="md:hidden p-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <!-- Left Sidebar -->
            <aside
                :class="{'block': isSidebarOpen, 'hidden': !isSidebarOpen}"
                class="fixed md:block bg-cover bg-center w-manual bg-layout h-full overflow-y-auto"
                style="background-image: url(/assets/b.jpg);"
            >
                <div class="p-2 backdrop-blur-xl bg-black/40 h-full">
                    <img src="@/assets/pro2.png" alt="Logo" class="w-36 h-36 rounded-full shadow-lg border-2 border-gray-300 mx-auto"/>
                    <nav class="mt-4">
                        <Link href="/dashboard" preserve-scroll preserve-state class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded border-b">
                            <HomeIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('dashboard') }}</p>
                        </Link>
                        <Link href="/companies" preserve-scroll preserve-state class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded">
                            <BuildingOfficeIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('companies') }}</p>
                        </Link>
                        <Link href="/company-profiles" preserve-scroll preserve-state class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded">
                            <UserIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('company_profiles') }}</p>
                        </Link>
                        <Link href="/system-company-users" preserve-scroll preserve-state class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded">
                            <UserGroupIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('company_users') }}</p>
                        </Link>

                        <!-- Reports Dropdown -->
                        <Link
                            href="/system-admin/reports"
                            @click="selectItem('/system-admin/reports')"
                            preserve-scroll 
                            preserve-state
                            :class="[
                                'block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded',
                            ]"
                        >
                         <DocumentChartBarIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('data_reports') }}</p>
                        </Link>
                        <Link
                            :href="route('system-admin.top-companies')"
                            @click="selectItem('/system-admin/top-companies')"
                            preserve-scroll 
                            preserve-state
                            :class="[
                                'block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded',
                            ]"
                            >
                            <BuildingOffice2Icon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('top_companies') }}</p>
                        </Link>

                        <Link :href="route('profile.edit')" preserve-scroll preserve-state class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded">
                            <UserCircleIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('profile_layout') }}</p>
                        </Link>
                        <Link :href="route('logout')" method="post" class="block p-2 text-white flex hover:bg-red-700 hover:text-white rounded border-t">
                            <PowerIcon class="w-6 h-6 text-white-500" />
                            <p class="mt-1" :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ $t('logout') }}</p>
                        </Link>
                    </nav>
                </div>
            </aside>
            <!-- Main Content -->
            <main  :class="locale === 'en' ? 'ml-48 pl-6 pr-3' : 'mr-48 pl-2 pr-9'" :dir="locale === 'fa' ? 'rtl' : 'ltr'" :style="locale === 'en' ? {right: '0'} : {left: '0'}" class="flex-1 py-3 mt-16">
                <slot />
            </main>
        </div>
    </AuthenticatedLayout>
</template>


<style scoped>

.bg-layout{
    background: rgb(27, 1, 43);
    z-index: 3;
}

.w-manual{
    width: 209px;
}
</style>