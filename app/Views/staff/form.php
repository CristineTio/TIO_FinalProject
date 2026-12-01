<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $u = $user; ?>
<div class="page-head"><div><h1><?= esc($title) ?></h1></div><a href="<?= site_url('staff') ?>" class="btn">← Back</a></div>
<div class="card">
    <form method="post" enctype="multipart/form-data" action="<?= site_url($u ? "staff/{$u['id']}" : 'staff') ?>" class="form">
        <?= csrf_field() ?>
        <div class="grid-2">
            <div class="field"><label for="full_name">Full name</label>
                <input id="full_name" name="full_name" maxlength="100" required value="<?= esc(old('full_name', $u['full_name'] ?? '')) ?>"></div>
            <div class="field"><label for="username">Username</label>
                <input id="username" name="username" maxlength="50" required value="<?= esc(old('username', $u['username'] ?? '')) ?>"></div>
        </div>
        <div class="grid-2">
            <div class="field"><label for="password">Password <?= $u ? '<small>(leave blank to keep)</small>' : '' ?></label>
                <input id="password" name="password" type="password" minlength="6" <?= $u ? '' : 'required' ?>></div>
            <div class="field"><label for="password_confirm">Confirm password</label>
                <input id="password_confirm" name="password_confirm" type="password" <?= $u ? '' : 'required' ?>></div>
        </div>
        <div class="field"><label for="avatar">Avatar</label>
            <input id="avatar" name="avatar" type="file" accept="image/*" onchange="previewImg(this)">
            <small>JPG/PNG/WEBP/GIF up to 2MB — automatically cropped to a 200×200 square.</small>
            <img id="img-preview" class="preview round" src="<?= ! empty($u['avatar']) ? base_url($u['avatar']) : '' ?>" style="<?= empty($u['avatar']) ? 'display:none' : '' ?>" alt="Avatar preview">
        </div>
        <div><button id="staff-save" class="btn btn-primary">Save Staff</button></div>
    </form>
</div>
<script>
function previewImg(input) {
    const img = document.getElementById('img-preview');
    if (input.files && input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.style.display = 'block'; }
}
</script>
<?= $this->endSection() ?>
