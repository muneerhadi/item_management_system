<script setup>
import { ref, onMounted, watch } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLongRightIcon, ArrowLongLeftIcon } from '@heroicons/vue/20/solid';
import axios from 'axios';
import { useI18n } from 'vue-i18n';
const { t } = useI18n({useScope: 'global'});
import i18n from '@/i18n'; // Adjust the path as necessary
// Import Swiper and necessary modules for Vue
import { Swiper, SwiperSlide } from "swiper/vue";
import { Navigation, Autoplay } from "swiper/modules";
import "swiper/swiper-bundle.css";
const swiperKey = ref(0);



const motivationalTexts = [
  'motivation.connectingPatients',
  'motivation.revolutionizingDelivery',
  'motivation.healthMission',
  'motivation.healthPriority',
  'motivation.innovatingCare',
  'motivation.trustedHealthcare',
  'motivation.futureOfPharmacy',
  'motivation.qualityMedicines',
  'motivation.safeHealing',
  'motivation.empoweringPharmacies',
]

const currentTextIndex = ref(0)
const currentSentence = ref("")
let typingInterval = null
let isDeleting = false

function typeSentence(key, index = 0) {
  clearInterval(typingInterval)
  const text = t(key) // Translate the sentence using i18n

  typingInterval = setInterval(() => {
    if (!isDeleting) {
      if (index < text.length) {
        currentSentence.value += text[index]
        index++
      } else {
        clearInterval(typingInterval)
        setTimeout(() => {
          isDeleting = true
          typeSentence(key, text.length - 1)
        }, 2000)
      }
    } else {
      if (index >= 0) {
        currentSentence.value = text.slice(0, index)
        index--
      } else {
        clearInterval(typingInterval)
        isDeleting = false
        currentTextIndex.value = (currentTextIndex.value + 1) % motivationalTexts.length
        typeSentence(motivationalTexts[currentTextIndex.value])
      }
    }
  }, 60)
}

onMounted(() => {
  typeSentence(motivationalTexts[currentTextIndex.value])
})




const { locale } = useI18n();
const selectedLanguage = ref(locale.value);

watch(locale, ()=> {
  swiperKey.value++
});

const changeLanguage = () => {
  locale.value = selectedLanguage.value;
  localStorage.setItem('language', selectedLanguage.value); // or sessionStorage
};

onMounted(() => {
  const savedLanguage = localStorage.getItem('language'); // or sessionStorage
  if (savedLanguage) {
    selectedLanguage.value = savedLanguage;
    locale.value = savedLanguage;
  }
});




// Define reactive variables for modal and company data
const isModalOpen = ref(false); // Controls modal visibility
const isModalOpen2 = ref(false); // Controls modal visibility
const modalCompany = ref(null); // Holds the selected company's data
const modalItem = ref(null); // Holds the selected item's data
const companyProfile = ref([]); // Array to hold fetched company profiles
const Items = ref([]); // Array to hold fetched items
const errorMessage = ref(''); // For error handling in case of API failure
const showLinks = ref(false);
const searchQuery = ref('');

// Function to fetch company profile data
onMounted(async () => {
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/top-company');
    companyProfile.value = response.data;
    console.log(companyProfile.value);
  } catch (error) {
    errorMessage.value = 'Failed to load company profile data.';
    console.error(error);
  }
});


const fetchItems = async () => {
  try {
    const response = await axios.get('/api/search-item', {
        params: { search: searchQuery.value }
    });
    Items.value = response.data;
  } catch (error) {
    errorMessage.value = 'Failed to load items.';
    console.error(error);
  }
};




// Function to open the modal with selected company data
const openModal = (company) => {
  modalCompany.value = company; // Set the selected company
  isModalOpen.value = true; // Open the modal
};

// Function to close the modal
const closeModal = () => {
  isModalOpen.value = false; // Close the modal
};

// ==========

const openModal2 = async (itemId) => {
    try {
      const response = await axios.get(`/api/item-details/${itemId}`);
      modalItem.value = response.data;
      isModalOpen2.value = true;
    } catch (error) {
      console.error('Failed to fetch item', error);
    }
};

// Function to close the modal
const closeModal2 = () => {
  isModalOpen2.value = false; // Close the modal
};

onMounted(fetchItems);
watch(searchQuery, fetchItems);

</script>

