<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Login · NovaPOS</title>
    <meta name="description" content="Sign in to NovaPOS point-of-sale system.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
<main class="auth-wrap">
    <div class="card auth-card">
        <div class="brand"><span class="brand-logo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg></span>NovaPOS</div>
        <h1 class="sub" style="font-size:1rem;font-weight:400;text-align:center;color:var(--muted);margin-bottom:26px">Staff sign in</h1>
        <?= view('partials/flash') ?>
        <form method="post" action="<?= site_url('login') ?>" class="form">
            <?= csrf_field() ?>
            <div class="field"><label for="username">Username</label>
                <input id="username" name="username" value="<?= esc(old('username')) ?>" required autofocus></div>
            <div class="field"><label for="password">Password</label>
                <input id="password" type="password" name="password" required></div>
            <button id="login-submit" class="btn btn-primary" style="justify-content:center">Sign in</button>
        </form>
    </div>
</main>
</body>
</html>
