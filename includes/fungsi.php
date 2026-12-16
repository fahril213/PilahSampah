<?php
// Batas panjang teks pencarian (untuk pengujian BVA: 49 dan 50 diterima, 51 ditolak)
const BATAS_PANJANG_PENCARIAN = 50;

function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function kelasBadge(string $kategori): string
{
    $peta = [
        'Mudah terurai'           => 'success',
        'Dapat digunakan kembali' => 'primary',
        'Dapat didaur ulang'      => 'info',
        'Mengandung B3'           => 'danger',
        'Sampah lainnya'          => 'secondary',
    ];

    return $peta[$kategori] ?? 'secondary';
}

/**
 * Ambil daftar kategori unik dari database, diurutkan sesuai urutan baku.
 */
function daftarKategori(PDO $pdo): array
{
    $sql = "SELECT DISTINCT kategori
            FROM sampah
            ORDER BY FIELD(kategori,
                'Mudah terurai',
                'Dapat digunakan kembali',
                'Dapat didaur ulang',
                'Mengandung B3',
                'Sampah lainnya')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Tampilkan satu kartu data sampah: nama, kategori, deskripsi, rekomendasi.
 */
function kartuSampah(array $item): void
{
    ?>
    <div class="card hasil-card shadow-sm mb-3 h-100">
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
    <?php
}
