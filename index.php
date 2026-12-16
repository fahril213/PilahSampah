<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/fungsi.php';

$kataKunci       = '';
$kategoriDipilih = '';
$daftarKategori  = [];
$hasil           = [];
$sudahMencari    = false;
$adaInput        = false;
$pesanError      = '';
$pesanValidasi   = '';

try {
    $daftarKategori = daftarKategori($pdo);
} catch (PDOException $e) {
    $pesanError = 'Terjadi kesalahan saat memuat data kategori. Silakan coba lagi.';
}

if (isset($_GET['q']) || isset($_GET['kategori'])) {
    $adaInput = true;

    $kataKunci     = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
    $kategoriInput = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : '';

    if ($kategoriInput !== '' && in_array($kategoriInput, $daftarKategori, true)) {
        $kategoriDipilih = $kategoriInput;
    }

    // Validasi panjang kata kunci di PHP (49 dan 50 karakter diterima, 51 ditolak)
    if (mb_strlen($kataKunci, 'UTF-8') > BATAS_PANJANG_PENCARIAN) {
        $pesanValidasi = 'Kata kunci terlalu panjang. Maksimal ' . BATAS_PANJANG_PENCARIAN . ' karakter.';
    } elseif ($kataKunci !== '' || $kategoriDipilih !== '') {
        $sudahMencari = true;

        $sql      = 'SELECT id, nama, kategori, kata_kunci, deskripsi, rekomendasi FROM sampah';
        $kondisi  = [];
        $params   = [];

        if ($kataKunci !== '') {
            $kondisi[]            = '(nama LIKE :pola_nama OR kata_kunci LIKE :pola_kata_kunci)';
            $pola                 = '%' . $kataKunci . '%';
            $params['pola_nama']       = $pola;
            $params['pola_kata_kunci'] = $pola;
        }

        if ($kategoriDipilih !== '') {
            $kondisi[]            = 'kategori = :kategori';
            $params['kategori']   = $kategoriDipilih;
        }

        if ($kondisi !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $kondisi);
        }
        $sql .= ' ORDER BY nama ASC';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $hasil = $stmt->fetchAll();
        } catch (PDOException $e) {
            $pesanError = 'Terjadi kesalahan saat mencari data. Silakan coba lagi.';
        }
    }
}

// Keterangan pencarian untuk ditampilkan
$keterangan = [];
if ($kataKunci !== '') {
    $keterangan[] = 'kata kunci &ldquo;' . e($kataKunci) . '&rdquo;';
}
if ($kategoriDipilih !== '') {
    $keterangan[] = 'kategori &ldquo;' . e($kategoriDipilih) . '&rdquo;';
}
$teksKeterangan = implode(' dan ', $keterangan);

$judulHalaman = 'Cari Jenis Sampah';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <h1 class="h3 fw-bold hero-title text-success">PilahSampah</h1>
            <p class="text-muted mb-0">
                Ketik nama sampah atau pilih kategori, lalu sistem akan menampilkan kategori,
                deskripsi, dan rekomendasi penanganannya.
            </p>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="get" action="index.php" class="row g-2">
                    <div class="col-12 col-md">
                        <label for="q" class="visually-hidden">Nama sampah</label>
                        <input
                            type="text"
                            class="form-control form-control-lg"
                            id="q"
                            name="q"
                            value="<?= e($kataKunci) ?>"
                            placeholder="Contoh: botol air mineral, kardus, baterai"
                            autocomplete="off"
                        >
                    </div>
                    <div class="col-12 col-md-auto">
                        <label for="kategori" class="visually-hidden">Kategori sampah</label>
                        <select class="form-select form-select-lg" id="kategori" name="kategori">
                            <option value="">Semua kategori</option>
                            <?php foreach ($daftarKategori as $kategori): ?>
                                <option value="<?= e($kategori) ?>" <?= $kategori === $kategoriDipilih ? 'selected' : '' ?>>
                                    <?= e($kategori) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-success btn-lg w-100">Cari</button>
                    </div>
                </form>
                <div class="form-text mt-2">
                    Pencarian mencocokkan nama sampah dan kata kunci alternatif, seperti
                    &ldquo;botol air mineral&rdquo; untuk botol plastik. Kata kunci maksimal
                    <?= BATAS_PANJANG_PENCARIAN ?> karakter. Pencarian dan filter kategori dapat
                    digunakan bersama.
                </div>
            </div>
        </div>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= e($pesanError) ?>
            </div>
        <?php endif; ?>

        <?php if ($pesanValidasi !== '' && $pesanError === ''): ?>
            <div class="alert alert-danger" role="alert">
                <strong>Kata kunci tidak valid.</strong>
                <?= e($pesanValidasi) ?>
            </div>
        <?php endif; ?>

        <?php if ($sudahMencari && $pesanError === ''): ?>
            <?php if (count($hasil) > 0): ?>
                <p class="text-muted">
                    Ditemukan <strong><?= count($hasil) ?></strong> hasil untuk <?= $teksKeterangan ?>.
                </p>

                <?php foreach ($hasil as $item): ?>
                    <?php kartuSampah($item); ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning" role="alert">
                    <strong>Sampah tidak ditemukan.</strong>
                    Tidak ada data yang cocok dengan <?= $teksKeterangan ?>.
                    Coba gunakan nama lain, kata yang lebih umum, atau pilih kategori lain.
                </div>
            <?php endif; ?>
        <?php elseif (!$sudahMencari && $pesanValidasi === '' && $pesanError === ''): ?>
            <div class="alert alert-info" role="alert">
                Masukkan nama sampah pada kolom pencarian atau pilih kategori di atas untuk mulai mencari.
                Ingin melihat semua data? Buka <a href="katalog.php" class="alert-link">Katalog Jenis Sampah</a>.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
