<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref, computed, onMounted, watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';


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

//=====================================================
const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header className="mb-8">
                <h2 className="text-2xl font-bold text-red-900 mb-2">{{ $t('acountDelete.title') }}</h2>
                <p className="text-red-600">
                    {{ $t('acountDelete.description') }}
                </p>
            </header>

            <div className="bg-red-50 p-6 rounded-xl border border-red-200">
                <p className="text-red-800 mb-6">
                    {{ $t('acountDelete.warning') }}
                </p>

                <DangerButton
                    @click="confirmUserDeletion"
                    class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition"
                >
                    {{ $t('acountDelete.button') }}
                </DangerButton>
            </div>


        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="text-center mb-6 p-8 bg-white">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg className="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 className="text-xl font-bold text-gray-900 mb-2">{{ $t('acountDelete.modal_title') }}</h3>
                <p className="text-gray-600">
                    {{ $t('acountDelete.modal_text') }}
                </p>

                <div class="mt-6">
                    <InputLabel for="password" :value="$t('password_update.label')" class="block text-sm font-medium text-gray-800 mb-2" />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                        placeholder="Password"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-1 text-sm text-red-500" />
                </div>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal" class="px-5 py-2.5 mx-2 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition"> 
                        {{ $t('common.cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        {{ form.processing ? $t('common.deleting') : $t('common.delete') }}
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
