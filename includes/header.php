<?php
$judulHalaman  = $judulHalaman ?? 'PilahSampah';
$halamanAktif  = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman, ENT_QUOTES, 'UTF-8') ?> - PilahSampah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">PilahSampah</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link <?= $halamanAktif === 'index.php' ? 'active fw-semibold' : '' ?>" href="index.php">Cari</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $halamanAktif === 'katalog.php' ? 'active fw-semibold' : '' ?>" href="katalog.php">Katalog</a>
            </li>
        </ul>
    </div>
</nav>
<main class="container py-4">