<template>
    <Head title="Welcome" />
    <!-- Navbar -->
    <header :dir="locale === 'en' ? 'ltr' : 'rtl'" class="navbar fixed top-0 left-0 w-full flex justify-between items-center px-4 py-2 border-b bg-white z-50">
    <div class="logo" v-if="!showLinks">
      <img src="@/assets/logo2.png" alt="Logo" class="w-40 h-15" />
    </div>
    <!-- Toggle Button for Small Screens -->
    <button
      @click="showLinks = !showLinks"
      :class="locale === 'fa' ? 'left-4' : 'right-4'"
      class="lg:hidden text-gray-600 focus:outline-none absolute top-4 z-50"
    >
      <svg v-if="!showLinks" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
      <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <!-- Links for Larger Screens and Dropdown for Small Screens -->
    <nav
      v-bind:class="[showLinks ? 'flex flex-col items-center mt-2 space-y-4' :  'hidden', 'lg:flex lg:flex-row items-center lg:space-x-6 lg:space-y-0']"
    >
      <div href="#" class="text-dark font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        <select v-model="selectedLanguage" @change="changeLanguage" class="form-select mt-1 border-0 block w-full">
          <option value="en">English</option>
          <option value="fa">فارسی</option>
          <option value="pa">پشتو</option>
        </select>
      </div>

      <a href="#home" class="hover:bg-teal-600 text-dark hover:text-white font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        {{ $t('home') }}
      </a>
      <a href="#top-companies" class="hover:bg-teal-600 text-dark hover:text-white font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        {{ $t('topCompanies') }}
      </a>
      <a href="#search-items" class="hover:bg-teal-600 text-dark hover:text-white font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        {{ $t('searchDrugs') }}
      </a>
      <a href="#features" class="hover:bg-teal-600 text-dark hover:text-white font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        {{ $t('features') }}
      </a>
      <a href="#services" class="hover:bg-teal-600 text-dark hover:text-white font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        {{ $t('ourServices') }}
      </a>
      <a href="#contact" class="hover:bg-teal-600 text-dark hover:text-white font-bold py-2 px-2 rounded-md block font-medium transition duration-200 ease-in-out transform hover:scale-110">
        {{ $t('contactUs') }}
      </a>
      <div class="mt-6 text-center lg:mt-0">
        <Link
          v-if="$page.props.auth.user"
          :href="route('dashboard')"
          class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded-md w-full block transition duration-300"
        >
          {{ $t('dashboard') }}
        </Link>
        <Link
          v-else
          :href="route('login')"
          class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded-md w-full block transition duration-300"
        >
          {{ $t('login') }}
        </Link>
      </div>
    </nav>
  </header>




    <!-- Main Content Section -->
<div :dir="locale === 'en' ? 'ltr' : 'rtl'" class=""> <!-- Adjust padding-top to the height of the header -->

<div id="home" class="h-screen">
  <div class="relative h-60 w-full overflow-hidden transform">
  <svg viewBox="0 0 200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
    <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".50" class="fill-current text-teal-900"></path>
    <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".50" class="fill-current text-teal-900"></path>
    <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" opacity=".8"class="fill-current text-teal-900"></path>
  </svg>
