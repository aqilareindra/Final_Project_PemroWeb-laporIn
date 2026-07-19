<p align="center">
  <img src="./img/laporIn.png" width="">
</p>

<h1 align="center">LaporIn</h1>

<h2 align="center">
Sistem Pelaporan Fasilitas Kampus berbasis Laravel
</h2>

<p align="center">

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.4-blue)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?logo=tailwind-css&logoColor=white)

</p>

## Deskripsi Sistem
LaporIn adalah aplikasi pelaporan fasilitas kampus berbasis web yang memungkinkan mahasiswa melaporkan kerusakan atau permasalahan fasilitas kampus. Laporan kemudian dikelola oleh admin untuk diproses hingga selesai.

# Fitur:
## User:
-Registrasi akun
-Login & Logout
-Membuat laporan
-Upload foto laporan
-Melihat daftar laporan sendiri
-Edit laporan (selama status masih Menunggu)
-Hapus laporan (selama status masih Menunggu)
-Melihat detail laporan

## Admin:
-Dashboard Admin
-Melihat seluruh laporan
-Filter laporan berdasarkan status
-Melihat detail laporan
-Mengubah status laporan:
-Menunggu
-Diproses
-Selesai

## Tech Stack
- Laravel 12
- PHP 8.4
- MySQL
- Tailwind CSS
- Breeze Authentication
- Blade Template Engine
- XAMPP

# Cara menggunakan aplikasi:
-Jalankan server Laravel.
-Buka http://127.0.0.1:8000.
-Halaman utama akan menampilkan informasi aplikasi LaporIn.
-Klik Login jika sudah memiliki akun, atau Register untuk membuat akun baru.
-Setelah login:
--User dapat membuat, melihat, mengubah, dan menghapus laporan (selama status masih Menunggu).
--Admin akan diarahkan ke Dashboard Admin untuk mengelola seluruh laporan.

# Tampilan Aplikasi
## Landing Page
![landingPage](./img/screenshot/landing.png)

## Login dan Register
login
![login](./img/screenshot/login.png)
 
register
![register](./img/screenshot/register.png)

# User 
## User Dashboard
![user-dashboard](./img/screenshot/userPage.png)

## Create Report
![Create](./img/screenshot/createReport.png)

## Show Reports
![show](./img/screenshot/reports.png)
![showReport](./img/screenshot/reports2.png)

## Edit Report
![edit](./img/screenshot/userEdit.png)

# Admin
## Admin Dashboard
![admin](./img/screenshot/adminPage.png)

## Admin Reports Details
![report](./img/screenshot/adminShow.png)

## Admin Status Edit
![adminEdit](./img/screenshot/adminStatus.png)
