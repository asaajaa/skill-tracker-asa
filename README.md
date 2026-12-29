# Skill Learning Tracker

Aplikasi web berbasis Laravel untuk mencatat skill yang sedang dipelajari, memantau progres, dan menyimpan catatan belajar (*LearningLog*).

## Fitur Utama
- Autentikasi demo (login, logout, dan proteksi halaman dengan middleware DemoAuth)
- CRUD skill
- Pencarian / filter skill
- Pencatatan LearningLog

## Prasyarat
- PHP & Composer

## Cara Menjalankan
1. Install dependensi: `composer install`
2. Salin konfigurasi: `cp .env.example .env`, lalu generate key: `php artisan key:generate`
3. Pastikan `DB_CONNECTION=sqlite` di `.env` dan sesuaikan kredensial login demo (`DEMO_LOGIN_EMAIL`, `DEMO_LOGIN_PASSWORD`).
4. Jalankan migrasi: `php artisan migrate`
5. Jalankan server: `php artisan serve`, lalu buka `http://127.0.0.1:8000/login`.

## Akun Demo
- Email: demo@skilltracker.local
- Password: PasswordDemo123