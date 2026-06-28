# Panduan Deploy Website Cuti ke Hosting Online

## 1. Pilih hosting yang mendukung PHP dan MySQL
Pilih penyedia hosting yang mendukung:
- PHP 8+
- MySQL
- PDO MySQL
- SSL (opsional tapi disarankan)

Rekomendasi umum:
- Hostinger
- Niagahoster
- Rumahweb
- Cloudways

## 2. Buat database MySQL di hosting
Di panel hosting Anda, buka menu:
- MySQL Databases

Lakukan:
1. Buat database baru, misalnya: cuti_karyawan
2. Buat user database
3. Berikan user akses ke database tersebut
4. Simpan host, nama database, username, dan password

## 3. Edit file konfigurasi database
Buka file [config.php](config.php) dan ubah nilai berikut:
- DB_HOST
- DB_PORT
- DB_NAME
- DB_USER
- DB_PASS

Contoh:
```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'cuti_karyawan');
define('DB_USER', 'username_db');
define('DB_PASS', 'password_db');
```

## 4. Upload semua file ke hosting
Upload seluruh isi folder project ke folder publik hosting, biasanya:
- public_html

File yang wajib ada:
- index.php
- process.php
- track.php
- admin.php
- login.php
- logout.php
- style.css
- config.php
- db.php
- init.php

## 5. Jalankan script setup database
Setelah upload selesai, buka URL berikut di browser hosting Anda:
- https://namadomainanda.com/init.php

Jika koneksi berhasil, Anda akan melihat pesan:
- Database siap.

## 6. Tes website
Buka:
- https://namadomainanda.com/

Coba:
- ajukan cuti
- cek tracking
- login admin

## 7. Login admin default
Username:
- admin

Password:
- 123456

## 8. Pasang domain dan SSL
Jika Anda punya domain, arahkan domain ke hosting Anda, lalu aktifkan SSL dari panel hosting.

## 9. Tips penting
- Jangan simpan password admin secara plain text di file publik jika ingin lebih aman.
- Setelah selesai, ganti password admin default.
- Backup database secara berkala.