</div>
    <div class="flex flex-col md:flex-row overflow-hidden">
        <!-- Left Section with Background and Text Content -->
        <div :class="locale === 'fa' ? 'slide-in-right' : 'slide-in-left'" class="text w-full md:w-1/2 h-full relative flex flex-col items-center justify-center text-gray-100">
            <div class="relative z-10 space-y-4 text-center px-6 md:px-12">
                <h1 class="text-4xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-800 to-emerald-800">
                    {{ $t('homeTitle') }}
                  </h1>
                  <p class="text-lg md:text-xl lg:text-2xl whitespace-nowrap text-gray-900">
                    {{ currentSentence }}<span class="animate-blink">|</span>
                  </p>

                  <!-- Scroll Indicator -->
                  <div class="relative bottom-5 left-1/2 transform -translate-x-1/2 z-20 hidden md:flex flex-col items-center text-black space-y-[-20px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 typing-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 typing-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 typing-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 typing-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 typing-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </div>

                <div class="space-x-4">
                    <a href="#search-items" class="mx-1">
                        <button class="bg-teal-600 hover:bg-teal-700 text-white py-3 px-6 rounded-lg shadow-lg transition-transform transform hover:scale-105">{{ $t('seeItems') }}</button>
                    </a>
                    <a href="#services" class="mx-1">
                        <button class="bg-gray-500 hover:bg-gray-600 text-white-900 py-3 px-6 rounded-lg shadow-lg transition-transform transform hover:scale-105">{{ $t('learnMore') }}</button>
                    </a>
                </div>
            </div>
        </div>

    <!-- Right Section with 3D Images -->
    <div class="images w-full md:w-1/2 h-full flex my-10 items-center justify-center relative">
    <div class="flex flex-col">
        <!-- First Row with features Images -->
        <div class="space-x-1 hidden md:flex">
            <div class="slide-in-top delay-1">
                <div class="custom-wrapper">
                    <img src="@/assets/img1.avif" alt="3D Icon 1" class="custom-image">
                </div>
            </div>
            <div class="slide-in-top">
                <div class="custom-wrapper">
                  <p class="custom-image"/>
                </div> 
            </div>
            <div class="slide-in-top delay-4">
                <div class="custom-wrapper">
                    <img src="@/assets/img2.avif" alt="3D Icon 3" class="custom-image">
                </div>
            </div>
        </div>

        <!-- Second Row with search-items Images -->
        <div class="flex space-x-6 justify-center">
            <div class="slide-in-top delay-2">
                <div class="custom-wrapper">
                    <img src="@/assets/img3.avif" alt="3D Icon 2" class="custom-image">
                </div>
            </div>
            <div class="slide-in-top delay-3">
                <div class="custom-wrapper">
                    <img src="@/assets/drug.jpeg" alt="3D Icon 3" class="custom-image">
                </div>
            </div>
          
        </div>
    </div>
</div> 
</div>
<div class="relative h-20 mt-1 w-full overflow-hidden transform rotate-180">
  <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
    <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".10" class="fill-current text-teal-900"></path>
    <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".10" class="fill-current text-teal-900"></path>
    <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-teal-900"></path>
  </svg>
</div>
</div>




        <!-- Top Companies Section -->
<div id="top-companies" class="h-screen text-center text-white pt-10 relative overflow-hidden">
    <!-- Background Image with Lower Opacity -->
     <div class="h-full">
      <h1 class="text-xl md:text-3xl lg:text-5xl text-black font-bold mt-20 relative z-10">{{ $t('topCompaniesTitle') }}</h1>
    <p class="mt-4 text-md md:text-lg lg:text-xl text-black relative z-10">{{ $t('topCompaniesSubtitle') }}</p>
    
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex justify-center space-x-3 mt-4 px-2 relative z-10">
        <!-- Card 1 -->
        <div class="container-fluid w-full py-6">
        <Swiper
            :key="swiperKey"
            :modules="[Navigation, Autoplay]"
            :space-between="20"
            navigation
            autoplay
            loop
            class="w-full"
            :breakpoints="{
            640: { slidesPerView: 1 },  // For small devices (mobile)
            768: { slidesPerView: 2 },  // For medium devices (tablets)
            1024: { slidesPerView: 3 }  // For larger devices (desktop)
            }"
        >
            <!-- Loop through the companies -->
            <SwiperSlide v-for="company in companyProfile" :key="company.id" style="background-image: url(/assets/bg5.jpeg);" class="bg-cover rounded-lg">
            <div 
                class="backdrop-blur-sm bg-black/80 p-6 rounded-lg shadow-xl transform transition duration-300 ease-in-out hover:shadow-xl text-white"
            >
                <img 
                :src="company.profile?.logo ? `/storage/${company.profile?.logo}` : '/assets/pharmacy.png'" 
                alt="Company Logo" 
                class="w-28 h-28 rounded-full shadow-lg border-2 border-gray-300 mx-auto"
                />
                <h3 class="font-semibold text-lg md:text-xl lg:text-2xl mt-2 text-white">
                {{ company.profile?.name || company.name}}
                </h3>
                <p class="text-sm mt-2 text-white">
                {{ company.profile?.address || 'No address' }}
                </p>
                <button 
                class="mt-4 px-6 py-2 bg-teal-500/70 text-white font-semibold rounded-full transition duration-300 ease-in-out transform hover:bg-teal-600 hover:scale-105"
                @click="openModal(company)"
                >
                {{ $t('learnMore') }}
                </button>
            </div>
            </SwiperSlide>
        </Swiper>

        <div class="relative mt-12 h-20 w-full overflow-hidden rotate-180">
          <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".50" class="fill-current text-teal-600"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".50" class="fill-current text-teal-600"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-teal-600"></path>
          </svg>
        </div>

        </div>
      </div>
     </div>
</div>





