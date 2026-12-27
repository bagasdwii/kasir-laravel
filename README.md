# Kasir Laravel

Aplikasi kasir berbasis web menggunakan Laravel 10.

---

## Persyaratan

Pastikan sudah terinstall:

- **PHP** >= 8.1
- **Composer**
- **MySQL** (via XAMPP, Laragon, atau lainnya)
- **Node.js & NPM** (opsional, jika ada asset frontend)

---

## Cara Menjalankan

### 1. Clone Repository

```bash
git clone https://github.com/username/kasir-laravel.git
cd kasir-laravel
```

> Ganti `username` dengan username GitHub pemilik repo.

---

### 2. Install Dependensi PHP

```bash
composer install
```

---

### 3. Buat File `.env`

```bash
cp .env.example .env
```

Lalu buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=newkasir
DB_USERNAME=root
DB_PASSWORD=
```

> Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan konfigurasi MySQL kamu.

---

### 4. Generate App Key

```bash
php artisan key:generate
```

---

### 5. Buat Database

Buka phpMyAdmin atau MySQL client, lalu buat database baru:

```sql
CREATE DATABASE newkasir;
```

> Nama database harus sama dengan nilai `DB_DATABASE` di file `.env`.

---

### 6. Jalankan Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan membuat semua tabel dan mengisi data awal secara otomatis.

---

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses: **http://localhost:8000**

---

## Akun Default

Setelah menjalankan seeder, dua akun sudah tersedia:

| Role       | Email                  | Password |
|------------|------------------------|----------|
| Admin      | admin@gmail.com        | 12345    |
| Super Admin| superadmin@gmail.com   | 27052024 |

---

## Troubleshooting

**`composer install` gagal**
Pastikan versi PHP >= 8.1 dengan menjalankan `php -v`.

**`migrate:fresh` gagal dengan error "Unknown database"**
Database belum dibuat. Ikuti langkah 5 terlebih dahulu.

**Halaman error 403 setelah login**
Pastikan kolom `role` di tabel `users` bernilai `admin`, `superadmin`, atau `staff`.

**Error `Class "Database\Seeders\UserSeeder" not found`**
Jalankan `composer dump-autoload` lalu coba lagi.
