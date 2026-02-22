<script setup>
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import UserEditModal from '@/Components/User/UserEditModal.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, watch, onMounted, computed } from 'vue';
import {ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon, UserIcon} from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';
import axios from 'axios';

defineOptions({
  layout: UserDashboardLayout,
});
defineProps(['userRole']);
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

//======================================================

const getCsrfToken = () => {
  const token = document.querySelector('meta[name="csrf-token"]');
  return token ? token.getAttribute('content') : '';
};

// Reactive variables
const companyUsers = ref([]);
const searchQuery = ref('');
const isModalOpen = ref(false);
const userToDelete = ref(null); // Store the ID of the user to delete
const loading = ref(true);
const currentPage = ref(1);
const totalPages = ref(1);

// Fetch companyUsers from the API
const fetchUser= async () => {
  loading.value = true;
  try {
    const response = await axios.get('http://127.0.0.1:8000/api/company-users', {
      params: {
              page: currentPage.value,
              search: searchQuery.value,
          },

    });

    companyUsers.value = await response.data.data;
    totalPages.value = response.data.last_page;
  } catch (error) {
    console.error("Error fetching companyUsers:", error);
  }finally {
    loading.value = false;  // Stop loading once data is fetched
  }
};
onMounted(fetchUser);

watch(searchQuery, () => {
       currentPage.value = 1; // Reset to the first page when searching
       fetchUser();
   });

//==================== Edit part
const isEditModalOpen = ref(false);
const editableUser = ref({
  id:null,
  name: '',
  email: '',
  password: '',
  is_locked: 0,
});

const openModal = (user) => {
  editableUser.value = {
    id: user.id,
    name: user.name,
    email: user.email,
    password: '',
    is_locked: user.is_locked ? 1 : 0,
  };
  isEditModalOpen.value = true;
};

const submitEdit = async () => {
  try {
    await axios.put(`http://127.0.0.1:8000/api/company-users/${editableUser.value.id}`, {
      name: editableUser.value.name,
      email: editableUser.value.email,
      password: editableUser.value.password, // optional
      is_locked: editableUser.value.is_locked,
    });

    isEditModalOpen.value = false;
    fetchUser(); // optional reload
  } catch (error) {
    console.error(error.response?.data || error.message);
    alert('Failed to update user.');
  }
};

//====================== Delete part


// Delete user modal functions
const openDeleteModal = (userId) => {
  userToDelete.value = userId;
  isModalOpen.value = true;
};

const closeDeleteModal = () => {
  isModalOpen.value = false;
  userToDelete.value = null;
};

// Confirm delete action
const confirmDelete = async () => {
  if (!userToDelete.value) return;

  try {
    const response = await fetch(
      `http://127.0.0.1:8000/api/company-users/${userToDelete.value}`, 
      {
        method: "DELETE",
        headers: {
          "Content-Type": "application/json",
          'Authorization': `Bearer YOUR_ACCESS_TOKEN`, // Replace with actual token
          'X-CSRF-TOKEN': getCsrfToken(), // Add CSRF token if needed
        },
      }
    );

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || "Error deleting user");
    }

    // Remove the deleted user from the companyUsers array
    companyUsers.value = companyUsers.value.filter(
      (user) => user.id !== userToDelete.value
    );

    closeDeleteModal(); // Close the modal after successful deletion
  } catch (error) {
    console.error("Error deleting user:", error);
  }
};

//============

const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchUser();
  }
};

</script>

