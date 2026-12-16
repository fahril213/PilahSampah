-- Database: pilahsampah
-- Import file ini melalui phpMyAdmin atau: mysql -u root < database/pilahsampah.sql

CREATE DATABASE IF NOT EXISTS pilahsampah
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pilahsampah;

DROP TABLE IF EXISTS sampah;

CREATE TABLE sampah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    kata_kunci VARCHAR(255) NOT NULL DEFAULT '',
    deskripsi TEXT NOT NULL,
    rekomendasi TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO sampah (nama, kategori, kata_kunci, deskripsi, rekomendasi) VALUES
('Sisa makanan', 'Mudah terurai', 'sisa nasi, sisa lauk, makanan basi, sampah organik, sisa makan', 'Sisa makanan adalah sampah organik yang berasal dari makanan yang tidak habis dimakan. Sampah ini cepat terurai oleh mikroorganisme.', 'Pisahkan dari sampah lain. Olah menjadi kompos atau setorkan ke bank sampah organik. Jangan dibuang ke saluran air karena dapat menyumbat.'),

('Sayur dan buah busuk', 'Mudah terurai', 'sayur busuk, buah busuk, sisa sayuran, kulit buah, sampah dapur', 'Sisa sayur dan buah yang membusuk termasuk sampah organik yang mudah terurai.', 'Buang ke tempat sampah organik. Jadikan kompos di rumah atau masukkan ke lubang biopori.'),

('Kulit pisang', 'Mudah terurai', 'kulit buah, kulit pisang, limbah pisang', 'Kulit pisang merupakan limbah organik yang mudah terurai secara alami.', 'Pisahkan dari sampah anorganik. Kulit pisang dapat diolah menjadi kompos bersama bahan organik lainnya.'),

('Daun kering dan ranting', 'Mudah terurai', 'daun kering, ranting, rumput, sampah taman', 'Sampah taman seperti daun kering, ranting, dan rumput termasuk sampah organik yang mudah terurai.', 'Kumpulkan di tempat sampah organik. Olah menjadi kompos atau gunakan sebagai mulsa untuk tanaman.'),

('Botol plastik', 'Dapat didaur ulang', 'botol air mineral, botol minuman, botol PET, botol aqua, botol bekas', 'Botol plastik adalah wadah minuman berbahan plastik PET yang dapat didaur ulang menjadi produk baru.', 'Kosongkan dan bilas botol. Lepaskan label serta tutupnya jika memungkinkan. Buang ke tempat sampah anorganik atau jual ke bank sampah.'),

('Gelas plastik', 'Dapat didaur ulang', 'cup plastik, gelas air mineral, gelas plastik sekali pakai, gelas minuman', 'Gelas plastik sekali pakai termasuk sampah plastik yang dapat didaur ulang.', 'Bilas gelas, lepaskan sedotan dan tutupnya, lalu kumpulkan di tempat sampah anorganik atau bank sampah.'),

('Kertas dan koran', 'Dapat didaur ulang', 'koran, kertas bekas, majalah, buku bekas, kertas HVS', 'Kertas, koran, dan majalah adalah sampah yang dapat didaur ulang menjadi kertas baru.', 'Jaga kertas tetap kering dan bersih. Ikat atau masukkan ke tempat sampah anorganik, lalu setorkan ke bank sampah.'),

('Karton atau kardus', 'Dapat didaur ulang', 'kardus, karton, dus, kardus bekas, kotak karton, kardus paket', 'Karton dan kardus adalah kemasan berbahan kertas tebal yang dapat didaur ulang.', 'Lepaskan selotip dan plastik pembungkus. Lipat kardus agar hemat tempat, lalu setorkan ke bank sampah atau pengepul.'),

('Kaleng minuman', 'Dapat didaur ulang', 'kaleng soda, kaleng aluminium, kaleng bekas, kaleng susu', 'Kaleng minuman umumnya berbahan aluminium atau besi yang dapat didaur ulang.', 'Kosongkan dan bilas kaleng. Pipihkan jika memungkinkan. Kumpulkan di tempat sampah anorganik atau jual ke pengepul.'),

('Botol kaca', 'Dapat didaur ulang', 'toples kaca, gelas kaca, botol sirup, botol kecap, botol kaca bekas', 'Botol dan wadah kaca dapat didaur ulang berkali-kali tanpa menurunkan kualitasnya.', 'Bilas botol dan pisahkan tutupnya. Bungkus dengan kertas bila mudah pecah, lalu setorkan ke bank sampah atau pengepul.'),

