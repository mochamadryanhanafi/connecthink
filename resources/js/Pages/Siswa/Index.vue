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

const showSiswaModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const formSiswa = useForm({ nama_siswa: '', nis: '', kelas_id: '' });

const resetStates = () => {
    isEditing.value = false;
    editingId.value = null;
    formSiswa.reset();
    formSiswa.clearErrors();
};

const openCreateSiswa = () => { resetStates(); showSiswaModal.value = true; };
const openEditSiswa = (siswa) => {
    resetStates();
    isEditing.value = true;
    editingId.value = siswa.id;
    formSiswa.nama_siswa = siswa.nama_siswa;
    formSiswa.nis = siswa.nis;
    formSiswa.kelas_id = siswa.kelas_id;
    showSiswaModal.value = true;
};

const submitSiswa = () => {
    const action = isEditing.value ? formSiswa.put(route('siswa.update', editingId.value)) : formSiswa.post(route('siswa.store'));
    action.then(() => { if (!formSiswa.hasErrors) showSiswaModal.value = false; });
};

const deleteSiswa = (id) => {
    if(confirm('Hapus siswa ini?')) router.delete(route('siswa.destroy', id));
};
</script>

<template>
    <Head title="Data Siswa" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-2xl text-gray-800">Manajemen Siswa</h2>
                <button @click="openCreateSiswa" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow transition text-sm font-semibold">
                    + Tambah Siswa
                </button>
            </div>
        </template>

        <div class="py-12 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-indigo-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Kelas</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Siswa</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">NIS</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template v-for="kelas in schoolData" :key="kelas.id">
                                    <tr v-if="kelas.siswas.length === 0">
                                        <td class="px-6 py-4 font-bold bg-gray-50 text-gray-800">{{ kelas.nama_kelas }}</td>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-400 italic">Tidak ada siswa</td>
                                    </tr>
                                    <tr v-for="(siswa, index) in kelas.siswas" :key="siswa.id" class="hover:bg-indigo-50/30 transition">
                                        <td v-if="index === 0" :rowspan="kelas.siswas.length" class="px-6 py-4 bg-gray-50 align-top font-bold text-gray-800 border-r border-gray-100 w-1/4">
                                            {{ kelas.nama_kelas }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-700">{{ siswa.nama_siswa }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ siswa.nis }}</td>
                                        <td class="px-6 py-4 text-center space-x-2">
                                            <button @click="openEditSiswa(siswa)" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button>
                                            <button @click="deleteSiswa(siswa.id)" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="showSiswaModal" @close="showSiswaModal = false">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">{{ isEditing ? 'Edit' : 'Tambah' }} Siswa</h2>
                <div class="space-y-4">
                    <div>
                        <InputLabel value="Nama Siswa" />
                        <TextInput v-model="formSiswa.nama_siswa" class="w-full mt-1" />
                        <InputError :message="formSiswa.errors.nama_siswa" />
                    </div>
                    <div>
                        <InputLabel value="NIS" />
                        <TextInput v-model="formSiswa.nis" class="w-full mt-1" />
                        <InputError :message="formSiswa.errors.nis" />
                    </div>
                    <div>
                        <InputLabel value="Kelas" />
                        <select v-model="formSiswa.kelas_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                            <option value="" disabled>Pilih Kelas</option>
                            <option v-for="k in schoolData" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                        </select>
                        <InputError :message="formSiswa.errors.kelas_id" />
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <SecondaryButton @click="showSiswaModal = false">Batal</SecondaryButton>
                    <PrimaryButton @click="submitSiswa" :disabled="formSiswa.processing">{{ isEditing ? 'Simpan' : 'Tambah' }}</PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>