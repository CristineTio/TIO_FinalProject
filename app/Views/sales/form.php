<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-head"><div><h1>Record Sale</h1><p>Sold by <?= esc(session('full_name')) ?></p></div></div>
<div class="card">
    <?php if (! $products): ?>
        <div class="empty">No active products. <a href="<?= site_url('products/new') ?>" style="color:var(--accent)">Add one first.</a></div>
    <?php else: ?>
    <form method="post" action="<?= site_url('sales') ?>" class="form" id="sale-form">
        <?= csrf_field() ?>
        <div class="field"><label for="product_id">Product</label>
            <select id="product_id" name="product_id" required>
                <option value="">— Select a product —</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-stock="<?= $p['stock_quantity'] ?>" <?= old('product_id') == $p['id'] ? 'selected' : '' ?>>
                        <?= esc($p['name']) ?> — ₱<?= number_format($p['price'], 2) ?> (<?= $p['stock_quantity'] ?> in stock)
                    </option>
                <?php endforeach ?>
            </select></div>
        <div class="grid-2">
            <div class="field"><label for="customer_id">Customer <small>(optional)</small></label>
                <select id="customer_id" name="customer_id">
                    <option value="">Walk-in customer</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= old('customer_id') == $c['id'] ? 'selected' : '' ?>><?= esc($c['full_name']) ?></option>
                    <?php endforeach ?>
                </select></div>
            <div class="field"><label for="quantity">Quantity</label>
                <input id="quantity" name="quantity" type="number" min="1" required value="<?= esc(old('quantity', 1)) ?>">
                <small id="stock-hint"></small></div>
        </div>
        <div class="summary"><span class="muted">Total</span><span class="total" id="total">₱0.00</span></div>
        <div><button id="sale-submit" class="btn btn-primary">Complete Sale</button></div>
    </form>
    <?php endif ?>
</div>
<script>
(() => {
    const sel = document.getElementById('product_id'), qty = document.getElementById('quantity');
    if (!sel) return;
    const total = document.getElementById('total'), hint = document.getElementById('stock-hint');
    const fmt = n => '₱' + n.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    function update() {
        const o = sel.selectedOptions[0], price = +(o?.dataset.price || 0), stock = +(o?.dataset.stock || 0), q = +qty.value || 0;
        total.textContent = fmt(price * q);
        if (!o?.value) { hint.textContent = ''; return; }
        hint.textContent = q > stock ? `⚠ Only ${stock} available` : `${stock} available`;
        hint.style.color = q > stock ? 'var(--danger)' : '';
    }
    sel.addEventListener('change', update); qty.addEventListener('input', update); update();
})();
</script>
<?= $this->endSection() ?>