<!-- Search Items Section -->
<div id="search-items" class="h-screen bg-cover pt-5 text-center"> 
    <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-teal-600 mt-20">{{ $t('searchItemsTitle') }}</h1> 
    <input 
    v-model="searchQuery"
    type="text" :placeholder="$t('searchItemsPlaceholder')" class="mt-4 px-4 py-2 rounded-full border border-white bg-gray-700 text-white focus:ring-2 focus:ring-teal-500 w-3/4 md:w-1/2" />
    <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="mt-10 mx-3"> 
    <Swiper :modules="[Navigation, Autoplay]"
        :key="swiperKey"
        :space-between="5"
        navigation 
        autoplay 
        loop 
        class="w-full" 
        :breakpoints="{
            400: { slidesPerView: 2 },
            640: { slidesPerView: 3 }, 
            768: { slidesPerView: 4 },
            868: { slidesPerView: 5 },
            1024: { slidesPerView: 6 },
            1224: { slidesPerView: 7 }}">
<SwiperSlide v-for="item in Items" :key="item.id" style="background-image: url(/assets/bg5.jpeg);" class="rounded-lg">
            <div class="backdrop-blur-sm bg-black/80 p-4 py-5 rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out hover:shadow-xl" >
                <img
                :src="'/storage/' + item.product_image"
                 alt="Item" class="w-24 h-24 rounded-full shadow-lg border-2 border-gray-300 mx-auto" />
                <h3 class="font-semibold text-2xl mt-2 text-white"> {{ item.product_name.length > 8 ? item.product_name.slice(0, 8) + '...' : item.product_name }} </h3>
                <p class="text-sm mt-2 text-white"> <strong>{{ t('status') }} :</strong> {{ item.status }}</p>
                <button class="mt-4 p-3 text-sm bg-teal-500 text-white font-semibold rounded-full transition duration-300 ease-in-out transform hover:bg-teal-700/80 hover:scale-105"
                @click="openModal2(item.id)">
                {{ $t('learnMore') }} 
            </button> 
            </div> 
        </SwiperSlide> 
    </Swiper>

<div class="relative mt-2 h-20 w-full overflow-hidden">
  <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
    <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".50" class="fill-current text-teal-600"></path>
    <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".50" class="fill-current text-teal-600"></path>
    <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-teal-600"></path>
  </svg>
</div>
</div>
</div>



<!-- Features Section -->
<div id="features" class="min-h-screen pt-10 text-center">
    <h1 class="text-4xl font-bold text-teal-600 mt-20">{{ $t('featuresTitle') }}</h1>
    <p class="mt-4 text-lg"><span class="bg-white rounded-full p-3 font-bold">{{ $t('featuresSubtitle') }}</span></p>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 mt-10 px-6 text-white">
        <div class="feature-card">
            <h3 class="text-xl font-semibold">{{ $t('featureCards.inventory') }}</h3>
            <p class="mt-2">{{ $t('featureCards.inventoryDesc') }}</p>
        </div>
        <div class="feature-card">
            <h3 class="text-xl font-semibold">{{ $t('featureCards.order') }}</h3>
            <p class="mt-2">{{ $t('featureCards.orderDesc') }}</p>
        </div>
        <div class="feature-card">
            <h3 class="text-xl font-semibold">{{ $t('featureCards.security') }}</h3>
            <p class="mt-2">{{ $t('featureCards.securityDesc') }}</p>
        </div>
        <div class="feature-card">
            <h3 class="text-xl font-semibold">{{ $t('featureCards.reporting') }}</h3>
            <p class="mt-2">{{ $t('featureCards.reportingDesc') }}</p>
        </div>
        <div class="feature-card">
            <h3 class="text-xl font-semibold">{{ $t('featureCards.mobile') }}</h3>
            <p class="mt-2">{{ $t('featureCards.mobileDesc') }}</p>
        </div>
        <div class="feature-card">
            <h3 class="text-xl font-semibold">{{ $t('featureCards.integration') }}</h3>
            <p class="mt-2">{{ $t('featureCards.integrationDesc') }}</p>
        </div>
    </div>
    <div class="relative mt-16 h-20 w-full overflow-hidden transform rotate-180">
      <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
        <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="fill-current text-purple-500"></path>
        <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="fill-current text-purple-500"></path>
        <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-purple-500"></path>
      </svg>
    </div>
</div>


<!-- Wave Divider 2 -->



