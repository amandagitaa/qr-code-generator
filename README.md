# QR Code Generator 

## Deskripsi
Aplikasi QR Code Generator adalah aplikasi web sederhana berbasis Laravel yang digunakan untuk membuat berbagai jenis QR Code untuk berbagai keperluan seperti Email, WhatsApp, Link Website, Pendaftaran, Teks, dan Payment. QR Code yang dihasilkan dapat dipindai menggunakan kamera smartphone dan langsung mengarahkan pengguna ke tujuan sesuai isi QR Code.

Project ini dibuat sebagai latihan untuk memahami pengembangan web menggunakan Laravel yang dikombinasikan dengan React dan Vue, serta implementasi database MySQL untuk menyimpan data QR Code secara otomatis.

---

## Tujuan
- Memahami konsep CRUD pada Laravel
- Mempelajari struktur MVC (Model, View, Controller)
- Menghubungkan Laravel dengan database MySQL
- Mengimplementasikan routing Laravel
- Menggunakan React untuk form input interaktif
- Menggunakan Vue untuk tampilan preview data reaktif
- Membuat QR Code secara dinamis menggunakan JavaScript
- Membuat aplikasi web sederhana yang fungsional

---

## Teknologi
- Laravel 13 (Framework PHP)
- PHP 8.3
- MySQL (Database)
- Bootstrap 5
- JavaScript
- React
- Vue
- QRCode.js
- Laragon

---

## Fitur
- Membuat QR Code Email
- Membuat QR Code WhatsApp
- Membuat QR Code Link Website
- Membuat QR Code Pendaftaran
- Membuat QR Code Teks
- Membuat QR Code Payment
- Download QR Code
- Menyimpan data QR Code otomatis ke database MySQL
- Menampilkan preview data menggunakan Vue
- Form input interaktif menggunakan React

---

## Instalasi & Menjalankan Project

1. Jalankan perintah berikut di terminal:

```bash
git clone https://github.com/username/qr-code-generator.git
cd qr-code-generator
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

2. Atur koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qr_generator
DB_USERNAME=root
DB_PASSWORD=
```

3. Buat database di phpMyAdmin dengan nama:

```text
qr_generator
```

4. Jalankan project:

```bash
php artisan serve
```

5. Buka di browser:

```text
http://127.0.0.1:8000
```

---

## Cara Menggunakan Project
1. Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

2. Pilih jenis QR Code:
   - Email
   - WhatsApp
   - Link Web
   - Pendaftaran
   - Teks
   - Payment

3. Isi data sesuai kebutuhan:
   - Email → email + subject + message
   - WhatsApp → nomor WhatsApp + message
   - Link Web → URL website
   - Pendaftaran → link form pendaftaran
   - Teks → teks bebas
   - Payment → link pembayaran

4. Klik tombol **Generate QR**

5. QR Code akan muncul di halaman utama

6. Klik tombol **Download QR** untuk menyimpan QR Code

7. Data QR otomatis tersimpan ke database MySQL

---

## Struktur Database

Tabel: `qr_codes`

- id (Primary Key)
- jenis_qr (string)
- isi_qr (text)
- hasil_qr (text)
- created_at (timestamp)
- updated_at (timestamp)

---

## Struktur Halaman

- `/` → Halaman utama QR Code Generator
- `/simpan` → Menyimpan data QR ke database
- `/riwayat` → Menampilkan riwayat QR Code
- `/hapus/{id}` → Menghapus data riwayat QR

---

## Author

- Nama    : Amanda Gita Syafitri
- Kelas   : A3