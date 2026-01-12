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

// --- Filter Logic ---
const selectedClassId = ref(null);

const filteredData = computed(() => {
    if (!selectedClassId.value) return props.schoolData;
    return props.schoolData.filter(kelas => kelas.id === selectedClassId.value);
});

// --- CRUD Logic ---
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

const openCreateGuru = () => { 
    resetStates();
    if(selectedClassId.value) formGuru.kelas_id = selectedClassId.value;
    showGuruModal.value = true; 
};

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
    const options = {
        onSuccess: () => {
            showGuruModal.value = false;
            formGuru.reset();
        }
    };

    if (isEditing.value) {
        formGuru.put(route('guru.update', editingId.value), options);
    } else {
        formGuru.post(route('guru.store'), options);
    }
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
                <button @click="openCreateGuru" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Guru
                </button>
            </div>
        </template>

        <div class="py-8 bg-gray-50 min-h-screen px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-6 max-w-7xl mx-auto">
                
                <div class="w-full md:w-1/4 flex-shrink-0">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                        <div class="p-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wider">Filter Wali Kelas</h3>
                        </div>
                        <div class="max-h-[80vh] overflow-y-auto">
                            <ul class="divide-y divide-gray-100">
                                <li>
                                    <button 
                                        @click="selectedClassId = null"
                                        class="w-full text-left px-4 py-3 text-sm font-medium transition-colors flex justify-between items-center"
                                        :class="selectedClassId === null ? 'bg-purple-50 text-purple-700 border-l-4 border-purple-500' : 'text-gray-600 hover:bg-gray-50 border-l-4 border-transparent'"
                                    >
                                        <span>Semua Guru</span>
                                    </button>
                                </li>
                                <li v-for="kelas in schoolData" :key="'nav-g-'+kelas.id">
                                    <button 
                                        @click="selectedClassId = kelas.id"
                                        class="w-full text-left px-4 py-3 text-sm font-medium transition-colors flex justify-between items-center"
                                        :class="selectedClassId === kelas.id ? 'bg-purple-50 text-purple-700 border-l-4 border-purple-500' : 'text-gray-600 hover:bg-gray-50 border-l-4 border-transparent'"
                                    >
                                        <span>{{ kelas.nama_kelas }}</span>
                                        <span v-if="kelas.gurus.length > 0" class="w-2 h-2 rounded-full bg-green-400"></span>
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
                                    {{ selectedClassId ? 'Wali Kelas ' + schoolData.find(k => k.id === selectedClassId)?.nama_kelas : 'Semua Data Guru' }}
                                </h3>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-purple-50">
                                    <tr>
                                        <th v-if="!selectedClassId" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase w-1/4">Kelas (Wali)</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Guru</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">NIP</th>
                                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <template v-for="kelas in filteredData" :key="kelas.id">
                                        <tr v-if="kelas.gurus.length === 0">
                                            <td v-if="!selectedClassId" class="px-6 py-4 font-bold bg-gray-50 text-gray-800">{{ kelas.nama_kelas }}</td>
                                            <td :colspan="!selectedClassId ? 3 : 3" class="px-6 py-6 text-center text-gray-400 italic bg-gray-50/20">
                                                Belum ada wali kelas
                                            </td>
                                        </tr>

                                        <tr v-for="(guru, index) in kelas.gurus" :key="guru.id" class="group hover:bg-purple-50/30 transition-colors">
                                            <td v-if="!selectedClassId && index === 0" :rowspan="kelas.gurus.length" class="px-6 py-4 bg-gray-50/30 align-top font-bold text-gray-800 border-r border-gray-100">
                                                {{ kelas.nama_kelas }}
                                            </td>
                                            <td class="px-6 py-4 text-sm font-medium text-gray-700">{{ guru.nama_guru }}</td>
                                            <td class="px-6 py-4 text-sm font-mono text-gray-500">{{ guru.nip }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex justify-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <button @click="openEditGuru(guru)" class="p-1.5 text-purple-600 hover:bg-purple-50 rounded">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                    </button>
                                                    <button @click="deleteGuru(guru.id)" class="p-1.5 text-red-600 hover:bg-red-50 rounded">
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
                        <select v-model="formGuru.kelas_id" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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