<!-- Our Services Section -->
<div id="services" class="min-h-screen pt-10 text-center">
    <h1 class="text-4xl font-bold text-black mt-20">{{ $t('servicesTitle') }}</h1>
    <p class="mt-10 sm:text-sm lg:text-lg text-black"><span class="bg-gray-300 rounded-full p-3 font-bold">{{ $t('servicesSubtitle') }}</span></p>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 mt-10 px-6">
        <div class="service-card">
            <h3 class="text-xl font-semibold">{{ $t('serviceCards.analytics') }}</h3>
            <p class="mt-2">{{ $t('serviceCards.analyticsDesc') }}</p>
        </div>
        <div class="service-card">
            <h3 class="text-xl font-semibold">{{ $t('serviceCards.customer') }}</h3>
            <p class="mt-2">{{ $t('serviceCards.customerDesc') }}</p>
        </div>
        <div class="service-card">
            <h3 class="text-xl font-semibold">{{ $t('serviceCards.restocking') }}</h3>
            <p class="mt-2">{{ $t('serviceCards.restockingDesc') }}</p>
        </div>
        <div class="service-card">
            <h3 class="text-xl font-semibold">{{ $t('serviceCards.forecasting') }}</h3>
            <p class="mt-2">{{ $t('serviceCards.forecastingDesc') }}</p>
        </div>
        <div class="service-card">
            <h3 class="text-xl font-semibold">{{ $t('serviceCards.warehouse') }}</h3>
            <p class="mt-2">{{ $t('serviceCards.warehouseDesc') }}</p>
        </div>
        <div class="service-card">
            <h3 class="text-xl font-semibold">{{ $t('serviceCards.customReports') }}</h3>
            <p class="mt-2">{{ $t('serviceCards.customReportsDesc') }}</p>
        </div>
    </div>

    <div class="relative mt-4 h-20 w-full overflow-hidden">
      <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
        <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-current text-teal-500"></path>
      </svg>
    </div>
</div>


<!-- Contact Section -->
<section id="contact" class="pt-40">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-8 text-black">{{ $t('contactTitle') }}</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
        <div class="bg-gray-300 p-6 rounded-lg shadow-lg text-center">
          <span class="icon-phone2 text-4xl text-blue-500"></span>
          <h3 class="text-xl font-bold mt-4">{{ $t('contactCards.phone') }}</h3>
          <p class="text-gray-600 mt-2">{{ $t('contactCards.phoneValue') }}</p>
        </div>
        <div class="bg-gray-300 p-6 rounded-lg shadow-lg text-center">
          <span class="icon-paper-plane text-4xl text-blue-500"></span>
          <h3 class="text-xl font-bold mt-4">{{ $t('contactCards.email') }}</h3>
          <p class="text-gray-600 mt-2">{{ $t('contactCards.emailValue') }}</p>
        </div>
        <div class="bg-gray-300 p-6 rounded-lg shadow-lg text-center">
          <span class="icon-globe text-4xl text-blue-500"></span>
          <h3 class="text-xl font-bold mt-4">{{ $t('contactCards.website') }}</h3>
          <p class="text-gray-600 mt-2">{{ $t('contactCards.websiteValue') }}</p>
        </div>
      </div>

      <div class="bg-gray-300 p-8 rounded-lg shadow-lg max-w-2xl mx-auto">
        <form class="space-y-6">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">{{ $t('contactForm.namePlaceholder') }}</label>
            <input
              type="text"
              id="name"
              class="mt-1 block w-full p-2 border border-gray-300 rounded-md"
              required
            />
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">{{ $t('contactForm.emailPlaceholder') }}</label>
            <input
              type="email"
              id="email"
              class="mt-1 block w-full p-2 border border-gray-300 rounded-md"
              required
            />
          </div>
          <div>
            <label for="message" class="block text-sm font-medium text-gray-700">{{ $t('contactForm.messagePlaceholder') }}</label>
            <textarea
              id="message"
              rows="5"
              class="mt-1 block w-full p-2 border border-gray-300 rounded-md"
              required
            ></textarea>
          </div>
          <div>
            <button
              type="submit"
              class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 transition duration-300"
            >
              {{ $t('contactForm.submitButton') }}
            </button>
          </div>
        </form>
      </div>
    </div>
</section>

  <!-- Wave Divider 4 -->
<div class="relative -mt-1 h-20 w-full overflow-hidden transform rotate-180">
  <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-full">
    <path d="M0,0V7.23C149.93,60.59,314.09,72.32,475.83,43.57,518.84,35.93,560.1,23.45,603.45,17.14c59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-gray-800"></path>
  </svg>
