<?php
$seg  = service('uri')->getSegment(1);
$icon = static fn(string $d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
$nav  = [
    ''          => ['Dashboard', '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>'],
    'sales/new' => ['Record Sale', '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>'],
    'sales'     => ['Sales History', '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>'],
    'products'  => ['Products', '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.7z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>'],
    'customers' => ['Customers', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>'],
    'staff'     => ['Staff', '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
];
$path   = trim(service('uri')->getPath(), '/');
$active = static fn(string $k) => $k === '' ? $path === '' : ($k === 'sales' ? $path === 'sales' : str_starts_with($path, $k));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'POS') ?> · NovaPOS</title>
    <meta name="description" content="NovaPOS – point-of-sale system for managing products, customers, staff and sales.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <a href="<?= site_url('/') ?>" class="brand"><span class="brand-logo"><?= $icon('<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>') ?></span>NovaPOS</a>
        <nav class="nav">
            <?php foreach ($nav as $uri => [$label, $svg]): ?>
                <a id="nav-<?= $uri === '' ? 'dashboard' : str_replace('/', '-', $uri) ?>" href="<?= site_url($uri) ?>" class="<?= $active($uri) ? 'active' : '' ?>"><?= $icon($svg) ?><?= $label ?></a>
            <?php endforeach ?>
        </nav>
        <div class="me">
            <?= view('partials/avatar', ['src' => session('avatar'), 'name' => session('full_name'), 'cls' => 'avatar']) ?>
            <div style="flex:1;min-width:0">
                <strong style="font-size:.9rem"><?= esc(session('full_name')) ?></strong>
                <small>@<?= esc(session('username')) ?></small>
            </div>
            <a id="logout-btn" href="<?= site_url('logout') ?>" class="btn btn-sm" title="Log out"><?= $icon('<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>') ?></a>
        </div>
    </aside>
    <main class="main">
        <?= view('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>
</body>
</html>
