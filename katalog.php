<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/fungsi.php';

$daftarSampah = [];
$pesanError   = '';

try {
    $stmt = $pdo->prepare(
        'SELECT id, nama, kategori, kata_kunci, deskripsi, rekomendasi
         FROM sampah
         ORDER BY nama ASC'
    );
    $stmt->execute();
    $daftarSampah = $stmt->fetchAll();
} catch (PDOException $e) {
    $pesanError = 'Terjadi kesalahan saat memuat katalog. Silakan coba lagi.';
}

$judulHalaman = 'Katalog Jenis Sampah';
require __DIR__ . '/includes/header.php';
?>

<div class="text-center mb-4">
    <h1 class="h3 fw-bold hero-title text-success">Katalog Jenis Sampah</h1>
    <p class="text-muted mb-0">
        Daftar seluruh jenis sampah beserta kategori, deskripsi, dan rekomendasi penanganannya.
    </p>
</div>

<?php if ($pesanError !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= e($pesanError) ?>
    </div>
<?php elseif (count($daftarSampah) > 0): ?>
    <p class="text-muted text-center">
        Total <strong><?= count($daftarSampah) ?></strong> jenis sampah.
    </p>

    <div class="row row-cols-1 row-cols-lg-2 g-3">
        <?php foreach ($daftarSampah as $item): ?>
            <div class="col">
                <?php kartuSampah($item); ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning" role="alert">
        Belum ada data sampah di database.
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