</div>



<footer class="bg-gray-800 text-white py-12">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- About Section -->
        <div>
          <h2 class="text-xl font-bold mb-4">{{ $t('footer.about.title') }}</h2>
          <p class="text-gray-400">{{ $t('footer.about.description') }}</p>
          <p class="mt-4 text-gray-400"><u>{{ $t('footer.about.socialLinks') }}</u></p>
          <div class="flex space-x-4 mt-2">
            <a
              href="https://github.com/ghafoorsultani2002"
              target="_blank"
              class="text-gray-400 hover:text-white transition duration-300"
            >
              <i class="fab fa-github"></i>
            </a>
            <a
              href="https://www.linkedin.com/in/ghafoorsultani/"
              target="_blank"
              class="text-gray-400 hover:text-white transition duration-300"
            >
              <i class="fab fa-linkedin"></i>
            </a>
            <a
              href="#"
              class="text-gray-400 hover:text-white transition duration-300"
            >
              <i class="fab fa-stack-overflow"></i>
            </a>
            <a
              href="#"
              class="text-gray-400 hover:text-white transition duration-300"
            >
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h2 class="text-xl font-bold mb-4">{{ $t('footer.quickLinks.title') }}</h2>
          <ul class="space-y-2">
            <li>
              <a href="#home" class="text-gray-400 hover:text-white transition duration-300">
                <template v-if="locale === 'en'">
                  <ArrowLongRightIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.home') }}
                </template>
                <template v-else>
                  <ArrowLongLeftIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.home') }}
                </template>
              </a>
            </li>
            <li>
              <a href="#top-companies" class="text-gray-400 hover:text-white transition duration-300">
                <template v-if="locale === 'en'">
                  <ArrowLongRightIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.companies') }}
                </template>
                <template v-else>
                  <ArrowLongLeftIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.companies') }}
                </template>
              </a>
            </li>
            <li>
              <a href="#search-items" class="text-gray-400 hover:text-white transition duration-300">
                <template v-if="locale === 'en'">
                  <ArrowLongRightIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.search') }}
                </template>
                <template v-else>
                  <ArrowLongLeftIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.search') }}
                </template>
              </a>
            </li>
            <li>
              <a href="#features" class="text-gray-400 hover:text-white transition duration-300">
                <template v-if="locale === 'en'">
                  <ArrowLongRightIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.features') }}
                </template>
                <template v-else>
                  <ArrowLongLeftIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.features') }}
                </template>
              </a>
            </li>
            <li>
              <a href="#services" class="text-gray-400 hover:text-white transition duration-300">
                <template v-if="locale === 'en'">
                  <ArrowLongRightIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.services') }}
                </template>
                <template v-else>
                  <ArrowLongLeftIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.services') }}
                </template>
              </a>
            </li>
            <li>
              <a href="#contact" class="text-gray-400 hover:text-white transition duration-300">
                <template v-if="locale === 'en'">
                  <ArrowLongRightIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.contact') }}
                </template>
                <template v-else>
                  <ArrowLongLeftIcon class="w-8 inline mx-1"/>{{ $t('footer.quickLinks.contact') }}
                </template>
              </a>
            </li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div>
          <h2 class="text-xl font-bold mb-4">{{ $t('footer.contact.title') }}</h2>
          <ul class="space-y-2">
            <li class="flex items-center">
              <i class="fas fa-phone text-gray-400 mr-2"></i>
              <span class="text-gray-400">{{ $t('footer.contact.phone') }}</span>
            </li>
            <li class="flex items-center">
              <i class="fas fa-envelope text-gray-400 mr-2"></i>
              <span class="text-gray-400">{{ $t('footer.contact.email') }}</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Copyright -->
      <div class="text-center mt-8 pt-8 border-t border-gray-700">
        <p class="text-gray-400">{{ $t('footer.copyright', { year: new Date().getFullYear() }) }}</p>
      </div>
    </div>
</footer>
</div>

