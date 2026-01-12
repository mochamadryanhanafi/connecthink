<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue'; 
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({ schoolData: Array });

// --- State ---
const showKelasModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const formKelas = useForm({ nama_kelas: '' });

// --- Helper Reset ---
const resetStates = () => {
    isEditing.value = false;
    editingId.value = null;
    formKelas.reset();
    formKelas.clearErrors();
};

// --- Handlers ---
const openCreateKelas = () => { resetStates(); showKelasModal.value = true; };

const openEditKelas = (kelas) => {
    resetStates();
    isEditing.value = true;
    editingId.value = kelas.id;
    formKelas.nama_kelas = kelas.nama_kelas;
    showKelasModal.value = true;
};

const submitKelas = () => {
    const options = {
        onSuccess: () => {
            showKelasModal.value = false; 
            formKelas.reset();            
        },
        onError: () => {
        }
    };

    if (isEditing.value) {
        formKelas.put(route('kelas.update', editingId.value), options);
    } else {
        formKelas.post(route('kelas.store'), options);
    }
};

const deleteKelas = (id) => {
    if(confirm('PERINGATAN: Menghapus kelas akan menghapus data Siswa di dalamnya dan melepas relasi Guru. Lanjutkan?')) {
        router.delete(route('kelas.destroy', id));
    }
};
</script>

<template>
    <Head title="Manajemen Kelas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-2xl text-gray-800">Manajemen Kelas</h2>
                <button @click="openCreateKelas" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2 rounded-lg shadow hover:shadow-lg transition font-semibold text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kelas Baru
                </button>
            </div>
        </template>

        <div class="py-12 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Kelas Aktif</h3>
                        <span class="text-xs font-medium bg-gray-200 text-gray-600 px-2 py-1 rounded-full">Total: {{ schoolData.length }} Kelas</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-10">No</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Kelas</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Total Siswa</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Total Guru</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr v-for="(kelas, index) in schoolData" :key="kelas.id" class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ kelas.nama_kelas }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ kelas.siswas.length }} Siswa
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ kelas.gurus.length }} Guru
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-3">
                                            <button @click="openEditKelas(kelas)" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md transition-colors">
                                                Edit
                                            </button>
                                            <button @click="deleteKelas(kelas.id)" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <tr v-if="schoolData.length === 0">
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                            <span class="text-sm italic">Belum ada data kelas. Silakan tambahkan kelas baru.</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <Modal :show="showKelasModal" @close="showKelasModal = false">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">{{ isEditing ? 'Edit' : 'Tambah' }} Kelas</h2>
                <div>
                    <InputLabel for="nama_kelas" value="Nama Kelas" />
                    <TextInput id="nama_kelas" v-model="formKelas.nama_kelas" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" autofocus placeholder="Contoh: X RPL 1" />
                    <InputError :message="formKelas.errors.nama_kelas" class="mt-2" />
                </div>
                <div class="mt-8 flex justify-end space-x-3">
                    <SecondaryButton @click="showKelasModal = false">Batal</SecondaryButton>
                    <PrimaryButton @click="submitKelas" :disabled="formKelas.processing" class="bg-indigo-600 hover:bg-indigo-700">
                        {{ isEditing ? 'Simpan Perubahan' : 'Simpan Data' }}
                    </PrimaryButton>
                </div>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>