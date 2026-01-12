<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({ schoolData: Array });

// Fungsi Warna Kartu Dinamis
const getCardColor = (index) => {
    const colors = [
        'from-blue-500 to-blue-600 shadow-blue-200',
        'from-violet-500 to-violet-600 shadow-violet-200',
        'from-emerald-500 to-emerald-600 shadow-emerald-200',
        'from-amber-500 to-amber-600 shadow-amber-200',
        'from-rose-500 to-rose-600 shadow-rose-200',
    ];
    return colors[index % colors.length];
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12 bg-gray-50/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-gray-700 mb-6 px-1">Ringkasan Statistik Sekolah</h3>
                    
                    <div v-if="schoolData.length === 0" class="bg-white p-6 rounded-xl shadow text-center text-gray-500">
                        Belum ada data. Mulai dengan menambahkan <Link :href="route('kelas.index')" class="text-indigo-600 font-bold hover:underline">Kelas</Link>.
                    </div>

                    <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        <div v-for="(kelas, index) in schoolData" :key="'sum-'+kelas.id" 
                             class="bg-gradient-to-br p-6 rounded-2xl shadow-xl text-white transform hover:scale-105 transition-transform duration-300 relative overflow-hidden group"
                             :class="getCardColor(index)">
                            
                            <div class="relative z-10">
                                <h4 class="text-xl font-bold opacity-95">{{ kelas.nama_kelas }}</h4>
                                <div class="mt-4">
                                    <p class="text-4xl font-extrabold">{{ kelas.siswas.length }}</p>
                                    <p class="text-sm font-medium opacity-80 mt-1">Siswa Terdaftar</p>
                                </div>
                                <div class="mt-4 pt-4 border-t border-white/20 flex justify-between items-center">
                                    <span class="text-xs font-semibold bg-black/20 px-2 py-1 rounded">
                                        {{ kelas.gurus.length }} Guru
                                    </span>
                                    <Link :href="route('kelas.index')" class="text-xs hover:underline opacity-0 group-hover:opacity-100 transition-opacity">
                                        Lihat Detail &rarr;
                                    </Link>
                                </div>
                            </div>

                            <div class="absolute -right-6 -bottom-6 opacity-10 group-hover:opacity-20 transition-opacity">
                                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>