<!-- Modal for top companies -->
<transition name="fade">
  <div
    v-if="isModalOpen"
    :dir="locale === 'en' ? 'ltr' : 'rtl'"
    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30 z-50"
  >
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 relative overflow-auto">
      <!-- Close Button -->
      <button
        @click="closeModal"
        class="absolute top-4 right-4 text-gray-900 hover:text-gray-700 font-semibold text-lg z-60"
      >
        <svg xmlns="http://www.w3.org/2000/svg" fill="ntop-companies" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Modal Content -->
      <h3 class="text-2xl font-semibold text-center text-gray-800">{{ modalCompany.name }}</h3>
      <img 
        :src="modalCompany.profile?.logo ? `/storage/${modalCompany.profile?.logo}` : '/assets/pharmacy.png'" 
        alt="Company Logo" 
        class="w-32 h-32 rounded-full mx-auto my-4"
      />
      
      <div class="text-center text-gray-600">
        <!-- Address -->
        <p class="text-sm mb-2">
          <strong>{{ $t('companyAddress') }}:</strong> {{ modalCompany.profile?.address || 'No address available' }}
        </p>
        <!-- Phtop-companies Number -->
        <p class="text-sm mb-2">
          <strong>{{ $t('companyPhone') }}:</strong> {{ modalCompany.profile?.phone_number || 'No phone number available' }}
        </p>
        <!-- Email -->
        <p class="text-sm mb-2">
          <strong>{{ $t('companyEmail') }}:</strong> <a :href="'mailto:' + modalCompany.profile?.email" class="text-blue-500">{{ modalCompany.profile?.email || modalCompany.email }}</a>
        </p>
        <!-- Website -->
        <p class="text-sm mb-2">
          <strong>{{ $t('companyWebsite') }}:</strong> 
          <a :href="modalCompany.profile?.website || '#'" target="_blank" class="text-blue-500">
            {{ modalCompany.profile?.website || 'No website available' }}
          </a>
        </p>
        <!-- About -->
        <p class="text-sm mb-2">
          <strong>{{ $t('companyAbout') }}:</strong> {{ modalCompany.profile?.about || 'No description available' }}
        </p>
      </div>
    </div>
  </div>
</transition>

<!-- ======================= Modal for item details ============== -->
    <!-- Modal -->
<transition name="fade">
  <div
    v-if="isModalOpen2"
    :dir="locale === 'en' ? 'ltr' : 'rtl'"
    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30 z-50"
  >
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 relative overflow-auto">
      <!-- Close Button -->
      <button
        @click="closeModal2"
        class="absolute top-4 right-4 text-gray-900 hover:text-gray-700 font-semibold text-lg z-60"
      >
        <svg xmlns="http://www.w3.org/2000/svg" fill="ntop-companies" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Modal Content -->
      <h3 class="text-2xl font-semibold text-center text-gray-800"> {{ modalItem.product_name }}</h3>
      <div class="flex">
        <img 
        :src="'/storage/' + modalItem.product_image"
        alt="Item" 
        class="w-20 h-20 rounded-full mx-auto"
        />
        <img 
            :src="modalItem.company_profile && modalItem.company_profile.logo ? `/storage/${modalItem.company_profile.logo}` : '/assets/logo2.png'" 
            alt="Company Logo" 
            class="w-20 h-20 rounded-full mx-auto"
        />
      </div>
      
      <div class="text-center text-gray-600">
        <!-- Address -->
        <p class="text-sm mb-2">
          <strong>{{$t('price')}}:</strong> {{ modalItem.sales_price }} AF
        </p>
        <p class="text-sm mb-2">
        <strong>{{ $t('quantity') }}:</strong> {{ modalItem.quantity }}
        </p>
        <p class="text-sm mb-2">
          <strong>{{ $t('company') }}:</strong> {{ modalItem.company_profile ? modalItem.company_profile.name : 'N/A' }}
        </p>
        <p class="text-sm mb-2">
          <strong>{{ $t('address') }}:</strong> {{ modalItem.company_profile ? modalItem.company_profile.address : 'N/A' }}
          <a target="_blank" class="text-blue-500">
          </a>
        </p>
        <p class="text-sm mb-2">
          <strong>{{ $t('email') }}:</strong> {{ modalItem.company_profile ? modalItem.company_profile.email : 'N/A' }}
        </p>
        <p class="text-sm mb-2">
          <strong>{{ $t('phone') }}:</strong> {{ modalItem.company_profile ? modalItem.company_profile.phone_number : 'N/A' }}
        </p>
        <p class="text-sm mb-2">
          <strong>{{ $t('about') }}:</strong> {{ modalItem.company_profile ? modalItem.company_profile.about : 'N/A' }}
        </p>
        <p class="text-sm mb-2">
          <strong>{{ $t('website') }}:</strong> <a href="">{{ modalItem.company_profile ? modalItem.company_profile.website : 'N/A' }}</a>
        </p>
      </div>
    </div>
  </div>

