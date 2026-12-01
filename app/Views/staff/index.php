<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Staff</h1><p>Manage accounts that can access the POS</p></div>
    <a id="add-staff" href="<?= site_url('staff/new') ?>" class="btn btn-primary">+ Add Staff</a>
</div>
<div class="card">
    <div class="table-wrap"><table>
        <thead><tr><th>Staff member</th><th>Username</th><th>Joined</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($staff as $u): ?>
            <tr>
                <td><div class="cell-flex"><?= view('partials/avatar', ['src' => $u['avatar'], 'name' => $u['full_name'], 'cls' => 'avatar']) ?>
                    <strong><?= esc($u['full_name']) ?></strong><?php if ($u['id'] == session('user_id')): ?> <span class="badge badge-ok">You</span><?php endif ?></div></td>
                <td class="muted">@<?= esc($u['username']) ?></td>
                <td class="muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                <td><div class="actions">
                    <a href="<?= site_url("staff/{$u['id']}/edit") ?>" class="btn btn-sm">Edit</a>
                    <?php if ($u['id'] != session('user_id')): ?>
                    <form method="post" action="<?= site_url("staff/{$u['id']}/delete") ?>" onsubmit="return confirm('Delete this staff member?')"><?= csrf_field() ?><button class="btn btn-sm btn-danger">Delete</button></form>
                    <?php endif ?>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
</div>
<?= $this->endSection() ?>
