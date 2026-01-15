# 🧧 Sistem Web Gosok Angpao (Digital Scratch & Win)

Platform marketing berbasis gamifikasi di mana user dapat menukarkan kode voucher untuk bermain "Gosok Angpao" secara digital. Dilengkapi dengan Backend Admin Panel untuk manajemen stok hadiah dan probabilitas.

## 🌟 Fitur Utama

### 📱 Frontend (User)
*   **Scratch Card Effect:** Menggunakan HTML5 Canvas untuk efek menggosok yang realistis (Support Touchscreen HP).
*   **Validasi Voucher:** Integrasi database untuk cek kode unik.
*   **Animasi Interaktif:** Efek kartu flip dan zoom-in.
*   **Klaim WhatsApp:** Integrasi API WhatsApp otomatis dengan pesan yang sudah diformat.

### 🔐 Backend (Admin Panel)
*   **Dashboard Statistik:** Ringkasan jumlah voucher dan hadiah.
*   **Manajemen Hadiah:** Atur Nama, Gambar, Stok, dan **Probabilitas (Gacha Rate)**.
*   **Generator Voucher:** Buat kode manual atau generate massal.
*   **Pengaturan Tampilan:** Ganti warna background, judul, dan template pesan WA tanpa coding.

## 🛠️ Teknologi
*   **Bahasa:** PHP Native (No Framework)
*   **Database:** MySQL
*   **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
*   **UI Framework:** Bootstrap 5 (Khusus Admin Panel)

## 💻 Cara Instalasi (Localhost)

Karena website ini menggunakan PHP & MySQL, Anda butuh server lokal (XAMPP/MAMP).

1.  **Clone Repository**
    Download atau Clone repo ini ke folder `htdocs` (jika pakai XAMPP).

2.  **Buat Database**
    *   Buka `localhost/phpmyadmin`
    *   Buat database baru dengan nama: `db_angpao`
    *   Import file `db_angpao.sql` yang ada di dalam folder proyek ini.

3.  **Konfigurasi**
    *   Buka file `koneksi.php`
    *   Pastikan username/password database sesuai (Default XAMPP: user=`root`, pass=`kosong`).

4.  **Jalankan**
    *   Buka browser dan akses: `http://localhost/nama-folder-anda/`

## 🔑 Akun Demo (Admin)
Untuk masuk ke Dashboard Admin:
*   **URL:** `/admin`
*   **Username:** `admin`
*   **Password:** `admin123`

---
Dibuat dengan ❤️ sebagai Portofolio Fullstack Web Developer.