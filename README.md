# 💰 Website Uang Nabung

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  <a href="https://github.com/afif-jarvas/website-uangnabung/actions">
    <img src="https://img.shields.io/github/actions/workflow/status/afif-jarvas/website-uangnabung/tests.yml?label=build&style=flat-square" alt="Build Status">
  </a>
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/v/laravel/framework?style=flat-square&label=laravel" alt="Laravel Version">
  </a>
  <a href="LICENSE">
    <img src="https://img.shields.io/badge/license-MIT-blue.svg?style=flat-square" alt="License">
  </a>
</p>

---

## 📖 Deskripsi

**Website Uang Nabung** adalah aplikasi web untuk membantu pengguna mencatat, memantau, dan mengelola tabungan secara digital. Dengan antarmuka yang sederhana dan intuitif, pengguna dapat membuat target tabungan, mencatat pemasukan dan pengeluaran, serta memantau perkembangan tabungan mereka secara real-time.

Dibangun menggunakan **Laravel** sebagai framework backend, aplikasi ini cocok digunakan untuk kebutuhan manajemen tabungan pribadi maupun kelompok.

---

## ✨ Fitur

- 🔐 **Autentikasi** — Registrasi dan login pengguna
- 📊 **Dashboard** — Ringkasan saldo, pemasukan, dan pengeluaran
- 💵 **Catat Tabungan** — Tambah, edit, dan hapus catatan tabungan
- 🎯 **Target Tabungan** — Buat target dan pantau pencapaian
- 📅 **Riwayat Transaksi** — Lihat histori pemasukan dan pengeluaran
- 📱 **Responsif** — Tampilan yang nyaman di desktop maupun mobile

---

## 🛠️ Tech Stack

| Teknologi | Keterangan |
|---|---|
| [Laravel](https://laravel.com) | PHP Framework (Backend) |
| [MySQL](https://www.mysql.com) | Database |
| [Blade](https://laravel.com/docs/blade) | Template Engine |
| [Bootstrap](https://getbootstrap.com) / Tailwind CSS | Styling (Frontend) |
| [Composer](https://getcomposer.org) | PHP Dependency Manager |

---

## ✅ Prasyarat

Pastikan sistem kamu sudah terpasang:

- **PHP** >= 8.1
- **Composer** >= 2.x
- **MySQL** >= 5.7 atau MariaDB
- **Node.js** >= 16.x & **NPM**
- **Git**

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/afif-jarvas/website-uangnabung.git
cd website-uangnabung
```

### 2. Install Dependency PHP

```bash
composer install
```

### 3. Install Dependency JavaScript

```bash
npm install
```

### 4. Salin File Konfigurasi

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uangnabung
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Jalankan Migrasi & Seeder

```bash
php artisan migrate --seed
```

### 8. Build Asset Frontend

```bash
npm run dev
```

### 9. Jalankan Server

```bash
php artisan serve
```

Aplikasi dapat diakses di **[http://localhost:8000](http://localhost:8000)**

---

## ⚙️ Konfigurasi Tambahan

### Storage Link (untuk upload gambar)

```bash
php artisan storage:link
```

### Menjalankan Queue (jika digunakan)

```bash
php artisan queue:work
```

---

## 🗄️ Struktur Database

| Tabel | Deskripsi |
|---|---|
| `users` | Data pengguna |
| `tabungans` | Data catatan tabungan |
| `transaksis` | Riwayat pemasukan & pengeluaran |
| `targets` | Target tabungan pengguna |

---

## 📁 Struktur Direktori

```
website-uangnabung/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── README.md
```

---

## 🧪 Testing

```bash
php artisan test
```

Atau menggunakan PHPUnit secara langsung:

```bash
./vendor/bin/phpunit
```

---

## 🤝 Kontribusi

Kontribusi sangat disambut! Berikut langkah-langkahnya:

1. **Fork** repository ini
2. Buat branch fitur baru: `git checkout -b fitur/nama-fitur`
3. Commit perubahan: `git commit -m 'Tambah fitur: nama-fitur'`
4. Push ke branch: `git push origin fitur/nama-fitur`
5. Buat **Pull Request**

Pastikan kode mengikuti standar PSR-12 dan sudah disertai test yang relevan.

---

## 🐛 Laporkan Bug

Jika menemukan bug atau punya ide fitur baru, silakan buka [Issue](https://github.com/afif-jarvas/website-uangnabung/issues) baru.

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

## 👤 Author

**Afif Jarvas**

- GitHub: [@afif-jarvas](https://github.com/afif-jarvas)

---

<p align="center">Dibuat dengan ❤️ menggunakan Laravel</p>
