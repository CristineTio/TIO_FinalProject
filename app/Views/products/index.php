<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Products</h1><p><?= $showArchived ? 'Archived products' : 'Manage your catalog and stock' ?></p></div>
    <div class="actions">
        <a id="toggle-archived" href="<?= site_url('products' . ($showArchived ? '' : '?archived=1')) ?>" class="btn"><?= $showArchived ? 'View active' : 'View archived' ?></a>
        <a id="add-product" href="<?= site_url('products/new') ?>" class="btn btn-primary">+ Add Product</a>
    </div>
</div>
<div class="card">
    <?php if (! $products): ?><div class="empty">No products found.</div><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Added</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): $q = (int) $p['stock_quantity']; ?>
            <tr>
                <td><div class="cell-flex"><?= view('partials/avatar', ['src' => $p['image'], 'name' => $p['name'], 'cls' => 'thumb']) ?><strong><?= esc($p['name']) ?></strong></div></td>
                <td class="money">₱<?= number_format($p['price'], 2) ?></td>
                <td><span class="badge <?= $q === 0 ? 'badge-out' : ($q <= 5 ? 'badge-low' : 'badge-ok') ?>"><?= $q ?> in stock</span></td>
                <td class="muted"><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                <td><div class="actions">
                    <?php if ($showArchived): ?>
                        <form method="post" action="<?= site_url("products/{$p['id']}/restore") ?>"><?= csrf_field() ?><button class="btn btn-sm">Restore</button></form>
                    <?php else: ?>
                        <a href="<?= site_url("products/{$p['id']}/edit") ?>" class="btn btn-sm">Edit</a>
                        <form method="post" action="<?= site_url("products/{$p['id']}/delete") ?>" onsubmit="return confirm('Delete this product? (It will be archived if it has sales.)')"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Delete</button></form>
                    <?php endif ?>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div><?php endif ?>
</div>
<?= $this->endSection() ?>
