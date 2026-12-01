<?php if (session('success')): ?>
    <div class="alert alert-success" role="status"><?= esc(session('success')) ?></div>
<?php endif ?>
<?php if (session('error')): ?>
    <div class="alert alert-error" role="alert" id="error-alert"><?= esc(session('error')) ?></div>
<?php endif ?>
<?php if (session('errors')): ?>
    <div class="alert alert-error" role="alert"><ul>
        <?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?>
    </ul></div>
<?php endif ?>
