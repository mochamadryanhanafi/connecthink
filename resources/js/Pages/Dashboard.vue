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

const props = defineProps({
    schoolData: Array
});

// State
const showKelasModal = ref(false);
const showGuruModal = ref(false);
const showSiswaModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

// Forms
const formKelas = useForm({ nama_kelas: '' });
const formGuru = useForm({ nama_guru: '', nip: '', kelas_id: '' });
const formSiswa = useForm({ nama_siswa: '', nis: '', kelas_id: '' });

// --- Helper Functions ---

// Fungsi Reset State
const resetStates = () => {
    isEditing.value = false;
    editingId.value = null;
    formKelas.reset();
    formGuru.reset();
    formSiswa.reset();
    formKelas.clearErrors();
    formGuru.clearErrors();
    formSiswa.clearErrors();
};

// Fungsi Warna Kartu Dinamis
const getCardColor = (index) => {
    const colors = [
        'from-blue-500 to-blue-600 shadow-blue-200',
        'from-violet-500 to-violet-600 shadow-violet-200',
        'from-emerald-500 to-emerald-600 shadow-emerald-200',
        'from-amber-500 to-amber-600 shadow-amber-200',
        'from-rose-500 to-rose-600 shadow-rose-200',
        'from-cyan-500 to-cyan-600 shadow-cyan-200',
    ];
    return colors[index % colors.length];
};

// --- Handlers ---

// Kelas Handlers
const openCreateKelas = () => { resetStates(); showKelasModal.value = true; };
const openEditKelas = (kelas) => {
    resetStates();
    isEditing.value = true;
    editingId.value = kelas.id;
    formKelas.nama_kelas = kelas.nama_kelas;
    showKelasModal.value = true;
};
const submitKelas = () => {
    const action = isEditing.value ? formKelas.put(route('kelas.update', editingId.value)) : formKelas.post(route('kelas.store'));
    action.then(() => { if (!formKelas.hasErrors) showKelasModal.value = false; });
};
const deleteKelas = (id) => {
    if(confirm('Hapus kelas ini beserta seluruh isinya?')) router.delete(route('kelas.destroy', id));
};

// Guru Handlers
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

