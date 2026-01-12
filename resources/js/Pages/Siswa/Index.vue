<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue'; 
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({ schoolData: Array });

const selectedClassId = ref(null); 

const filteredData = computed(() => {
    if (!selectedClassId.value) {
        return props.schoolData; 
    }
    return props.schoolData.filter(kelas => kelas.id === selectedClassId.value);
});

// --- State CRUD ---
const showSiswaModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const formSiswa = useForm({ nama_siswa: '', nis: '', kelas_id: '' });

// Reset & Handlers
const resetStates = () => {
    isEditing.value = false;
    editingId.value = null;
    formSiswa.reset();
    formSiswa.clearErrors();
};

const openCreateSiswa = () => { 
    resetStates(); 
    // Jika sedang memilih kelas tertentu, otomatis isi dropdown kelas
    if(selectedClassId.value) formSiswa.kelas_id = selectedClassId.value;
    showSiswaModal.value = true; 
};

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
    const options = {
        onSuccess: () => {
            showSiswaModal.value = false;
            formSiswa.reset();
        }
    };

    if (isEditing.value) {
        formSiswa.put(route('siswa.update', editingId.value), options);
    } else {
        formSiswa.post(route('siswa.store'), options);
    }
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
                <button @click="openCreateSiswa" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Siswa
                </button>
            </div>
        </template>

        <div class="py-8 bg-gray-50 min-h-screen px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-6 max-w-7xl mx-auto">
                
                <div class="w-full md:w-1/4 flex-shrink-0">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                        <div class="p-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wider">Pilih Kelas</h3>
                        </div>
                        <div class="max-h-[80vh] overflow-y-auto">
                            <ul class="divide-y divide-gray-100">
                                <li>
                                    <button 
                                        @click="selectedClassId = null"
                                        class="w-full text-left px-4 py-3 text-sm font-medium transition-colors flex justify-between items-center"
                                        :class="selectedClassId === null ? 'bg-indigo-50 text-indigo-700 border-l-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 border-l-4 border-transparent'"
                                    >
                                        <span>Semua Kelas</span>
                                        <span class="bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs">Total</span>
                                    </button>
                                </li>
                                <li v-for="kelas in schoolData" :key="'nav-'+kelas.id">
                                    <button 
                                        @click="selectedClassId = kelas.id"
                                        class="w-full text-left px-4 py-3 text-sm font-medium transition-colors flex justify-between items-center"
                                        :class="selectedClassId === kelas.id ? 'bg-indigo-50 text-indigo-700 border-l-4 border-indigo-500' : 'text-gray-600 hover:bg-gray-50 border-l-4 border-transparent'"
                                    >
                                        <span>{{ kelas.nama_kelas }}</span>
                                        <span class="py-0.5 px-2 rounded-full text-xs" 
                                              :class="selectedClassId === kelas.id ? 'bg-indigo-200 text-indigo-800' : 'bg-gray-100 text-gray-500'">
                                            {{ kelas.siswas.length }}
                                        </span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-3/4">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden min-h-[500px]">
                        <div class="p-5 border-b border-gray-200 flex justify-between items-center bg-white">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">
                                    {{ selectedClassId ? schoolData.find(k => k.id === selectedClassId)?.nama_kelas : 'Semua Data Siswa' }}
                                </h3>
                                <p class="text-sm text-gray-500">Menampilkan daftar siswa terdaftar</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th v-if="!selectedClassId" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-1/4">Kelas</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <template v-for="kelas in filteredData" :key="kelas.id">
                                        <tr v-if="kelas.siswas.length === 0">
                                            <td v-if="!selectedClassId" class="px-6 py-4 font-bold bg-gray-50 text-gray-800">{{ kelas.nama_kelas }}</td>
                                            <td :colspan="!selectedClassId ? 3 : 3" class="px-6 py-6 text-center text-gray-400 italic bg-gray-50/20">
                                                Belum ada siswa
                                            </td>
                                        </tr>

                                        <tr v-for="(siswa, index) in kelas.siswas" :key="siswa.id" class="group hover:bg-indigo-50/30 transition-colors">
                                            <td v-if="!selectedClassId && index === 0" :rowspan="kelas.siswas.length" class="px-6 py-4 bg-gray-50/30 align-top font-bold text-gray-800 border-r border-gray-100">
                                                {{ kelas.nama_kelas }}
                                            </td>
                                            
                                            <td class="px-6 py-4 text-sm font-medium text-gray-700 group-hover:text-indigo-700">{{ siswa.nama_siswa }}</td>
                                            <td class="px-6 py-4 text-sm font-mono text-gray-500">{{ siswa.nis }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <button @click="openEditSiswa(siswa)" class="p-1.5 text-indigo-600 hover:bg-indigo-50 rounded" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                    </button>
                                                    <button @click="deleteSiswa(siswa.id)" class="p-1.5 text-red-600 hover:bg-red-50 rounded" title="Hapus">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                         <div v-if="filteredData.length === 0 || (selectedClassId && filteredData[0].siswas.length === 0)" class="p-12 text-center text-gray-400">
                            <p>Data tidak tersedia untuk kelas ini.</p>
                        </div>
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
                        <select v-model="formSiswa.kelas_id" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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