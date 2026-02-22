<script setup>
import { ref,watch, onMounted, computed } from 'vue';
import axios from 'axios';
import UserDashboardLayout from '@/Pages/Company/UserDashboardLayout.vue';
import { ChevronLeftIcon, ChevronRightIcon, PencilIcon, TrashIcon, MagnifyingGlassIcon, ArrowDownIcon } from '@heroicons/vue/20/solid';
import { useI18n } from 'vue-i18n';

defineOptions({
  layout: UserDashboardLayout,
});
defineProps(['userRole']);
// Reactive states
const currentPage = ref(1);
const totalPages = ref(1);
const expenses = ref([]);
const searchQuery = ref("");
const loading = ref(true);
const form = ref({
    amount: "",
    expense_type: "",
    description: "",
    date: ""
});
const editMode = ref(false);
const editId = ref(null);

// Fetch expenses from API
const fetchExpenses = async () => {
       loading.value = true;
       try {
           const response = await axios.get(`http://127.0.0.1:8000/api/expenses`, {
               params: {
                   page: currentPage.value,
                   search: searchQuery.value, // Send search query to the backend
               },
           });
           expenses.value = response.data.data;
           totalPages.value = response.data.last_page;
       } catch (error) {
           console.error("Error fetching expenses:", error);
       } finally {
           loading.value = false;
       }
   };

   watch(searchQuery, () => {
       currentPage.value = 1; // Reset to the first page when searching
       fetchExpenses();
   });

// Add new expense
const addExpense = async () => {
    try {
        const response = await axios.post("http://127.0.0.1:8000/api/expenses", form.value);
        expenses.value.push(response.data.expense);
        resetForm();
    } catch (error) {
        console.error("Error adding expense:", error);
    }
};



// Update expense
const updateExpense = async () => {
    try {
        const response = await axios.put(`http://127.0.0.1:8000/api/expenses/${editId.value}`, form.value);
        const index = expenses.value.findIndex(expense => expense.id === editId.value);
        if (index !== -1) expenses.value.splice(index, 1,  response.data);
        resetForm();
    } catch (error) {
        console.error("Error updating expense:", error);
    }
};

// Delete expense
const deleteExpense = async (id) => {
    try {
        await axios.delete(`http://127.0.0.1:8000/api/expenses/${expenseToDelete.value}`);
        expenses.value = expenses.value.filter(expense => expense.id !== id);
        deleteModalOpen.value = false;
        fetchExpenses();
    } catch (error) {
        console.error("Error deleting expense:", error);
    }
};

// Edit expense
const editExpense = (expense) => {
    form.value = { ...expense };
    editMode.value = true;
    editId.value = expense.id;
};

// Reset form
const resetForm = () => {
    form.value = { amount: "", expense_type: "", description: "", date: "" };
    editMode.value = false;
    editId.value = null;
};

// Fetch expenses on component mount
onMounted(fetchExpenses);

//========================================

const expenseToDelete = ref(null);
const deleteModalOpen = ref(false);



const openDeleteModal = (id) => {
  expenseToDelete.value = id; // Store the ID of the expense to delete
  deleteModalOpen.value = true; // Show the modal
};

const closeDeleteModal = () => {
  deleteModalOpen.value = false; // Hide the modal
  expenseToDelete.value = null; // Reset the expense ID
};


//========== Pagination
const goToPage = (page) => {
  if (page > 0 && page <= totalPages.value) {
    currentPage.value = page;
    fetchExpenses(); 
  }
};

//=========
const isPrinting = ref(false);
const toPDF = () => { 
    isPrinting.value = true;
    setTimeout(()=>{
        window.print();
        isPrinting.value = false;
    }, 100);
     
};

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
const formatCurrency = (amount, currency) => {
  return currency === "AF" ? `${amount}${currency}` : `${currency}${amount}`;
}
</script>


