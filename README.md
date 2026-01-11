# Sistem Informasi Manajemen Sekolah (School Management System)

Aplikasi manajemen data sekolah berbasis web yang dibangun menggunakan **Laravel** dan **Vue.js (Inertia.js)**. Aplikasi ini dirancang dengan standar arsitektur perangkat lunak modern, menerapkan prinsip **SOLID**, **Clean Architecture**, dan jaminan integritas data **ACID**.

## Fitur Utama

1.  **Otentikasi Pengguna**: Sistem Login dan Logout yang aman (Laravel Breeze).
2.  **Manajemen Kelas (CRUD)**: Tambah, edit, dan hapus data kelas.
3.  **Manajemen Guru (CRUD)**: Kelola data guru, NIP, dan penugasan wali kelas.
4.  **Manajemen Siswa (CRUD)**: Kelola data siswa, NIS, dan pemetaan kelas.
5.  **Dashboard Interaktif**:
    * Kartu ringkasan jumlah siswa per kelas (Real-time).
    * Tabel visualisasi data dengan pengelompokan (*rowspan*) untuk menghindari duplikasi tampilan nama kelas.
    * View gabungan (Siswa, Guru, Kelas) dalam satu tabel terpadu.
6.  **Validasi & Keamanan**: Validasi input yang ketat dan pencegahan duplikasi data (Unique NIP/NIS/Nama Kelas).

## Teknologi & Arsitektur

Proyek ini dibangun dengan penekanan pada kualitas kode dan skalabilitas:

* **Backend**: Laravel 11
* **Frontend**: Vue.js 3 (Composition API) + Inertia.js
* **Styling**: Tailwind CSS
* **Database**: MySQL

### Implementasi Clean Code

* **Repository Pattern**: Memisahkan logika akses data (Query) dari logika bisnis. Terletak di `App\Repositories`.
* **Service Layer**: Menangani logika bisnis kompleks dan transaksi database. Terletak di `App\Services`.
* **ACID Compliance**: Seluruh operasi Create, Update, dan Delete dibungkus dalam `DB::transaction` untuk menjamin atomisitas data (data tersimpan sempurna atau batal sama sekali jika terjadi kesalahan).
* **Dependency Injection**: Menggunakan Interface (`SchoolRepositoryInterface`) untuk *decoupling* dan memudahkan pengujian (Dependency Inversion Principle).
* **Form Requests**: Validasi dipisahkan ke dalam file Request khusus untuk menjaga Controller tetap bersih (Single Responsibility Principle).

## Persyaratan Sistem

Pastikan perangkat Anda telah terinstal:

* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL Database

## Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal:

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/mochamadryanhanafi/connecthink.git
    cd sistem-sekolah
    ```

2.  **Instal Dependensi Backend (Laravel)**
    ```bash
    composer install
    ```

3.  **Instal Dependensi Frontend (Vue/Tailwind)**
    ```bash
    npm install
    ```

4.  **Konfigurasi Environment**
    Salin file contoh konfigurasi dan buat file `.env` baru.
    ```bash
    cp .env.example .env
    ```

5.  **Konfigurasi Database**
    Buka file `.env` dan sesuaikan pengaturan database Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_sekolah
    DB_USERNAME=root
    DB_PASSWORD=
    ```

6.  **Generate App Key**
    ```bash
    php artisan key:generate
    ```

7.  **Jalankan Migrasi Database**
    Perintah ini akan membuat tabel `users`, `kelas`, `gurus`, dan `siswas`.
    ```bash
    php artisan migrate
    ```

8.  **Jalankan Aplikasi**
    Anda perlu menjalankan dua terminal terpisah:

    * Terminal 1 (Laravel Server):
        ```bash
        php artisan serve
        ```
    * Terminal 2 (Vite Development Server):
        ```bash
        npm run dev
        ```

9.  **Akses Aplikasi**
    Buka browser dan kunjungi `http://localhost:8000`.
