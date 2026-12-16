[Sesi Chat FreebuffUTS.txt](https://github.com/user-attachments/files/36466307/Sesi.Chat.FreebuffUTS.txt)
Saya ingin melanjutkan pengembangan aplikasi web PilahSampah yang sudah ada untuk memenuhi tugas UTS mata kuliah Implementasi dan Pengujian Perangkat Lunak (IPPL).

PENTING:
- Jangan membuat project baru.
- Jangan menghapus atau merombak struktur project yang sudah ada.
- Pertahankan seluruh fitur lama yang sudah berfungsi.
- Gunakan PHP Native, MySQL, HTML, CSS, dan Bootstrap 5.
- Jangan menggunakan JavaScript.
- Jangan menambahkan fitur login atau registrasi.

Tambahkan dua fitur baru:

1. FILTER BERDASARKAN KATEGORI
- Tambahkan pilihan kategori sampah.
- Pengguna dapat memilih kategori dan melihat data sampah sesuai kategori tersebut.
- Gunakan kategori yang sudah tersedia di database.
- Filter dapat digunakan tanpa login.

2. KATALOG SELURUH JENIS SAMPAH
- Tampilkan daftar seluruh data sampah dari database.
- Tampilkan nama, kategori, deskripsi, dan rekomendasi penanganan.
- Pastikan tampilannya rapi dan responsif.
- Gunakan data yang sudah tersedia, jangan membuat data duplikat.

3. VALIDASI BATAS PENCARIAN UNTUK PENGUJIAN BVA
- Batasi panjang teks pencarian maksimal 50 karakter.
- Input 49 karakter harus diterima.
- Input 50 karakter harus diterima.
- Input 51 karakter harus ditolak.
- Tampilkan pesan validasi yang jelas jika melebihi 50 karakter.
- Validasi harus dilakukan di PHP agar tidak hanya bergantung pada atribut HTML.
- Pastikan pengujian dapat dilakukan melalui antarmuka aplikasi.

KETENTUAN:
- Fitur pencarian lama harus tetap berfungsi.
- Pencarian dan filter dapat digunakan bersama jika memungkinkan.
- Gunakan prepared statement untuk query database.
- Tetap gunakan htmlspecialchars untuk menampilkan data.
- Jangan mengubah data database yang sudah ada.
- Pastikan tidak ada error PHP.
- Uji semua fitur baru dan lama.

Sebelum mengubah file, periksa struktur project dan jelaskan file mana saja yang akan diubah. Setelah selesai, berikan daftar perubahan dan hasil pengujian setiap fitur.

# Riwayat Penggunaan Freebuff – UTS IPPL

## 1. Informasi Proyek

- **Nama aplikasi:** PilahSampah
- **Jenis aplikasi:** Sistem Informasi Identifikasi Jenis Sampah dan Rekomendasi Penanganannya Berbasis Web
- **Bahasa pemrograman:** PHP Native
- **Database:** MySQL
- **Framework CSS:** Bootstrap 5
- **Lingkungan pengembangan:** XAMPP

## 2. Tujuan Pengembangan

Pengembangan dilakukan untuk melanjutkan aplikasi PilahSampah yang telah dibuat pada tugas sebelumnya. Aplikasi dikembangkan agar memiliki sekitar tiga fitur yang berfungsi dan salah satu fiturnya dapat diuji menggunakan metode Boundary Value Analysis (BVA).

## 3. Pengembangan Fitur dengan Bantuan Freebuff

Freebuff digunakan untuk membantu mengembangkan dan memeriksa beberapa bagian aplikasi.

### A. Fitur Pencarian Jenis Sampah

Fitur pencarian yang sudah tersedia dikembangkan dengan validasi panjang kata kunci. Pengguna dapat mencari jenis sampah berdasarkan nama atau kata kunci alternatif.

### B. Fitur Filter Kategori Sampah

Ditambahkan fitur untuk menyaring data sampah berdasarkan kategori, sehingga pengguna lebih mudah menemukan jenis sampah yang dibutuhkan.

### C. Fitur Katalog Sampah

Ditambahkan halaman `katalog.php` yang menampilkan seluruh data jenis sampah yang tersedia di database.

## 4. Perubahan File

Freebuff membantu melakukan perubahan berikut:

**File baru:**
- `includes/fungsi.php`
- `katalog.php`

**File yang diperbarui:**
- `index.php`
- `includes/header.php`
- `README.md`

Database dan data sampah yang sudah tersedia tidak diubah.

## 5. Aturan Pengujian Boundary Value Analysis

Aturan yang digunakan adalah panjang maksimal kata kunci pencarian sebanyak 50 karakter.

Nilai pengujian:

| Pengujian | Input | Hasil yang diharapkan |
|---|---:|---|
| Di bawah batas | 49 karakter | Diterima |
| Tepat pada batas | 50 karakter | Diterima |
| Di atas batas | 51 karakter | Ditolak |

Jika kata kunci melebihi 50 karakter, sistem menampilkan pesan:

`Kata kunci terlalu panjang. Maksimal 50 karakter.`

## 6. Pemeriksaan dan Pengujian

Berdasarkan hasil pemeriksaan Freebuff, beberapa hal yang diuji meliputi:

- Halaman utama dapat dibuka.
- Pencarian jenis sampah dapat berfungsi.
- Filter kategori dapat digunakan.
- Pencarian dan filter kategori dapat digunakan bersamaan.
- Halaman katalog menampilkan data sampah.
- Validasi panjang kata kunci diperiksa pada nilai 49, 50, dan 51 karakter.
- Input yang tidak valid dan percobaan XSS diperiksa.

Pemeriksaan awal oleh Freebuff dilakukan melalui pengujian kode dan permintaan HTTP. Setelah itu, aplikasi diuji kembali secara langsung melalui browser menggunakan XAMPP.

## 7. Hasil Pengujian Mandiri

Pengujian melalui browser menghasilkan:

| Input | Hasil aktual | Status |
|---|---|---|
| 49 karakter | Diterima | Lulus |
| 50 karakter | Diterima | Lulus |
| 51 karakter | Ditolak dengan pesan validasi | Lulus |

Seluruh hasil pengujian sesuai dengan hasil yang diharapkan.

## 8. Catatan

Dokumen ini merupakan rangkuman riwayat bantuan Freebuff berdasarkan hasil percakapan dan pemeriksaan yang tersimpan. Dokumen ini bukan transkrip lengkap percakapan. Instruksi pengguna yang tidak tersimpan tidak direkonstruksi atau dibuat-buat.

Pengembangan dan pengujian akhir aplikasi tetap diperiksa kembali secara mandiri oleh mahasiswa.