</transition>

</template>





<style scoped>
/* General diamond shape styling */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.5s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
.fade-enter-to, .fade-leave-from {
  opacity: 1;
}

.diamond {
    width: 8rem;
    height: 8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Navigation styling */
nav {
    background: white; /* Ensure a clear background */
    z-index: 50; /* Elevate above other elements */
    transition: all 0.3s ease; /* Smooth transitions */
}

/* Rotating wrapper container */
.custom-wrapper {
    transform: rotate(45deg); /* Rotate 45 degrees by default */
    transition: transform 0.3s ease; /* Smooth rotation */
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 5%;
}

/* Reset rotation on hover */
.custom-wrapper:hover {
    transform: rotate(0deg); /* Reset to default on hover */
}

/* Image styles */
.custom-image {
    width: 130px; /* Base size */
    height: 130px;
    margin: 0; /* Center image */
    transform: scale(1.45) rotate(-45deg); /* Scale and rotate to counter wrapper rotation */
    transition: transform 0.3s ease; /* Smooth hover effect */
    border-radius: 10%; /* Rounded edges */
}

/* Responsive adjustments */
@media (max-width: 968px) {
    .custom-image {
        width: 100px;
        height: 100px;
    }
}

@media (max-width: 480px) {
    .custom-image {
        width: 90px;
        height: 90px;
    }
}

/* Keep image upright on hover */
.custom-wrapper:hover .custom-image {
    transform: scale(1.15) rotate(0deg); /* Stay scaled, remove rotation */
}

/* Animation keyframes for sliding in */
@keyframes slideInLeft {
    100% {
        transform: translateX(0);
        opacity: 1;
    }
    0% {
        transform: translateX(-100%);
        opacity: 0;
    }
}

@keyframes slideInRight {
    100% {
        transform: translateX(0);
        opacity: 1;
    }
    0% {
        transform: translateX(100%);
        opacity: 0;
    }
}

@keyframes slideInTop {
    0% {
        transform: translateY(-100%);
        opacity: 0;
    }
    100% {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Applying animations with unique identifiers */
.slide-in-left {
    animation: slideInLeft 1s ease-out forwards;
}

.slide-in-right {
    animation: slideInRight 1s ease-out forwards;
}

.slide-in-top {
    animation: slideInTop 1s ease-out forwards;
}

/* Add delays to stagger animations */
.delay-1 {
    animation-delay: 0.1s;
}

.delay-2 {
    animation-delay: 0.2s;
}

.delay-3 {
    animation-delay: 0.4s;
}

.delay-4 {
    animation-delay: 0.6s;
}

.delay-5 {
    animation-delay: 0.8s;
}



.feature-card {
    background: rgb(54, 52, 52);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out, box-shadow 0.7s ease-in-out;
}
.feature-card:hover {
    transform: scale(1.05);
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
}


.service-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}
.service-card:hover {
    transform: scale(1.05);
    color: white;
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
}


/* Card styling enhancements */
.feature-card, .service-card {
  background: white;
  backdrop-filter: blur(10px);
  border-radius: 16px;
  padding: 24px;
  transition: all 0.3s ease;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.feature-card:hover, .service-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.feature-card {
  background: rgba(109, 40, 217, 0.7); /* Purple with opacity */
}

.service-card {
  background: rgba(30, 29, 29, 0.7); /* Pink with opacity */
  color: rgb(245, 242, 242);
}



.typing-arrow {
  opacity: 0;
  transform: translateY(0);
  animation: arrow-sequence 3s ease-in-out infinite;
}

.typing-arrow:nth-child(1) {
  animation-delay: 0s;
}
.typing-arrow:nth-child(2) {
  animation-delay: 0.4s;
}
.typing-arrow:nth-child(3) {
  animation-delay: 0.8s;
}
.typing-arrow:nth-child(4) {
  animation-delay: 1.2s;
}
.typing-arrow:nth-child(5) {
  animation-delay: 1.6s;
}

@keyframes arrow-sequence {
  0% {
    opacity: 0;
    transform: translateY(0px);
  }
  25% {
    opacity: 1;
    transform: translateY(6px);
  }
  50% {
    opacity: 1;
    transform: translateY(12px);
  }
  75% {
    opacity: 0;
    transform: translateY(18px);
  }
  100% {
    opacity: 0;
    transform: translateY(0px);
  }
}
</style>