// Siswa Handlers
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
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 leading-tight">Dashboard Sekolah</h2>
                    <p class="text-sm text-gray-500 mt-1">Kelola data akademik dengan mudah dan efisien</p>
                </div>
                
                <div class="flex flex-wrap gap-3 justify-center md:justify-end w-full md:w-auto">
                    <button @click="openCreateKelas" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 text-sm font-semibold flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Kelas
                    </button>
                    <button @click="openCreateGuru" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 px-4 py-2 rounded-lg shadow-sm hover:shadow-md transition-all duration-300 text-sm font-semibold flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Tambah Guru
                    </button>
                    <button @click="openCreateSiswa" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 px-4 py-2 rounded-lg shadow-sm hover:shadow-md transition-all duration-300 text-sm font-semibold flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Tambah Siswa
                    </button>
                </div>
            </div>
        </template>

        <div class="py-12 bg-gray-50/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div v-if="schoolData.length > 0">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 px-1">Ringkasan Jumlah Siswa</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div v-for="(kelas, index) in schoolData" :key="'sum-'+kelas.id" 
                             class="bg-gradient-to-br p-5 rounded-2xl shadow-lg text-white transform hover:scale-105 transition-transform duration-300"
                             :class="getCardColor(index)">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-lg font-bold opacity-90">{{ kelas.nama_kelas }}</h4>
                                    <p class="text-3xl font-extrabold mt-1">{{ kelas.siswas.length }}</p>
                                    <p class="text-xs opacity-75 mt-1 font-medium">Siswa Terdaftar</p>
                                </div>
                                <div class="bg-white/20 p-2 rounded-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-md shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">Belum ada data kelas. Silakan tambahkan kelas terlebih dahulu.</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transition-shadow duration-300 hover:shadow-2xl">
                    <div class="p-6 bg-gradient-to-r from-indigo-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-extrabold text-indigo-900 flex items-center">
                            <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </span>
                            Data Siswa & Kelas
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="bg-gray-50/80">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIS</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <template v-for="kelas in schoolData" :key="'k5-'+kelas.id">
                                    <tr v-if="kelas.siswas.length === 0" class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 bg-gray-50/30 align-top w-1/4">
                                            <div class="font-bold text-gray-800 text-base">{{ kelas.nama_kelas }}</div>
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                <button @click="openEditKelas(kelas)" class="px-2 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100 transition-colors">Edit Kelas</button>
                                                <button @click="deleteKelas(kelas.id)" class="px-2 py-1 text-xs font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-colors">Hapus</button>
                                            </div>
                                        </td>
                                        <td colspan="3" class="px-6 py-8 text-center text-gray-400 italic bg-gray-50/10">
                                            Belum ada siswa terdaftar di kelas ini
                                        </td>
                                    </tr>
                                    <tr v-for="(siswa, index) in kelas.siswas" :key="'s5-'+siswa.id" class="group hover:bg-indigo-50/30 transition-colors duration-200">
                                        <td v-if="index === 0" :rowspan="kelas.siswas.length" class="px-6 py-4 bg-gray-50/30 align-top border-r border-gray-100 w-1/4">
                                            <div class="font-bold text-gray-800 text-base sticky top-4">{{ kelas.nama_kelas }}</div>
                                            <div class="mt-3 flex flex-wrap gap-2 sticky top-10">
                                                <button @click="openEditKelas(kelas)" class="px-3 py-1 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-full hover:bg-indigo-100 transition-all shadow-sm">Edit Kelas</button>
                                                <button @click="deleteKelas(kelas.id)" class="px-3 py-1 text-xs font-medium text-pink-600 bg-pink-50 rounded-full hover:bg-pink-100 transition-all shadow-sm">Hapus</button>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-700 group-hover:text-indigo-700 transition-colors">{{ siswa.nama_siswa }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ siswa.nis }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                                <button @click="openEditSiswa(siswa)" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="Edit Siswa">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>
                                                <button @click="deleteSiswa(siswa.id)" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Siswa">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transition-shadow duration-300 hover:shadow-2xl">
                    <div class="p-6 bg-gradient-to-r from-purple-50 to-white border-b border-gray-100">
                        <h3 class="text-lg font-extrabold text-purple-900 flex items-center">
                            <span class="bg-purple-100 text-purple-600 p-2 rounded-lg mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </span>
                            Data Guru
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="bg-gray-50/80">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas (Wali)</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Guru</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIP</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <template v-for="kelas in schoolData" :key="'k6-'+kelas.id">
                                    <tr v-if="kelas.gurus.length === 0" class="hover:bg-gray-50/50">
                                        <td class="px-6 py-4 bg-gray-50/30 align-top">
                                            <div class="font-bold text-gray-800">{{ kelas.nama_kelas }}</div>
                                        </td>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-400 italic">
                                            -
                                        </td>
                                    </tr>
                                    <tr v-for="(guru, index) in kelas.gurus" :key="'g6-'+guru.id" class="group hover:bg-purple-50/30 transition-colors duration-200">
                                        <td v-if="index === 0" :rowspan="kelas.gurus.length" class="px-6 py-4 bg-gray-50/30 align-top border-r border-gray-100">
                                            <div class="font-bold text-gray-800">{{ kelas.nama_kelas }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-700 group-hover:text-purple-700 transition-colors">{{ guru.nama_guru }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ guru.nip }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                                <button @click="openEditGuru(guru)" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>
                                                <button @click="deleteGuru(guru.id)" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200 opacity-90 hover:opacity-100 transition-opacity">
                    <div class="p-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Ringkasan Data (View Only)</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase w-1/3">Daftar Guru</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase w-1/3">Daftar Siswa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="kelas in schoolData" :key="'k7-'+kelas.id" class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 align-top font-bold text-gray-700 bg-gray-50/50">{{ kelas.nama_kelas }}</td>
                                    <td class="px-6 py-4 align-top">
                                        <ul v-if="kelas.gurus.length" class="space-y-1">
                                            <li v-for="g in kelas.gurus" :key="g.id" class="text-sm text-gray-600 flex items-center">
                                                <span class="w-1.5 h-1.5 bg-purple-400 rounded-full mr-2"></span>{{ g.nama_guru }}
                                            </li>
                                        </ul>
                                        <span v-else class="text-xs text-gray-300 italic">Kosong</span>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <ul v-if="kelas.siswas.length" class="space-y-1">
                                            <li v-for="s in kelas.siswas" :key="s.id" class="text-sm text-gray-600 flex items-center">
                                                <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full mr-2"></span>{{ s.nama_siswa }}
                                            </li>
                                        </ul>
                                        <span v-else class="text-xs text-gray-300 italic">Kosong</span>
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
                    <TextInput id="nama_kelas" v-model="formKelas.nama_kelas" class="mt-1 block w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" autofocus placeholder="Contoh: XII IPA 1" />
                    <InputError :message="formKelas.errors.nama_kelas" class="mt-2" />
                </div>
                <div class="mt-8 flex justify-end space-x-3">
                    <SecondaryButton @click="showKelasModal = false">Batal</SecondaryButton>
                    <PrimaryButton class="bg-indigo-600 hover:bg-indigo-700" :disabled="formKelas.processing" @click="submitKelas">
                        {{ isEditing ? 'Simpan Perubahan' : 'Buat Kelas' }}
                    </PrimaryButton>
                </div>
            </div>
        </Modal>

        <Modal :show="showGuruModal" @close="showGuruModal = false">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">{{ isEditing ? 'Edit' : 'Tambah' }} Guru</h2>
                <div class="space-y-5">
                    <div>
                        <InputLabel for="nama_guru" value="Nama Lengkap" />
                        <TextInput id="nama_guru" v-model="formGuru.nama_guru" class="mt-1 block w-full rounded-lg" placeholder="Nama Guru" />
                        <InputError :message="formGuru.errors.nama_guru" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="nip" value="NIP" />
                        <TextInput id="nip" v-model="formGuru.nip" class="mt-1 block w-full rounded-lg" placeholder="Nomor Induk Pegawai" />
                        <InputError :message="formGuru.errors.nip" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="kelas_id_guru" value="Wali Kelas (Opsional)" />
                        <select id="kelas_id_guru" v-model="formGuru.kelas_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm">
                            <option value="">-- Pilih Kelas --</option>
                            <option v-for="k in schoolData" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                        </select>
                        <InputError :message="formGuru.errors.kelas_id" class="mt-2" />
                    </div>
                </div>
                <div class="mt-8 flex justify-end space-x-3">
                    <SecondaryButton @click="showGuruModal = false">Batal</SecondaryButton>
                    <PrimaryButton class="bg-indigo-600 hover:bg-indigo-700" :disabled="formGuru.processing" @click="submitGuru">
                        {{ isEditing ? 'Simpan Perubahan' : 'Simpan Data' }}
                    </PrimaryButton>
                </div>
            </div>
        </Modal>

        <Modal :show="showSiswaModal" @close="showSiswaModal = false">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">{{ isEditing ? 'Edit' : 'Tambah' }} Siswa</h2>
                <div class="space-y-5">
                    <div>
                        <InputLabel for="nama_siswa" value="Nama Lengkap" />
                        <TextInput id="nama_siswa" v-model="formSiswa.nama_siswa" class="mt-1 block w-full rounded-lg" placeholder="Nama Siswa" />
                        <InputError :message="formSiswa.errors.nama_siswa" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="nis" value="NIS" />
                        <TextInput id="nis" v-model="formSiswa.nis" class="mt-1 block w-full rounded-lg" placeholder="Nomor Induk Siswa" />
                        <InputError :message="formSiswa.errors.nis" class="mt-2" />
                    </div>
                    <div>
                        <InputLabel for="kelas_id_siswa" value="Kelas" />
                        <select id="kelas_id_siswa" v-model="formSiswa.kelas_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm">
                            <option value="" disabled>-- Pilih Kelas --</option>
                            <option v-for="k in schoolData" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                        </select>
                        <InputError :message="formSiswa.errors.kelas_id" class="mt-2" />
                    </div>
                </div>
                <div class="mt-8 flex justify-end space-x-3">
                    <SecondaryButton @click="showSiswaModal = false">Batal</SecondaryButton>
                    <PrimaryButton class="bg-indigo-600 hover:bg-indigo-700" :disabled="formSiswa.processing" @click="submitSiswa">
                        {{ isEditing ? 'Simpan Perubahan' : 'Simpan Data' }}
                    </PrimaryButton>
                </div>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>