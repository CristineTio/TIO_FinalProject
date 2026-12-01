<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $c = $customer; ?>
<div class="page-head"><div><h1><?= esc($title) ?></h1></div><a href="<?= site_url('customers') ?>" class="btn">← Back</a></div>
<div class="card">
    <form method="post" action="<?= site_url($c ? "customers/{$c['id']}" : 'customers') ?>" class="form">
        <?= csrf_field() ?>
        <div class="field"><label for="full_name">Full name</label>
            <input id="full_name" name="full_name" maxlength="100" required value="<?= esc(old('full_name', $c['full_name'] ?? '')) ?>"></div>
        <div class="grid-2">
            <div class="field"><label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="100" required value="<?= esc(old('email', $c['email'] ?? '')) ?>"></div>
            <div class="field"><label for="phone">Phone <small>(optional)</small></label>
                <input id="phone" name="phone" maxlength="20" value="<?= esc(old('phone', $c['phone'] ?? '')) ?>"></div>
        </div>
        <div><button id="customer-save" class="btn btn-primary">Save Customer</button></div>
    </form>
</div>
<?= $this->endSection() ?>
