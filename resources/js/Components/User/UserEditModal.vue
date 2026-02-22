<template>
    <div v-if="isOpen" class="fixed inset-0 flex items-center justify-center z-50 bg-gray-800 bg-opacity-50">
        <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-lg">
            <h2 class="text-2xl font-semibold mb-4">Edit User</h2>
            <form @submit.prevent="updateUser">
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700" for="name">Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        id="name"
                        class="border rounded w-full px-4 py-2 transition duration-200 focus:outline-none focus:ring focus:ring-blue-300"
                        required
                    />
                </div>
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700" for="email">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        id="email"
                        class="border rounded w-full px-4 py-2 transition duration-200 focus:outline-none focus:ring focus:ring-blue-300"
                        required
                    />
                </div>
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700" for="new-password">New Password</label>
                    <input
                        v-model="form.new_password"
                        type="password"
                        id="new-password"
                        class="border rounded w-full px-4 py-2 transition duration-200 focus:outline-none focus:ring focus:ring-blue-300"
                    />
                </div>
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700" for="new-password">Confirm Password</label>
                    <input
                        v-model="form.confirm_password"
                        type="password"
                        id="confirm-password"
                        class="border rounded w-full px-4 py-2 transition duration-200 focus:outline-none focus:ring focus:ring-blue-300"
                    />
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="close" class="mr-2 text-gray-600 bg-gray-200 hover:bg-gray-300 rounded px-4 py-2 transition">Cancel</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded transition duration-200 hover:bg-blue-700">Update</button>
                </div>
            </form>
            <p v-if="error" class="text-red-600 mt-2">{{ error }}</p>
        </div>
    </div>
</template>


<style scoped>
.fixed {
    position: fixed;
}
</style>


<script setup>
import { ref, watch } from 'vue';

// Function to get CSRF token
const getCsrfToken = () => {
    const token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : '';
};

const props = defineProps({
    user: Object,
    isOpen: Boolean,
    close: Function,
});

const form = ref({
    name: '',
    email: '',
    new_password: '',
    confirm_password: '',
});

const error = ref('');

// Watch user prop to initialize form
watch(() => props.user, (newUser) => {
    if (newUser) {
        form.value.name = newUser.name;
        form.value.email = newUser.email;
        form.value.new_password = '';
        form.value.confirm_password = '';
        error.value = ''; // Reset error on new user load
    }
});

// Function to update user
const updateUser = async () => {
    const csrfToken = getCsrfToken();
    try {
        const response = await fetch(`http://localhost:8000/api/companies/${props.user.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken, // Pass CSRF token
            },
            body: JSON.stringify({
                name: form.value.name,
                email: form.value.email,
                password: form.value.new_password || undefined,
            }),
            credentials: 'same-origin', // Ensure cookies are sent for session
        });

        console.log(response),


        console.log("Response status:", response.status);

        if (!response.ok) {
            const data = await response.json().catch(() => ({
                message: `Unexpected server error: ${response.status}`,
            }));
            error.value = data.message || "Failed to update user";
            console.error("Server response error:", error.value);
            return;
        }

        console.log("User updated successfully!");
        close();
    } catch (err) {
        console.error("Error during fetch:", err);
        error.value = "An unexpected error occurred.";
    }
};


</script>



<style scoped>
.fixed {
    position: fixed;
}
</style>
