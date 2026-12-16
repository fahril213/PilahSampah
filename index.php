<?php
require __DIR__ . '/config/koneksi.php';

function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function kelasBadge(string $kategori): string
{
    $peta = [
        'Mudah terurai'          => 'success',
        'Dapat digunakan kembali' => 'primary',
        'Dapat didaur ulang'     => 'info',
        'Mengandung B3'          => 'danger',
        'Sampah lainnya'         => 'secondary',
    ];

    return $peta[$kategori] ?? 'secondary';
}

$kataKunci   = '';
$hasil       = [];
$sudahMencari = false;
$pesanError  = '';

if (isset($_GET['q'])) {
    $kataKunci = trim((string) $_GET['q']);

    if ($kataKunci !== '') {
        $sudahMencari = true;
        $pola = '%' . $kataKunci . '%';

        try {
            $sql = 'SELECT id, nama, kategori, kata_kunci, deskripsi, rekomendasi
                    FROM sampah
                    WHERE nama LIKE :pola_nama OR kata_kunci LIKE :pola_kata_kunci
                    ORDER BY nama ASC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'pola_nama'            => $pola,
                'pola_kata_kunci'      => $pola,
            ]);
            $hasil = $stmt->fetchAll();
        } catch (PDOException $e) {
            $pesanError = 'Terjadi kesalahan saat mencari data. Silakan coba lagi.';
        }
    }
}

$judulHalaman = 'Cari Jenis Sampah';
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <h1 class="h3 fw-bold hero-title text-success">PilahSampah</h1>
            <p class="text-muted mb-0">
                Ketik nama sampah, lalu sistem akan menampilkan kategori, deskripsi,
                dan rekomendasi penanganannya.
            </p>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="get" action="index.php" class="row g-2">
                    <div class="col">
                        <label for="q" class="visually-hidden">Nama sampah</label>
                        <input
                            type="text"
                            class="form-control form-control-lg"
                            id="q"
                            name="q"
                            value="<?= e($kataKunci) ?>"
                            placeholder="Contoh: botol air mineral, kardus, baterai"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success btn-lg">Cari</button>
                    </div>
                </form>
                <div class="form-text mt-2">
                    Pencarian mencocokkan nama sampah dan kata kunci alternatif, seperti
                    &ldquo;botol air mineral&rdquo; untuk botol plastik.
                </div>
            </div>
        </div>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= e($pesanError) ?>
            </div>
        <?php endif; ?>

        <?php if ($sudahMencari && $pesanError === ''): ?>
            <?php if (count($hasil) > 0): ?>
                <p class="text-muted">
                    Ditemukan <strong><?= count($hasil) ?></strong> hasil untuk
                    &ldquo;<?= e($kataKunci) ?>&rdquo;.
                </p>

                <?php foreach ($hasil as $item): ?>
                    <div class="card hasil-card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                                <h2 class="h5 card-title mb-0"><?= e($item['nama']) ?></h2>
                                <span class="badge rounded-pill kategori-badge text-bg-<?= e(kelasBadge($item['kategori'])) ?>">
                                    <?= e($item['kategori']) ?>
                                </span>
                            </div>

                            <p class="hasil-label mb-1">Deskripsi</p>
                            <p class="mb-3"><?= nl2br(e($item['deskripsi'])) ?></p>

                            <p class="hasil-label mb-1">Rekomendasi penanganan</p>
                            <p class="mb-0"><?= nl2br(e($item['rekomendasi'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning" role="alert">
                    <strong>Sampah tidak ditemukan.</strong>
                    Tidak ada data yang cocok dengan &ldquo;<?= e($kataKunci) ?>&rdquo;.
                    Coba gunakan nama lain atau kata yang lebih umum, misalnya
                    &ldquo;plastik&rdquo;, &ldquo;kertas&rdquo;, atau &ldquo;baterai&rdquo;.
                </div>
            <?php endif; ?>
        <?php elseif (!$sudahMencari && $pesanError === ''): ?>
            <div class="alert alert-info" role="alert">
                Masukkan nama sampah pada kolom pencarian di atas untuk mulai mencari.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