('Pecahan kaca', 'Sampah lainnya', 'pecahan kaca, beling, kaca pecah, piring pecah', 'Pecahan kaca sulit didaur ulang dan dapat melukai petugas sampah.', 'Bungkus pecahan kaca dengan kertas tebal atau kardus. Beri tanda hati-hati kaca, lalu buang ke tempat sampah residu.'),

('Pakaian bekas', 'Dapat digunakan kembali', 'baju bekas, pakaian bekas, kaos bekas, kemeja bekas, baju layak pakai', 'Pakaian bekas yang masih layak pakai termasuk barang yang dapat digunakan kembali.', 'Donasikan ke orang yang membutuhkan atau lembaga donasi. Jika rusak, jadikan kain lap atau setorkan ke bank sampah tekstil.'),

('Kain bekas', 'Dapat digunakan kembali', 'kain perca, kain bekas, handuk bekas, sprei bekas', 'Kain bekas dan kain perca masih dapat dimanfaatkan kembali selama seratnya masih baik.', 'Gunakan kembali sebagai kain lap, tas, atau kerajinan. Kain yang rusak berat dapat disetorkan ke bank sampah tekstil.'),

('Baterai bekas', 'Mengandung B3', 'baterai, batere, baterai AA, baterai jam, baterai remote', 'Baterai bekas mengandung bahan berbahaya dan beracun (B3) yang dapat mencemari tanah dan air.', 'Jangan dibuang ke tempat sampah biasa. Kumpulkan di wadah tertutup, lalu serahkan ke tempat pengelolaan limbah B3 atau drop box baterai.'),

('Lampu bekas', 'Mengandung B3', 'bohlam, lampu neon, lampu TL, lampu pijar, lampu bekas', 'Lampu bekas, terutama lampu neon dan lampu hemat energi, mengandung merkuri dan bahan berbahaya.', 'Jangan pecahkan lampu. Bungkus dengan kardus atau kertas, lalu serahkan ke pengelola limbah B3 atau drop box khusus.'),

('Obat kedaluwarsa', 'Mengandung B3', 'obat kadaluarsa, obat expired, obat rusak, sirup obat, tablet obat', 'Obat yang kedaluwarsa atau rusak termasuk limbah B3 karena zat kimianya dapat mencemari lingkungan.', 'Jangan dibuang ke saluran air atau tempat sampah biasa. Serahkan ke apotek atau fasilitas kesehatan untuk pengelolaan limbah medis.'),

('Kaleng cat dan aerosol', 'Mengandung B3', 'kaleng cat, cat bekas, aerosol, kaleng semprot, pengharum ruangan semprot, kaleng pelarut', 'Kaleng cat, aerosol, dan pelarut bekas mengandung bahan kimia berbahaya bagi kesehatan dan lingkungan.', 'Pastikan kaleng kosong dan tidak bocor. Jangan dibakar. Serahkan ke pengelola limbah B3.'),

('Alat elektronik kecil', 'Mengandung B3', 'hp bekas, ponsel rusak, charger, kabel, elektronik, remote, mouse, barang elektronik', 'Alat elektronik bekas mengandung logam berat dan komponen berbahaya bagi lingkungan.', 'Jangan dibuang ke tempat sampah biasa. Serahkan ke bank sampah elektronik, toko yang menerima tukar tambah, atau pengelola limbah B3.'),

('Styrofoam', 'Sampah lainnya', 'stereofoam, gabus, kotak makan styrofoam, wadah makanan busa', 'Styrofoam atau gabus adalah plastik busa yang sulit terurai dan sulit didaur ulang.', 'Kurangi penggunaannya. Bersihkan sisa makanan, lalu buang ke tempat sampah residu. Kumpulkan terpisah jika ada layanan daur ulang styrofoam.'),

('Popok sekali pakai', 'Sampah lainnya', 'popok, pempers, diaper, popok bayi, pembalut bekas', 'Popok dan pembalut sekali pakai termasuk sampah residu yang tidak dapat didaur ulang.', 'Bungkus popok dengan plastik atau kertas, lalu buang ke tempat sampah residu. Jangan dibuang ke toilet.'),

('Kantong plastik kresek', 'Sampah lainnya', 'plastik kresek, kresek, tas plastik, kantong belanja, plastik sekali pakai', 'Kantong plastik kresek adalah plastik tipis yang sulit terurai dan sulit didaur ulang.', 'Gunakan kembali atau bawa tas belanja sendiri. Kumpulkan di bank sampah yang menerima plastik. Buang ke tempat sampah residu jika kotor.');
