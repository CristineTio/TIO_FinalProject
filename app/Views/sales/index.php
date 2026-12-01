<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Sales History</h1><p>All recorded transactions</p></div>
    <a id="history-record-sale" href="<?= site_url('sales/new') ?>" class="btn btn-primary">+ Record Sale</a>
</div>
<div class="card">
    <?php if (! $sales): ?><div class="empty">No sales recorded yet.</div><?php else: ?>
    <div class="table-wrap"><table id="sales-table">
        <thead><tr><th>#</th><th>Product</th><th>Customer</th><th>Staff</th><th>Qty</th><th>Total</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($sales as $s): ?>
            <tr>
                <td class="muted"><?= $s['id'] ?></td>
                <td><div class="cell-flex"><?= view('partials/avatar', ['src' => $s['product_image'], 'name' => $s['product_name'], 'cls' => 'thumb']) ?><?= esc($s['product_name']) ?></div></td>
                <td><?= $s['customer_name'] ? esc($s['customer_name']) : '<span class="muted">Walk-in</span>' ?></td>
                <td><div class="cell-flex"><?= view('partials/avatar', ['src' => $s['staff_avatar'], 'name' => $s['staff_name'], 'cls' => 'avatar avatar-sm']) ?><?= esc($s['staff_name']) ?></div></td>
                <td><?= $s['quantity'] ?></td>
                <td class="money">₱<?= number_format($s['total_price'], 2) ?></td>
                <td class="muted"><?= date('M j, Y g:i A', strtotime($s['created_at'])) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <div class="pager"><?= $pager->links() ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
