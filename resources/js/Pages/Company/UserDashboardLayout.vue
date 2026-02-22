<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
// import BackupButton from '@/components/Backup/BackupButton.vue';
import { ref, computed, onMounted, watchEffect } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

import {
  HomeIcon,
  UserIcon,
  CubeIcon,
  ArchiveBoxIcon,
  ShoppingCartIcon,
  ShoppingBagIcon,
  ChartBarIcon,
  DocumentTextIcon,
  CogIcon,
  PowerIcon,
} from '@heroicons/vue/20/solid';


const selected = ref('') // will store the selected menu item

// Update selected item on click
const selectItem = (path) => {
  selected.value = path
  localStorage.setItem('selectedNav', path)
}

onMounted(()=>{
  selected.value = localStorage.getItem('selectedNav') || ''
})

//============================ Currency and Language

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

// Fetch page props
const { props } = usePage();

// Make userRole reactive and update it with usePage properties
const userRole = ref(props.userRole);
watchEffect(() => {
  userRole.value = props.userRole; // Ensure it's updated whenever props change
});

// Define admin status based on userRole
const isAdmin = computed(() => userRole.value === 'admin');
const isSalePerson = computed(() => userRole.value === 'sale_person');
const isPurchasePerson = computed(() => userRole.value === 'purchase_person');


// Sidebar visibility
const isSidebarOpen = ref(false);

// Fetch company profile logo
const companyProfile = ref(null);
const errorMessage = ref('');

// Fetch the company profile data on component mount
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/company-profiles');
    companyProfile.value = response.data;
  } catch (error) {
    errorMessage.value = 'Failed to load company profile data.';
    console.error(error);
  }
});

// Dropdown state for reports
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
const toggleDropdown2 = () => {
  isOpen2.value = !isOpen2.value;
  if(isOpen.value === true){
    isOpen.value = false;
  }
  if(isOpen3.value === true){
    isOpen3.value = false;
  }
};
const toggleDropdown3 = () => {
  isOpen3.value = !isOpen3.value;
  if(isOpen2.value === true){
    isOpen2.value = false;
  }
  if(isOpen.value === true){
    isOpen.value = false;
  }
};

</script>

