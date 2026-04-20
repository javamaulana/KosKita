<?php

use App\Core\Auth;

$currentUser = Auth::user();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? APP_NAME) . ' - ' . APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f7f9fc; }
        .card-koskita { border: 0; border-radius: 16px; box-shadow: 0 8px 24px rgba(15, 23, 42, .08); }
    </style>
</head>
<body>
<?php if ($currentUser): ?>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('/dashboard')) ?>"><?= e(APP_NAME) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/dashboard')) ?>">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/my-bills')) ?>">Tagihan Saya</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/history')) ?>">Riwayat Saya</a></li>
                <?php if ($currentUser['role'] === 'ADMIN'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/periods')) ?>">Kelola Tagihan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/residents')) ?>">Penghuni</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/finance')) ?>">Keuangan</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/profile')) ?>">Profil</a></li>
            </ul>
            <span class="me-3 small text-muted"><?= e($currentUser['name']) ?> (<?= e($currentUser['role']) ?>)</span>
            <form method="post" action="<?= e(url('/logout')) ?>">
                <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="container py-4">
    <?php if ($msg = get_flash('success')): ?>
        <div class="alert alert-success"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = get_flash('error')): ?>
        <div class="alert alert-danger"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php require $viewPath; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
