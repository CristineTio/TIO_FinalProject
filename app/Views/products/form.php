<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $p = $product; ?>
<div class="page-head"><div><h1><?= esc($title) ?></h1></div><a href="<?= site_url('products') ?>" class="btn">← Back</a></div>
<div class="card">
    <form method="post" enctype="multipart/form-data" action="<?= site_url($p ? "products/{$p['id']}" : 'products') ?>" class="form">
        <?= csrf_field() ?>
        <div class="field"><label for="name">Name</label>
            <input id="name" name="name" maxlength="100" required value="<?= esc(old('name', $p['name'] ?? '')) ?>"></div>
        <div class="grid-2">
            <div class="field"><label for="price">Price (₱)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" required value="<?= esc(old('price', $p['price'] ?? '')) ?>"></div>
            <div class="field"><label for="stock_quantity">Stock quantity</label>
                <input id="stock_quantity" name="stock_quantity" type="number" min="0" required value="<?= esc(old('stock_quantity', $p['stock_quantity'] ?? 0)) ?>"></div>
        </div>
        <div class="field"><label for="image">Product image</label>
            <input id="image" name="image" type="file" accept="image/*" onchange="previewImg(this)">
            <small>JPG/PNG/WEBP/GIF up to 2MB — automatically cropped to 400×400.</small>
            <img id="img-preview" class="preview" src="<?= ! empty($p['image']) ? base_url($p['image']) : '' ?>" style="<?= empty($p['image']) ? 'display:none' : '' ?>" alt="Preview">
        </div>
        <div><button id="product-save" class="btn btn-primary">Save Product</button></div>
    </form>
</div>
<script>
function previewImg(input) {
    const img = document.getElementById('img-preview');
    if (input.files && input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.style.display = 'block'; }
}
</script>
<?= $this->endSection() ?>