<template>
        <div :dir="locale === 'en' ? 'ltr' : 'rtl'" class="flex-1 overflow-auto">
        <div class="p-1 text-center rounded-md mb-2 hide-on-print">
        <div class="flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
            <!-- Heading Section -->
            <div :class="locale === 'en' ? 'text-left' : 'text-right'" class="text-center ml-2">
            <h1 class="text-2xl font-semibold text-gray-800">{{ t('expense_management') }}</h1>
            <h4 style="font-weight: bold; color: blueviolet;">{{ t('dashboard_expense') }}</h4>
            </div>

            <!-- Search Input (stacked on small screens) -->
            <div class="w-full lg:w-96 relative">
                <!-- Search Input with Icon -->
                <input
                v-model="searchQuery"
                type="text"
                :placeholder="t('search_expense')"
                class="border border-blue-500 rounded-lg px-10 py-2 w-full"
                />

                <!-- Icon positioned inside the input -->
                <MagnifyingGlassIcon class="absolute w-5 h-5 text-blue-500 left-3 top-1/2 transform -translate-y-1/2" />
                <ArrowDownIcon  class="absolute w-5 h-5 text-blue-500 right-3 top-1/2 transform -translate-y-1/2" />
            </div>

            <!-- Add New Category Button -->
            <div class="w-full lg:w-auto mr-2">
                <button
                    @click="toPDF"
                    class="w-full lg:w-auto px-4 py-2 text-sm font-semibold text-white bg-gray-600 rounded-lg shadow-lg hover:bg-blue-700"
                    >
                    {{ t('pdf') }}
                </button>
            </div>
        </div>
        </div>


            <!-- Expense Form -->
            <div class="bg-white p-2 rounded-md shadow-md mb-2 hide-on-print">
                <form @submit.prevent="editMode ? updateExpense() : addExpense()">
                <div class="flex justify-between">
                    <h2 class="text-xl font-semibold mb-2">
                    {{ editMode ? t('edit_expense') : t('add_new_expense') }}
                    </h2>
                        <div class="mb-2">
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700">
                                {{ editMode ? t('update_expense') : t('add_expense') }}
                            </button>
                            <button v-if="editMode" type="button" @click="resetForm" class="mx-2 px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-600">
                                {{ t('cancel') }}
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <input type="number" v-model="form.amount" :placeholder="t('amount')" class="border p-1 rounded">
                        <input type="text" v-model="form.expense_type" :placeholder="t('expense_type')" class="border p-1 rounded">
                        <input type="text" v-model="form.description" :placeholder="t('desc')" class="border p-1 rounded">
                        <input type="date" v-model="form.date" class="border p-1 rounded">
                    </div>
                
                </form>
            </div>

            <div class="bg-gray-200 p-4 rounded-md shadow-md">
                <table class="min-w-full bg-white border-collapse">
                    <thead>
                        <tr class="bg-gray-700 text-white">
                            <th class="py-1 px-2 border">#</th>
                            <th class="py-1 px-2 border">{{ t('amount') }}</th>
                            <th class="py-1 px-2 border">{{ t('expense_type') }}</th>
                            <th class="py-1 px-2 border">{{ t('desc') }}</th>
                            <th class="py-1 px-2 border">{{ t('expense_date') }}</th>
                            <th class="py-1 px-2 border hide-on-print">{{ t('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(expense, index) in expenses" :key="expense.id" class="text-center">
                            <td class="py-1 px-2 border">{{ index + 1 }}</td>
                            <td class="py-1 px-2 border">{{ formatCurrency(expense.amount, settings.currency) }}</td>
                            <td class="py-1 px-2 border">{{ expense.expense_type }}</td>
                            <td class="py-1 px-2 border">{{ expense.description.length > 50 ? expense.description.slice(0, 50) + '...' : expense.description }}</td>
                            <td class="py-1 px-2 border">{{ expense.date }}</td>
                            <td class="py-1 px-2 border hide-on-print">
                                <button @click="editExpense(expense)" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-700 mx-1">
                                    {{ t('update') }}
                                </button>
                                <button @click="openDeleteModal(expense.id)" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-700">
                                    {{ t('delete') }}
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

  <div class="mt-4 flex justify-center space-x-2 hide-on-print">
    <button 
        @click="goToPage(currentPage - 1)" 
        :disabled="currentPage === 1" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronRightIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronLeftIcon v-else class="h-5 w-5 text-gray-700" />
      </button>
      <span>{{ t('page') }} {{ currentPage }} {{ t('of') }} {{ totalPages }}</span>
      <button 
        @click="goToPage(currentPage + 1)" 
        :disabled="currentPage === totalPages" 
        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
        <ChevronLeftIcon v-if="locale==='fa'" class="h-5 w-5 text-gray-700" />
        <ChevronRightIcon v-else class="h-5 w-5 text-gray-700" />
      </button>
    </div>


<transition name="fade">
      <div
        v-if="deleteModalOpen"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30"
      >
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h2 class="text-xl font-bold mb-4">{{t('confirm_delete')}}</h2>
          <p>{{ t('confirm_message') }}</p>
          <div class="mt-4 flex justify-end space-x-4">
            <button
              @click="deleteExpense"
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
</template>


<style scoped>
@media print {
  body * {
  visibility: hidden;
  }

  #printableTable, #printableTable * {
    visibility: visible;
  }

  #printableTable{
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
  }

  .hide-on-print {
    display: none !important;
  }
}
</style>

