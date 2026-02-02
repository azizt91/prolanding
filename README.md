# ProLanding - CMS Website Profil Perusahaan Dinamis

**ProLanding** adalah solusi website Profil Perusahaan premium yang sepenuhnya dinamis, dibangun dengan teknologi terbaru **Laravel 11** dan **Filament v3**.

Dirancang untuk kemudahan dan fleksibilitas, hampir semua aspek website ini—mulai dari teks, gambar, warna, hingga pengaturan SEO—dapat dikelola langsung dari Panel Admin yang canggih tanpa perlu menyentuh kode pemrograman sedikitpun.

Sangat cocok untuk agensi, freelancer, atau pemilik bisnis yang menginginkan website profesional, performa tinggi, dan mudah dikelola.

---

## 🚀 Fitur Unggulan

-   **100% Konten Dinamis**: Edit bagian Hero (Banner), Tentang Kami, Layanan, Portofolio, Klien, dan Footer langsung dari Admin.
-   **Panel Admin Modern**: Menggunakan Filament v3 (Laravel) yang tampilannya elegan, aman, dan sangat mudah digunakan (User Friendly).
-   **Responsif & Cepat**: Dibangun dengan Tailwind CSS dan Alpine.js untuk performa maksimal dan tampilan sempurna di HP/Tablet.
-   **Siap SEO**: Kelola Judul Meta, Deskripsi, dan Favicon secara dinamis agar mudah ditemukan di Google.
-   **Tanpa Batas**: Tambahkan Layanan, Proyek Portofolio, atau Logo Klien sebanyak yang Anda butuhkan tanpa batasan.
-   **Manajemen Media Sosial**: Tambahkan link sosial media tanpa batas dengan fitur upload icon custom.
-   **Integrasi WhatsApp**: Tombol melayang (Floating Button) untuk chat WhatsApp langsung ke nomor CS.
-   **Mode Gelap (Dark Mode)**: Panel admin mendukung tampilan terang dan gelap.

---

## 🛠️ Teknologi yang Digunakan

-   **Backend**: Laravel 11 (PHP 8.2+)
-   **Frontend**: Blade Templates + Tailwind CSS
-   **Interaktivitas**: Alpine.js (Ringan, tanpa jQuery)
-   **Admin CMS**: FilamentPHP v3
-   **Database**: MySQL / MariaDB

---

## 📖 Panduan Penggunaan (User Manual)

### 1. Mengakses Admin Panel
Setelah instalasi berhasil, Anda bisa masuk ke halaman admin melalui:
-   **URL**: `http://domain-anda.com/admin`
-   **Email Default**: `admin@morasha.co.id` (Lihat di `database/seeders/DatabaseSeeder.php` untuk mengubah)
-   **Password Default**: `password`

### 2. Penjelasan Menu Sidebar (Fitur)

Berikut adalah fungsi dari setiap menu yang ada di sidebar Admin Panel:

#### 🏠 **Dashboard**
Halaman utama yang menampilkan ringkasan status website Anda.

#### 📷 **Hero Sections**
Bagian paling atas (Banner) website.
-   **Headline & Subheadline**: Teks utama yang menyapa pengunjung.
-   **Background**: Upload gambar atau video (MP4) untuk latar belakang yang memukau.
-   **CTA Buttons**: Mengatur teks dan link tombol (misal: "Hubungi Kami").

#### ℹ️ **About Sections**
Bagian "Tentang Kami".
-   Mengatur Judul, Deskripsi perusahaan, dan visi misi.
-   Support teks format HTML (Bold, Italic, Paragraf).

#### ⭐ **About Highlights**
Poin-poin keunggulan perusahaan (contoh: "Profesional", "Tepat Waktu").
-   Bisa menambahkan banyak poin.
-   **Sort Order**: Mengatur urutan tampilan poin.

#### 🛠️ **Services (Layanan)**
Daftar layanan atau produk yang ditawarkan.
-   **Icon**: Menggunakan icon dari Heroicons.
-   **Deskripsi**: Penjelasan singkat layanan.
-   Otomatis tampil dalam grid yang rapi di halaman depan.

#### 💼 **Portfolios**
Menampilkan proyek-proyek yang telah dikerjakan.
-   **Kategori**: Mengelompokkan proyek (misal: Konstruksi, IT, Desain).
-   **Gallery**: Upload banyak foto untuk satu proyek (Multiple Image Upload).
-   **Detail**: Lokasi, Tahun, dan Deskripsi proyek.

#### 👥 **Clients (Klien)**
Menampilkan logo-logo partner atau klien yang bekerjasama.
-   Upload logo perusahaan klien.
-   Logo otomatis di-resize agar seragam.

#### 📍 **Locations (Cabang)**
Menampilkan lokasi kantor atau area layanan.
-   Menampilkan Nama Cabang, Alamat, dan Kota.
-   Otomatis terhubung dengan Google Maps (Link).

#### 📢 **Cta Sections**
Bagian "Call to Action" di bawah halaman (ajakan bertindak).
-   Mengatur kalimat ajakan (misal: "Siap memulai proyek?").
-   Mengatur tombol Link (biasanya ke WhatsApp).

#### 🦶 **Footer Infos**
Informasi di bagian paling bawah website (Kaki website).
-   **Info Perusahaan**: Alamat, Email, No Telepon.
-   **Social Media**: Fitur **Repeater** canggih dimana Anda bisa menambah link sosmed (FB, IG, LinkedIn, dll) sebanyak mungkin dan mengupload icon custom untuk masing-masing sosmed.

#### ⚙️ **Site Settings (Pengaturan Umum)**
Pusat kontrol identitas website.
-   **Nama Website**: Mengubah Judul Tab Browser dan Nama Brand di Menu.
-   **Deskripsi (SEO)**: Mengatur deskripsi meta untuk Google Search.
-   **Logo Website**: Upload logo perusahaan di sini. Logo ini otomatis akan menjadi **Favicon** browser dan Logo di Navbar.

#### 👤 **User Management (Pengguna)**
Kelola akun admin yang bisa mengakses panel ini.
-   Tambah user admin baru.
-   Ganti password atau email admin.


---

## ⚙️ Panduan Instalasi (Lokal)

1.  **Clone / Download Source Code**
    ```bash
    git clone https://github.com/username/prolanding.git
    cd prolanding
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install && npm run build
    ```

3.  **Setup Environment**
    -   Copy file `.env.example` menjadi `.env`.
    -   Atur konfigurasi database di file `.env`.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Migration & Seeding**
    Ini langkah penting untuk mengisi database dengan data contoh (Dummy Data) agar website langsung terlihat bagus.
    ```bash
    php artisan migrate:fresh --seed
    php artisan storage:link
    ```

5.  **Jalankan Server**
    ```bash
    php artisan serve
    ```
    Buka `http://127.0.0.1:8000` di browser.

---

## 📦 Panduan Upload ke Hosting (cPanel)

1.  Zip semua file project (kecuali folder `node_modules`).
2.  Upload ke File Manager cPanel.
3.  Buat Database MySQL baru di cPanel.
4.  Edit file `.env` sesuaikan dengan database hosting (DB_DATABASE, DB_USERNAME, DB_PASSWORD).
5.  Set `APP_URL` ke domain Anda (misal: `https://namadomain.com`).
6.  **PENTING**: Jalankan command ini via Terminal di cPanel (atau via Route jika tidak ada terminal):
    ```bash
    php artisan storage:link
    php artisan migrate:fresh --seed  # Hati-hati ini mereset data!
    php artisan optimize
    ```

---

**Create something amazing with ProLanding!**
