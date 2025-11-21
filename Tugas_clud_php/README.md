# Aplikasi Back-End CRUD Sederhana - Entitas: Mahasiswa

## Deskripsi Singkat
Aplikasi back-end sederhana untuk melakukan operasi CRUD pada entitas **Mahasiswa**.
Fitur:
- Create / Read / Update / Delete mahasiswa
- Upload foto mahasiswa (jpg/png, < 2 MB). File disimpan di folder `uploads/`, path disimpan di DB.
- Struktur kode modular menggunakan OOP sederhana (Database, Entity, Repository).

## Spesifikasi Teknis
- PHP 8.x (direkomendasikan 8.1+)
- Database: MySQL / MariaDB
- Driver DB: PDO
- Struktur folder:
  - `public/` - public entry (index.php)
  - `src/` - class PHP (Database, Mahasiswa, MahasiswaRepository)
  - `uploads/` - menyimpan file foto yang diupload
  - `schema.sql` - skrip pembuatan tabel
  - `README.md`, `.gitignore`

## Class Utama
- `src/Database.php`: Mengelola koneksi PDO (singleton).
- `src/Mahasiswa.php`: Representasi entitas Mahasiswa (properties + validation helper).
- `src/MahasiswaRepository.php`: Operasi CRUD menggunakan PDO prepared statements.

## Cara Menjalankan Aplikasi (lokal)
1. Pastikan PHP 8.x dan MySQL/MariaDB terpasang.
2. Import database:
   - `mysql -u root -p < schema.sql` (atau gunakan tool DB favorit).
3. Edit konfigurasi koneksi database pada `public/config.php`.
4. Jalankan built-in server PHP dari folder project:
   - `php -S localhost:8000 -t public`
5. Buka `http://localhost:8000/index.php` di browser.

## Contoh Skenario Uji
1. Tambah 1 data mahasiswa lewat form "Tambah Mahasiswa".
2. Lihat daftar mahasiswa di halaman utama.
3. Edit data mahasiswa (ganti foto opsional).
4. Hapus mahasiswa menggunakan tombol "Hapus" (dengan konfirmasi).

## Catatan
- File foto disimpan di `uploads/` dengan nama unik (timestamp + random).
- Validasi: field wajib, numeric untuk angkatan, tipe file hanya JPG/PNG, ukuran < 2 MB.