<template>
        <Head title="Users" />
            <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 p-1 pt-0 overflow-auto">
                <div class="p-1 text-center rounded-md mb-2">
                <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
                    <!-- Heading Section -->
                    <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
                    <h1 class="text-2xl font-semibold text-gray-800">{{ t('add_new_user') }}</h1>
                    <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_add_user') }}</h4>
                    </div>

                    <!-- Search Input (stacked on small screens) -->
                    <div class="w-full lg:w-96 relative">
                        <!-- Search Input with Icon -->
                        <input
                          v-model="searchQuery"
                          type="text"
                          :placeholder="t('search_user')"
                          class="border border-blue-500 rounded-lg px-10 py-2 w-full"
                        />

                        <!-- Icon positioned inside the input -->
                        <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
                        <ArrowDownIcon  class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
                    </div>

                    <!-- Add New User Link -->
                    <div class="w-full lg:w-auto mr-2">
                        <Link
                            :href="route('register')"
                            class="w-full lg:w-auto px-4 py-2 text-sm font-semibold text-white bg-blue-500 rounded-lg shadow-lg hover:bg-blue-700"
                        >
                        {{ t('register_new_user') }}
                           
                        </Link>
                    </div>
                </div>
                </div>


             <div class="border border-gray-300 rounded-lg">
                <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
                  <div v-if="loading" class="text-center py-4 text-gray-600">
                      <span>{{ t('loading') }}</span>
                  </div>
                    <table v-else class="min-w-full bg-white border-collapse" >
                        <thead class="uppercase">
                            <tr class="bg-gray-200 text-sm" :class="locale === 'en' ? 'text-left' : 'text-right'">
                                <th class="py-3 px-4 border-b border-gray-300">#</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_image') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_name') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_email') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('address') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_phone') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_register_date') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">User Role</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_edit') }}</th>
                                <th class="py-3 px-4 border-b border-gray-300">{{ t('user_delete') }}</th>
                            </tr>
                        </thead>
                        
                        <tbody :class="locale === 'en' ? 'text-left' : 'text-right'">
                            <tr v-if="companyUsers.length > 0" v-for="(user, index) in companyUsers" :key="user.id" class="hover:bg-gray-100 text-sm">
                                <td class="py-1 px-4 border-b border-gray-300">{{ index + 1 }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">
                                    <img v-if="user.profile_image" :src="'/storage/' + user.profile_image" alt="User Image" class="w-12 h-12 object-cover rounded-full">
                                    <div v-else class="w-11 h-11 object-cover rounded-full">
                                      <UserIcon/>
                                    </div>
                                </td>
                                <td class="py-1 px-4 border-b border-gray-300">{{ user.name }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">{{ user.email }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">{{ user.address || 'No address' }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">{{ user.phone_number || 'No Phone' }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">{{ user.register_date }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">{{ user.role }}</td>
                                <td class="py-1 px-4 border-b border-gray-300">
                                    <button
                                        @click="openModal(user)"
                                        class="mx-1 p-2 bg-yellow-500 text-white rounded-full hover:bg-yellow-600 transition"
                                      >
                                        <PencilIcon class="w-5 h-5 text-white" />
                                    </button>
                                </td>
                                <td>
                                    <button
                                        @click="openDeleteModal(user.id)"
                                        class="mx-1 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition"
                                        >
                                        <TrashIcon class="w-5 h-5 text-white" />
                                        </button>
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>
                    <div class="text-center" v-if="companyUsers.length === 0">
                        <h1 class="text-xl font-bold text-center p-4">{{ t('no_user_added') }}</h1>
                    </div>
                </div>

                            <!-- Pagination Controls -->
  <div class="mt-4 flex justify-center space-x-2 hide-on-print">
    <!-- Previous Button -->
    <button 
        @click="goToPage(currentPage - 1)" 
        :disabled="currentPage === 1" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronRightIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronLeftIcon v-else class="h-5 w-5 text-gray-700" />
      </button>

      <!-- Page Number Display -->
      <span>{{ t('page') }} {{ currentPage }} {{ t('of') }} {{ totalPages }}</span>

      <!-- Next Button -->
      <button 
        @click="goToPage(currentPage + 1)" 
        :disabled="currentPage === totalPages" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronLeftIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronRightIcon v-else class="h-5 w-5 text-gray-700" />
      </button>
    </div>



    <!-- Edit modal -->
     


<transition name="fade">
  <div v-if="isEditModalOpen" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30 mt-4">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
      <h2 class="text-xl font-bold mb-4">Edit User</h2>
      <form @submit.prevent="submitEdit" enctype="multipart/form-data">
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1" for="name">{{ t('user_name') }}</label>
          <input id="name" v-model="editableUser.name" type="text" required class="w-full border rounded px-3 py-2" />
        </div>

        <div class="mb-4">
          <label class="block text-sm font-medium mb-1" for="email">{{ t('user_email') }}</label>
          <input id="email" v-model="editableUser.email" type="email" required class="w-full border rounded px-3 py-2" />
        </div>

        <!-- Password Field -->
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1" for="password">User Password</label>
          <input id="password" v-model="editableUser.password" type="password" class="w-full border rounded px-3 py-2" placeholder="Leave blank to keep existing" />
        </div>

        <!-- Status Dropdown -->
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1" for="status">Status</label>
          <select id="status" v-model="editableUser.is_locked" class="w-full border rounded px-3 py-2">
            <option value="0">Unlocked</option>
            <option value="1">Locked</option>
          </select>
        </div>

        <div class="flex justify-end space-x-2">
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">{{ t('save') }}</button>
          <button type="button" @click="isEditModalOpen = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">{{ t('cancel') }}</button>
        </div>
      </form>
    </div>
  </div>
</transition>

           <!-- Confirmation Modal -->
                <transition name="fade">
                <div
                    v-if="isModalOpen"
                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
                >
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h2 class="text-xl font-bold mb-4">{{ t('confirm_delete') }}</h2>
                    <p>{{ t('confirm_message') }}</p>
                    <div class="mt-4 flex justify-end space-x-4">
                        <button
                        @click="confirmDelete"
                        class="px-4 py-2 mx-2 bg-red-500 text-white rounded hover:bg-red-600"
                        >
                        {{ t('yes') }}
                        </button>
                        <button
                        @click="closeDeleteModal"
                        class="px-4 py-2 mx-2 bg-gray-300 rounded hover:bg-gray-400"
                        >
                        {{ t('no') }}
                        </button>
                    </div>
                    </div>
                </div>
                </transition>
            </div>
            </div>
</template>
