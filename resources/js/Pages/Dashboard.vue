<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue'; 
import { Head, useForm, router, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    schoolData: Array
});

// --- State ---
const showKelasModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

// --- Forms ---
// Kita hanya butuh Form Kelas di sini, karena Siswa & Guru sudah punya halaman sendiri
const formKelas = useForm({ nama_kelas: '' });

// --- Helper Functions ---
const resetStates = () => {
    isEditing.value = false;
    editingId.value = null;
    formKelas.reset();
    formKelas.clearErrors();
};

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

// --- Handlers (Hanya Kelas) ---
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
    // Konfirmasi lebih tegas karena menghapus kelas berisiko
    if(confirm('PERINGATAN: Menghapus kelas akan menghapus data Siswa di dalamnya dan melepas relasi Guru. Lanjutkan?')) {
        router.delete(route('kelas.destroy', id));
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 leading-tight">Dashboard Sekolah</h2>
                    <p class="text-sm text-gray-500 mt-1">Ringkasan data dan Manajemen Kelas</p>
                </div>
                
                <div class="flex flex-wrap gap-3 justify-center md:justify-end w-full md:w-auto">
                    <button @click="openCreateKelas" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 text-sm font-semibold flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Kelas Baru
                    </button>
                </div>
            </div>
        </template>

        <div class="py-12 bg-gray-50/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div v-if="schoolData.length > 0">
                    <div class="flex justify-between items-center mb-4 px-1">
                        <h3 class="text-lg font-bold text-gray-700">Statistik Siswa per Kelas</h3>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div v-for="(kelas, index) in schoolData" :key="'sum-'+kelas.id" 
                             class="bg-gradient-to-br p-5 rounded-2xl shadow-lg text-white transform hover:scale-105 transition-transform duration-300 relative overflow-hidden"
                             :class="getCardColor(index)">
                             <div class="absolute -right-4 -bottom-4 opacity-20">
                                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                             </div>

                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <h4 class="text-lg font-bold opacity-95">{{ kelas.nama_kelas }}</h4>
                                    <div class="flex items-baseline gap-1 mt-2">
                                        <p class="text-3xl font-extrabold">{{ kelas.siswas.length }}</p>
                                        <span class="text-xs font-medium opacity-80">Siswa</span>
                                    </div>
                                    <div class="mt-2 text-xs bg-white/20 inline-block px-2 py-1 rounded-md">
                                        {{ kelas.gurus.length }} Guru Pengajar
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transition-shadow duration-300 hover:shadow-2xl">
                    <div class="p-6 bg-white border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-extrabold text-gray-800 flex items-center">
                            <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </span>
                            Manajemen Data Kelas
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="bg-gray-50/80">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Kelas</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Total Siswa</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Total Guru</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr v-for="kelas in schoolData" :key="'manage-'+kelas.id" class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ kelas.nama_kelas }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-700">
                                            {{ kelas.siswas.length }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-purple-100 text-purple-700">
                                            {{ kelas.gurus.length }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center space-x-2">
                                            <button @click="openEditKelas(kelas)" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-100 transition">
                                                Edit
                                            </button>
                                            <button @click="deleteKelas(kelas.id)" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="schoolData.length === 0">
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">
                                        Belum ada data kelas. Silakan tambah kelas baru.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200 opacity-90 hover:opacity-100 transition-opacity">
                    <div class="p-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Detail Persebaran Data (View Only)</h3>
                        <div class="space-x-2 text-xs">
                            <Link :href="route('siswa.index')" class="text-indigo-600 hover:underline">Kelola Siswa &rarr;</Link>
                            <span class="text-gray-300">|</span>
                            <Link :href="route('guru.index')" class="text-purple-600 hover:underline">Kelola Guru &rarr;</Link>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase w-1/4">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase w-1/3">Daftar Guru</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase w-1/3">Daftar Siswa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="kelas in schoolData" :key="'view-'+kelas.id" class="hover:bg-gray-50 transition-colors">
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

    </AuthenticatedLayout>
</template>