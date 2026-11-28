# SIPADOK - Sistem Informasi Pengelolaan Arsip Dokumen Kampus

<p align="center">
  <img src="docs/sipadok_poster_artwork.jpg" alt="SIPADOK Banner" width="480" style="border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15);">
</p>

<p align="center">
  <strong>Sistem Manajemen Arsip Digital Terpadu Berbasis Web untuk Perguruan Tinggi</strong><br>
  <em>"Arsip Tertata, Informasi Terjaga"</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Tests-Pest_PHP-059669?style=for-the-badge&logo=pest&logoColor=white" alt="Pest PHP">
</p>

---

## 📌 Tentang Proyek

**SIPADOK (Sistem Informasi Pengelolaan Arsip Dokumen Digital Kampus)** adalah aplikasi web terintegrasi yang dibangun untuk mendigitalkan dan mengamankan tata kelola naskah dinas di lingkungan **UPT Pusat Teknologi Informasi dan Komunikasi (UPT TIK) Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UIN SSC)**.

Aplikasi ini mentransformasikan pengelolaan arsip yang sebelumnya konvensional (berkas kertas di lemari dan baru terbagi 2 kategori: Akademik & Keuangan) menjadi sistem repositori digital modern dengan standar keamanan kearsipan berjenjang.

---

## ✨ Fitur-Fitur Utama

1. **Multi-Tier Access Control (4 Tingkat Keamanan):**
   - 🟢 **Biasa:** Terbuka bagi seluruh sivitas akademika setelah dokumen berstatus *Approved*.
   - 🔵 **Terbatas:** Hanya dapat dibuka oleh pihak dengan otorisasi khusus atau persetujuan Admin.
   - 🟡 **Rahasia:** Wajib melalui formulir permohonan akses resmi (*Access Request Workflow*) disertai alasan urgensi.
   - 🔴 **Sangat Rahasia:** Terkunci secara mutlak hanya untuk Administrator dan Pengunggah Asli.
2. **Dual Tracking System:**
   - Pencatatan metadata surat dinas lengkap (Nomor surat, tanggal surat, pihak penerima/tujuan, perihal).
   - Penautan lokasi fisik naskah dinas (`physical_location`) seperti nomor gedung, lemari, rak, atau boks bantex.
3. **Private Storage Isolation (Anti-Direct URL Access):**
   - Seluruh berkas PDF disimpan pada disk privat (`storage/app/documents/`), bukan di folder publik.
   - Akses berkas melewati controller gerbang otorisasi bertingkat (`DocumentController::view` dan `download`) dengan transmisi *HTTP Stream Response*.
4. **Alur Persetujuan & Permohonan Izin (Workflow Engine):**
   - Dokumen baru wajib melalui peninjauan verifikatif Admin (*Approve / Reject* dengan catatan alasan tertulis).
   - Sistem permohonan izin dokumen rahasia terintegrasi notifikasi database real-time dan fitur pencabutan hak akses (*Revoke*).
5. **Otomasi Jadwal Retensi Arsip (Retention Cleaner):**
   - Scheduler command `php artisan documents:delete-expired` untuk memusnahkan dokumen kedaluwarsa beserta audit trail otomatis.
6. **Audit Trail & Activity Logging:**
   - Setiap interaksi berkas tercatat permanen di tabel `activity_logs` lengkap dengan ID pengguna, aksi, alasan, waktu, dan IP address.
7. **Rekapitulasi Dokumen Bulanan:**
   - Agregasi statistik arsip masuk per kategori per bulan/tahun untuk kebutuhan pelaporan pimpinan dan akreditasi.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.3 & Laravel Framework 13.x (MVC Architecture)
- **Database:** MySQL 8.0 / MariaDB & Eloquent ORM (Client Tool: HeidiSQL)
- **Frontend:** Blade Templating Engine, Tailwind CSS, Vite Bundler, JavaScript ES6+
- **Testing:** Pest PHP & PHPUnit (Automated Feature Testing)
- **Local Server:** Laragon (Windows)

---

## 🚀 Panduan Instalasi Lokal

### 1. Klon Repositori
```bash
git clone https://github.com/njwrafafzh/sipadok.git
cd sipadok
```

### 2. Pasang Dependensi
```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan (.env)
Salin berkas konfigurasi lingkungan dan buat kunci aplikasi:
```bash
copy .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database pada `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arsip_kampus
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Basis Data & Seeder
```bash
php artisan migrate --seed
```

### 5. Kompilasi Aset Frontend & Jalankan Server
```bash
npm run build
php artisan serve
```
Akses aplikasi melalui browser di: `http://localhost:8000`

---

## 🧪 Menjalankan Pengujian Otomatis

Untuk menjalankan unit & feature test hak akses dokumen menggunakan Pest PHP:
```bash
php artisan test
```

---

## 📁 Dokumentasi & Laporan Ilmiah

- **Laporan Kerja Praktik UIN SSC:** [`docs/LAPORAN_KERJA_PRAKTIK_UIN_SSC.md`](docs/LAPORAN_KERJA_PRAKTIK_UIN_SSC.md)
- **Laporan Ilmiah Penelitian:** [`docs/LAPORAN_ILMIAH_SIPADOK.md`](docs/LAPORAN_ILMIAH_SIPADOK.md)

---

## 👩‍💻 Pengembang

**Mahasiswi Jurusan Informatika**  
Fakultas Ilmu Tarbiyah dan Keguruan  
**Universitas Islam Negeri Siber Syekh Nurjati Cirebon**  
*Magang pada Unit Pelaksana Teknis Pusat Teknologi Informasi dan Komunikasi (UPT TIK)*  
Tahun: 2026

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah lisensi [MIT License](LICENSE).
