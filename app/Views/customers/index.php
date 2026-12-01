<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Customers</h1><p>Manage your customer directory</p></div>
    <a id="add-customer" href="<?= site_url('customers/new') ?>" class="btn btn-primary">+ Add Customer</a>
</div>
<div class="card">
    <?php if (! $customers): ?><div class="empty">No customers yet.</div><?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Added</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><div class="cell-flex"><?= view('partials/avatar', ['src' => null, 'name' => $c['full_name'], 'cls' => 'avatar']) ?><strong><?= esc($c['full_name']) ?></strong></div></td>
                <td><?= esc($c['email']) ?></td>
                <td class="muted"><?= esc($c['phone'] ?? '—') ?></td>
                <td class="muted"><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
                <td><div class="actions">
                    <a href="<?= site_url("customers/{$c['id']}/edit") ?>" class="btn btn-sm">Edit</a>
                    <form method="post" action="<?= site_url("customers/{$c['id']}/delete") ?>" onsubmit="return confirm('Delete this customer?')"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Delete</button></form>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div><?php endif ?>
</div>
<?= $this->endSection() ?>
