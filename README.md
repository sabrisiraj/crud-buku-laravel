CRUD Buku Laravel
Deskripsi

Project ini adalah aplikasi CRUD (Create, Read, Update, Delete) sederhana berbasis web yang dibuat menggunakan Laravel, PHP, dan MySQL.
Aplikasi ini digunakan untuk mengelola data buku seperti judul, penulis, dan harga.

Project ini dibuat sebagai latihan sekaligus memenuhi tugas pembuatan aplikasi CRUD menggunakan framework Laravel.

Teknologi yang Digunakan
* **Laravel 12** → Framework PHP
* **PHP 8+** → Bahasa pemrograman
* **MySQL** → Database
* **XAMPP** → Web server lokal
* **Blade Template** → Template engine Laravel
* **Git & GitHub** → Version control & repository

Fitur Aplikasi

Tambah data buku
Menampilkan daftar buku
Edit data buku
Hapus data buku

Struktur Halaman

* `/buku` → Menampilkan data buku
* `/buku/create` → Halaman tambah buku
* `/buku/{id}/edit` → Halaman edit buku

Cara Instalasi & Menjalankan Project
1. Clone Repository
git clone https://github.com/sabrisiraj/crud-buku-laravel.git

2. Masuk ke Folder Project
cd crud-buku-laravel
3. Install Dependency
composer install
4. Copy File Environment
cp .env.example .env
5. Setting Database
Buka file `.env`, lalu ubah bagian ini sesuai database kamu:

DB_DATABASE=aplikasi_crud_buku
DB_USERNAME=root
DB_PASSWORD=
6. Generate Key Laravel
php artisan key:generate
7. Migrasi Database
php artisan migrate
8. Jalankan Server
php artisan serve
9. Buka di Browser
http://127.0.0.1:8000/buku
Tampilan Aplikasi
Tambahkan screenshot di sini (opsional)
Catatan

* Pastikan **XAMPP (Apache & MySQL)** sudah berjalan
* Pastikan database sudah dibuat di phpMyAdmin
* File `.env` tidak ikut di-upload ke GitHub (keamanan)


Author

**Sabri Siraj**
GitHub: https://github.com/sabrisiraj


Penutup

Project ini merupakan implementasi dasar dari konsep CRUD menggunakan Laravel.
Diharapkan project ini dapat membantu memahami dasar pengembangan web menggunakan framework Laravel.
