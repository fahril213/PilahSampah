# PilahSampah

Aplikasi web sederhana untuk mengidentifikasi jenis sampah berdasarkan nama yang diketik pengguna.
Pengguna memasukkan nama sampah, lalu sistem menampilkan kategori, deskripsi, dan rekomendasi penanganannya.

Dibuat dengan PHP Native, MySQL, HTML, CSS, dan Bootstrap 5. Tanpa JavaScript, tanpa login,
tanpa registrasi, tanpa dashboard admin, dan tanpa fitur CRUD.

## Struktur Folder

```
pilahsampah/
├── config/
│   └── koneksi.php        # Koneksi database (PDO, prepared statement)
├── includes/
│   ├── header.php         # Bagian atas halaman dan menu navigasi
│   ├── footer.php         # Bagian bawah halaman
│   └── fungsi.php         # Fungsi bantu (escape, badge, kartu, kategori, batas karakter)
├── assets/
│   └── css/
│       └── style.css      # Gaya tambahan
├── database/
│   └── pilahsampah.sql    # Struktur tabel dan data awal
├── index.php              # Halaman utama (pencarian, filter kategori, hasil)
├── katalog.php            # Halaman katalog seluruh jenis sampah
└── README.md
```

## Kategori Sampah

- Mudah terurai
- Dapat digunakan kembali
- Dapat didaur ulang
- Mengandung B3
- Sampah lainnya

## Cara Menjalankan di XAMPP

1. Salin folder `pilahsampah` ke `C:\xampp\htdocs\pilahsampah`.
2. Jalankan XAMPP Control Panel, lalu nyalakan **Apache** dan **MySQL**.
3. Impor database:
   - Buka `http://localhost/phpmyadmin`.
   - Pilih tab **Import**, pilih file `database/pilahsampah.sql`, lalu klik **Import**.
   - File SQL akan membuat database `pilahsampah`, tabel `sampah`, dan 21 data awal.
   - Alternatif lewat terminal: `C:\xampp\mysql\bin\mysql -u root < database\pilahsampah.sql`
4. Buka browser dan akses `http://localhost/pilahsampah/`.
5. Ketik nama sampah, misalnya `botol air mineral`, lalu klik **Cari**.
## Konfigurasi Database

Pengaturan koneksi ada di `config/koneksi.php`:

| Pengaturan | Nilai bawaan |
|---|---|
| Host | `localhost` |
| Nama database | `pilahsampah` |
| Pengguna | `root` |
| Kata sandi | kosong |

Ubah nilai tersebut jika pengaturan MySQL Anda berbeda.

## Fitur Pencarian

- Pencarian mencocokkan kolom `nama` dan kolom `kata_kunci` (nama alternatif atau sinonim).
  Contoh: `botol air mineral` menemukan data `Botol plastik`.
- Semua query memakai prepared statement (PDO).
- Semua data dari database ditampilkan dengan `htmlspecialchars`.
- Pencarian memakai metode `GET`, sehingga hasil tetap tampil setelah halaman dimuat ulang.

## Fitur Filter Kategori

- Pilih kategori pada menu dropdown di halaman utama, lalu klik **Cari**.
- Pilihan kategori diambil dari data yang ada di database: Mudah terurai, Dapat digunakan kembali,
  Dapat didaur ulang, Mengandung B3, dan Sampah lainnya.
- Filter kategori dapat dipakai tanpa login.
- Pencarian dan filter kategori dapat digunakan bersama. Contoh: kata kunci `plastik` dengan
  kategori `Sampah lainnya`.

## Fitur Katalog Jenis Sampah

- Buka halaman **Katalog** (`katalog.php`) melalui menu navigasi.
- Halaman ini menampilkan seluruh data sampah dari database: nama, kategori, deskripsi, dan
  rekomendasi penanganan.
- Tampilan memakai grid Bootstrap 5: 1 kolom di layar kecil dan 2 kolom di layar besar.

## Validasi Batas Panjang Pencarian (BVA)

- Panjang teks pencarian maksimal 50 karakter. Batas ada di konstanta
  `BATAS_PANJANG_PENCARIAN` pada `includes/fungsi.php`.
- 49 karakter diterima.
- 50 karakter diterima.
- 51 karakter ditolak dan muncul pesan: "Kata kunci terlalu panjang. Maksimal 50 karakter."
- Validasi dilakukan di PHP (`mb_strlen`), bukan hanya di atribut HTML.
- Untuk menguji lewat antarmuka: ketik kata kunci sepanjang 49, 50, atau 51 karakter di kolom
  pencarian, lalu klik **Cari**.

## Catatan

- Bootstrap 5 diambil dari CDN, jadi halaman membutuhkan koneksi internet agar tampil optimal.
- Aplikasi ini hanya membaca data. Tidak ada fitur tambah, ubah, atau hapus data.
