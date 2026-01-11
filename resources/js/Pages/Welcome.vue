<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Selamat Datang" />
    
    <div class="min-h-screen bg-gray-50 text-gray-700 selection:bg-indigo-500 selection:text-white flex flex-col">
        
        <nav class="w-full py-6 px-6 md:px-12 flex justify-between items-center max-w-7xl mx-auto">
            <div class="flex items-center gap-2">
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 text-white p-2 rounded-lg shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.499 5.221 69.17 69.17 0 00-2.658.813m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">SistemSekolah</span>
            </div>

            <div v-if="canLogin" class="flex items-center gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-full hover:bg-indigo-700 transition shadow-lg hover:shadow-indigo-200"
                >
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="text-gray-600 hover:text-indigo-600 font-semibold transition"
                    >
                        Masuk
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-5 py-2.5 bg-white text-indigo-600 border border-indigo-200 font-semibold rounded-full hover:bg-indigo-50 transition"
                    >
                        Daftar
                    </Link>
                </template>
            </div>
        </nav>

        <main class="flex-grow flex flex-col justify-center items-center px-6 relative overflow-hidden">
            <div class="absolute top-10 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-gradient-to-r from-purple-200 to-indigo-200 rounded-full blur-3xl opacity-30 -z-10"></div>

            <div class="max-w-4xl text-center mt-10 md:mt-0">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 text-sm font-semibold mb-6 border border-indigo-100">
                        
                </span>
                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                    Kelola Sekolah dengan <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Mudah & Terintegrasi</span>
                </h1>
                <p class="text-lg text-gray-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Platform manajemen akademik modern untuk memantau data siswa, guru, dan kelas dalam satu dashboard yang intuitif dan responsif.
                </p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300"
                    >
                        Buka Dashboard
                    </Link>
                    <template v-else>
                         <Link
                            :href="route('login')"
                            class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300"
                        >
                            Mulai Sekarang
                        </Link>
                        <a href="#features" class="px-8 py-4 bg-white text-gray-700 font-bold rounded-xl shadow-md border border-gray-100 hover:bg-gray-50 transition-all duration-300">
                            Pelajari Fitur
                        </a>
                    </template>
                </div>
            </div>

            <div id="features" class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto mt-24 mb-20">
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:border-indigo-100 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manajemen Siswa</h3>
                    <p class="text-gray-500 leading-relaxed">
                        Data siswa terpusat dengan pencatatan NIS, nama, dan pemetaan kelas yang akurat dan mudah diakses.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:border-purple-100 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.499 5.221 69.17 69.17 0 00-2.658.813m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manajemen Guru</h3>
                    <p class="text-gray-500 leading-relaxed">
                        Kelola data pengajar, NIP, dan penugasan wali kelas dalam satu sistem yang terintegrasi.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:border-indigo-100 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Manajemen Kelas</h3>
                    <p class="text-gray-500 leading-relaxed">
                        Pengaturan rombongan belajar yang fleksibel dan visualisasi data kelas yang informatif.
                    </p>
                </div>
            </div>
        </main>

        <footer class="py-8 bg-white border-t border-gray-100 text-center">
            <p class="text-sm text-gray-400">
                &copy; 2025 SistemSekolah. Dibuat dengan Laravel v{{ laravelVersion }} & PHP v{{ phpVersion }}
            </p>
        </footer>
    </div>
</template>