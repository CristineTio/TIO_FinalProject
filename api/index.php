<?php

/**
 * Vercel entry point.
 *
 * Vercel's filesystem is read-only except /tmp, so CodeIgniter's writable
 * folder is relocated there (see app/Config/Paths.php), then the normal
 * public/index.php front controller is booted.
 */
foreach (['cache', 'logs', 'session', 'uploads', 'debugbar'] as $dir) {
    if (! is_dir('/tmp/writable/' . $dir)) {
        @mkdir('/tmp/writable/' . $dir, 0777, true);
    }
}

// The dev server passes the routed script; make CI see the real request path.
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';
$_SERVER['PHP_SELF']        = '/index.php';

require __DIR__ . '/../public/index.php';