<template>
  <AuthenticatedLayout>
    <Head title="Users Dashboard" />

    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex">
      <button @click="isSidebarOpen = !isSidebarOpen" class="md:hidden p-2 hide-on-print">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>

      <aside
      
        :class="{'block': isSidebarOpen, 'hidden': !isSidebarOpen}"
        class="hide-on-print bg-cover bg-center fixed md:block w-manual bg-layout h-full overflow-y-auto bg-blue-900"
        style="background-image: url(/assets/b.jpg);"
      >
      <!-- bg-gradient-to-r from-blue-1000 to-black-1000 bg-gray-800 border-r border-gray-300 dark:border-gray-700  -->
        <div class="p-2 backdrop-blur-xl bg-black/40 h-full overflow-y-auto">
          <div class="flex items-center justify-center">
            <img
              :src="companyProfile?.logo ? `/storage/${companyProfile.logo}` : ''"
              alt="Company Logo"
              class="w-36 h-36 rounded-full shadow-lg border-2 border-gray-300"
            />
          </div>

          <nav class="mt-4">
            <!-- Links visible only to admin -->
            <Link 
              href="/userdashboard"
              @click="selectItem('/userdashboard')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 border-b flex rounded',
                selected === '/userdashboard' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
            >
              <HomeIcon class="w-6 h-6 text-white-500"/>
              <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('dashboard') }}</p>
            </Link>

            <!-- Links visible to both roles -->

            <!-- ///////////////////////////////// -->


            <div v-if="isAdmin" class="relative">
              <button
                @click="toggleDropdown2"
                class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded w-full"
              >
                <DocumentTextIcon class="w-6 h-6 text-white-500" />
                <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('add') }}</p>
                <svg
                    class="mt-1 ml-5 h-6 w-6"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"
                    />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <div
                :class="[
                  'relative w-full border-b rounded shadow-lg dropdown-transition',
                  isOpen2 ? 'dropdown-enter-active' : 'dropdown-enter'
                ]"
              >
   
              <Link 
              v-if="isAdmin" 
              href="/userdashboard/admin_users"
              @click="selectItem('/userdashboard/admin_users')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/admin_users' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
            >
              {{ t('users') }}
            </Link>

                <Link 
              v-if="isAdmin" 
              href="/userdashboard/categories"
              @click="selectItem('/userdashboard/categories')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/categories' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
                {{ t('category') }}
              </Link>
                <Link 
              v-if="isAdmin" 
              href="/userdashboard/medicine-type"
              @click="selectItem('/userdashboard/medicine-type')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/medicine-type' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
                {{ t('drug_type') }}
              </Link>
                <Link 
              v-if="isAdmin" 
              href="/userdashboard/suppliers"
              @click="selectItem('/userdashboard/suppliers')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/suppliers' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
                {{ t('suppliers') }}
              
              </Link>
              </div>
            </div>


            <!-- ////////////////////////////// -->


            <!-- Links visible to both roles -->

            <Link 
              v-if="isAdmin" 
              href="/userdashboard/products"
              @click="selectItem('/userdashboard/products')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/products' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              <CubeIcon class="w-6 h-6 text-white-500" />
              <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('products') }}</p>
              </Link>


            <Link 
              v-if="isAdmin || isPurchasePerson" 
              href="/userdashboard/purchases"
              @click="selectItem('/userdashboard/purchases')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/purchases' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              <ShoppingCartIcon class="w-6 h-6 text-white-500" />
              <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('purchases') }}</p>
              </Link>
            


            <Link 
              v-if="isAdmin || isPurchasePerson" 
              href="/userdashboard/stocks"
              @click="selectItem('/userdashboard/stocks')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/stocks' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              <ArchiveBoxIcon class="w-6 h-6 text-white-500" />
              <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('stocks') }}</p>
              </Link>

            <Link
              v-if="isAdmin || isSalePerson"
              href="/userdashboard/sales"
              @click="selectItem('/userdashboard/sales')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/sales' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              <ShoppingBagIcon class="w-6 h-6 text-white-500" />
              <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('sales') }}</p>
              </Link>

            <!-- Reports Dropdown -->
            <div class="relative" v-if="isAdmin || isSalePerson">
              <button
                @click="toggleDropdown"
                class="block p-2 text-white flex hover:bg-gray-300 hover:text-black rounded w-full"
              >
                <DocumentTextIcon class="w-6 h-6 text-white-500" />
                <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('sale_reports') }}</p>
                <svg
                    class="mt-1 h-6 w-6"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"
                    />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <div
                :class="[
                  'relative w-full border-b rounded shadow-lg dropdown-transition',
                  isOpen ? 'dropdown-enter-active' : 'dropdown-enter'
                ]"
              >


                <Link 
                  href="/userdashboard/today-reports"
                  @click="selectItem('/userdashboard/today-reports')"
                  preserve-scroll
                  preserve-state
                  :class="[
                    'block p-2 flex rounded',
                    selected === '/userdashboard/today-reports' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
              {{ t('today_reports') }}
              </Link>

                <Link 
                v-if="isAdmin"
              href="/userdashboard/basic-reports"
              @click="selectItem('/userdashboard/basic-reports')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/basic-reports' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              {{ t('basic_reports') }}
              </Link>

                <Link 
                v-if="isAdmin"
              href="/userdashboard/advanced-reports"
              @click="selectItem('/userdashboard/advanced-reports')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/advanced-reports' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              {{ t('adv_reports') }}
              </Link>
              </div>
            </div>

            <!-- //////////////// Reversal sales -->

            <div class="relative" v-if="isAdmin || isSalePerson">
              <button
                @click="toggleDropdown3"
                class="block p-2 whitespace-nowrap text-white flex hover:bg-gray-300 hover:text-black rounded w-full"
              >
                <DocumentTextIcon class="w-6 h-6 text-white-500" />
                <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('sale_reversals') }}</p>
                <svg
                    class="mt-2 h-5 w-5"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"
                    />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <div
                :class="[
                  'relative w-full border-b rounded shadow-lg dropdown-transition',
                  isOpen3 ? 'dropdown-enter-active' : 'dropdown-enter'
                ]"
              >

                <Link 
                v-if="isSalePerson"
              href="/userdashboard/reverse-sales"
              @click="selectItem('/userdashboard/reverse-sales')"
              preserve-scroll
              preserve-state
              :class="[
                'block p-2 flex rounded',
                selected === '/userdashboard/reverse-sales' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
              ]"
              >
              {{ t('add_reversals') }}
              </Link>


                <Link 
                  v-if="isSalePerson"
                  href="/userdashboard/reversal-logs"
                  @click="selectItem('/userdashboard/reversal-logs')"
                  preserve-scroll
                  preserve-state
                  :class="[
                    'block p-2 flex rounded',
                    selected === '/userdashboard/reversal-logs' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
                  {{ t('reversal_logs') }}
              </Link>

                <Link 
                  v-if="isAdmin"
                  href="/userdashboard/reversal-action"
                  @click="selectItem('/userdashboard/reversal-action')"
                  preserve-scroll
                  preserve-state
                  :class="[
                   'block p-2 flex rounded',
                    selected === '/userdashboard/reversal-action' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
                  {{ t('reversal_action') }}
              </Link>

                <Link 
                  v-if="isAdmin"
                  href="/userdashboard/approved-reversals"
                  @click="selectItem('/userdashboard/approved-reversals')"
                  preserve-scroll
                  preserve-state
                  :class="[
                    'block p-2 flex rounded',
                    selected === '/userdashboard/approved-reversals' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
                  {{ t('approved_reversal') }}
              </Link>
              </div>
            </div>

            <!-- /////////// end of sale reversal -->


            <Link 
                  v-if="isAdmin"
                  href="/userdashboard/expense"
                  @click="selectItem('/userdashboard/expense')"
                  preserve-scroll
                  preserve-state
                  :class="[
                    'block p-2 flex rounded',
                    selected === '/userdashboard/expense' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
                  <ChartBarIcon class="w-6 h-6 text-white-500" />
                  <p :class="locale === 'en' ? 'ml-3' : 'mr-3'" class="mt-1">{{ t('expense') }}</p>
              </Link>


              <Link 
                  v-if="isAdmin"
                  href="/userdashboard/view-profile"
                  @click="selectItem('/userdashboard/view-profile')"
                  preserve-scroll
                  preserve-state
                  :class="[
                    'block p-2 flex rounded',
                    selected === '/userdashboard/view-profile' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
                  <UserIcon class="w-6 h-6 text-white-500" />
                  <p :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ t('company_profile') }}</p>
              </Link>

            <Link 
                  v-if="isSalePerson || isPurchasePerson"
                  href="/userdashboard/user-profile"
                  @click="selectItem('/userdashboard/user-profile')"
                  preserve-scroll
                  preserve-state
                  :class="[
                    'block p-2 flex rounded',
                    selected === '/userdashboard/user-profile' ? 'bg-gray-200 text-black' : 'text-white hover:bg-gray-300 hover:text-black'
                  ]"
                  >
                  <UserIcon class="w-6 h-6 text-white-500" />
                  <p :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ t('user_profile') }}</p>
              </Link>

            <Link :href="route('logout')" method="post" class="block p-2 mb-20 border-t text-white flex hover:bg-red-600 hover:text-white rounded">
              <PowerIcon class="w-6 h-6 text-white-500" />
              <p :class="locale === 'en' ? 'ml-3' : 'mr-3'">{{ t('auth_logout') }}</p>
            </Link>
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main id="printableTable" :class="locale === 'en' ? 'ml-48 pl-6 pr-3' : 'mr-48 pl-2 pr-9'" :dir="locale === 'en' ? 'ltr' : 'rtl'" :style="locale === 'en' ? {right: '0'} : {left: '0'}" class="flex-1 py-3 mt-16">
        <slot />
      </main>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
@media print {
  body * {
    visibility: hidden;
  }
  #printableTable, #printableTable * {
    visibility: visible;
  }
  #printableTable {
    position: absolute;
    top: 0;
    width: 100%;
  }
  .hide-on-print {
    display: none !important;
  }
}


.bg-layout{
    /* background: rgb(27, 1, 43); */
    z-index: 3;

}

.w-manual{
  width: 209px;
}



/* Dropdown transition base */
.dropdown-transition {
  transition: all 0.3s ease-in-out;
  transform-origin: top;
  overflow: hidden;
}

/* Start (collapsed) */
.dropdown-enter {
  opacity: 0;
  transform: scaleY(0);
  max-height: 0;
}

/* End (expanded) */
.dropdown-enter-active {
  opacity: 1;
  transform: scaleY(1);
  max-height: 500px; /* Adjust as needed */
}
</style>



