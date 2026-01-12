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

const showGuruModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const formGuru = useForm({ nama_guru: '', nip: '', kelas_id: '' });

const resetStates = () => {
    isEditing.value = false;
    editingId.value = null;
    formGuru.reset();
    formGuru.clearErrors();
};

const openCreateGuru = () => { resetStates(); showGuruModal.value = true; };
const openEditGuru = (guru) => {
    resetStates();
    isEditing.value = true;
    editingId.value = guru.id;
    formGuru.nama_guru = guru.nama_guru;
    formGuru.nip = guru.nip;
    formGuru.kelas_id = guru.kelas_id;
    showGuruModal.value = true;
};

const submitGuru = () => {
    const action = isEditing.value ? formGuru.put(route('guru.update', editingId.value)) : formGuru.post(route('guru.store'));
    action.then(() => { if (!formGuru.hasErrors) showGuruModal.value = false; });
};

const deleteGuru = (id) => {
    if(confirm('Hapus guru ini?')) router.delete(route('guru.destroy', id));
};
</script>

<template>
    <Head title="Data Guru" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-2xl text-gray-800">Manajemen Guru</h2>
                <button @click="openCreateGuru" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg shadow transition text-sm font-semibold">
                    + Tambah Guru
                </button>
            </div>
        </template>

        <div class="py-12 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-purple-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Kelas (Wali)</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Guru</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">NIP</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template v-for="kelas in schoolData" :key="kelas.id">
                                    <tr v-if="kelas.gurus.length === 0">
                                        <td class="px-6 py-4 font-bold bg-gray-50 text-gray-800">{{ kelas.nama_kelas }}</td>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-400 italic">Tidak ada guru</td>
                                    </tr>
                                    <tr v-for="(guru, index) in kelas.gurus" :key="guru.id" class="hover:bg-purple-50/30 transition">
                                        <td v-if="index === 0" :rowspan="kelas.gurus.length" class="px-6 py-4 bg-gray-50 align-top font-bold text-gray-800 border-r border-gray-100 w-1/4">
                                            {{ kelas.nama_kelas }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-700">{{ guru.nama_guru }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ guru.nip }}</td>
                                        <td class="px-6 py-4 text-center space-x-2">
                                            <button @click="openEditGuru(guru)" class="text-purple-600 hover:text-purple-800 text-sm font-medium">Edit</button>
                                            <button @click="deleteGuru(guru.id)" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="showGuruModal" @close="showGuruModal = false">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">{{ isEditing ? 'Edit' : 'Tambah' }} Guru</h2>
                <div class="space-y-4">
                    <div>
                        <InputLabel value="Nama Guru" />
                        <TextInput v-model="formGuru.nama_guru" class="w-full mt-1" />
                        <InputError :message="formGuru.errors.nama_guru" />
                    </div>
                    <div>
                        <InputLabel value="NIP" />
                        <TextInput v-model="formGuru.nip" class="w-full mt-1" />
                        <InputError :message="formGuru.errors.nip" />
                    </div>
                    <div>
                        <InputLabel value="Wali Kelas" />
                        <select v-model="formGuru.kelas_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                            <option value="">Pilih Kelas</option>
                            <option v-for="k in schoolData" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                        </select>
                        <InputError :message="formGuru.errors.kelas_id" />
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <SecondaryButton @click="showGuruModal = false">Batal</SecondaryButton>
                    <PrimaryButton @click="submitGuru" :disabled="formGuru.processing">{{ isEditing ? 'Simpan' : 'Tambah' }}</PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>