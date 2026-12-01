<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Dashboard</h1><p>Welcome back, <?= esc(session('full_name')) ?>.</p></div>
    <a id="dash-record-sale" href="<?= site_url('sales/new') ?>" class="btn btn-primary">+ Record Sale</a>
</div>
<div class="stats">
    <div class="card stat"><div class="label">Revenue</div><div class="value">₱<?= number_format($revenue, 2) ?></div></div>
    <div class="card stat"><div class="label">Transactions</div><div class="value"><?= $saleCount ?></div></div>
    <div class="card stat"><div class="label">Active Products</div><div class="value"><?= $productCount ?></div></div>
    <div class="card stat"><div class="label">Customers</div><div class="value"><?= $customerCount ?></div></div>
</div>
<div class="two-col">
    <div class="card">
        <h2>Recent Sales</h2>
        <?php if (! $recent): ?><div class="empty">No sales yet.</div><?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Product</th><th>Customer</th><th>Qty</th><th>Total</th></tr></thead>
            <tbody><?php foreach ($recent as $s): ?>
                <tr><td><?= esc($s['product_name']) ?></td><td class="muted"><?= esc($s['customer_name'] ?? 'Walk-in') ?></td>
                    <td><?= $s['quantity'] ?></td><td class="money">₱<?= number_format($s['total_price'], 2) ?></td></tr>
            <?php endforeach ?></tbody>
        </table></div><?php endif ?>
    </div>
    <div class="card">
        <h2>Low Stock</h2>
        <?php if (! $lowStock): ?><div class="empty">All products well stocked.</div><?php else: ?>
        <?php foreach ($lowStock as $p): ?>
            <div class="cell-flex" style="justify-content:space-between;padding:8px 0">
                <span><?= esc($p['name']) ?></span>
                <span class="badge <?= $p['stock_quantity'] == 0 ? 'badge-out' : 'badge-low' ?>"><?= $p['stock_quantity'] ?> left</span>
            </div>
        <?php endforeach; endif ?>
    </div>
</div>
<?= $this->endSection() ?>
