<?php

declare(strict_types=1);

// Inject serverless-safe defaults for CodeIgniter 4 on Vercel PHP 8.4
$defaults = [
    'VERCEL'         => '1',
    'CI_ENVIRONMENT' => 'production',
    'DB_SCHEMA'      => 'remindme',
    'PGSSLMODE'      => 'require',
    'PGCONNECT_TIMEOUT' => '8',
    'GEMINI_MODEL'   => 'gemini-3.8-flash',
];

foreach ($defaults as $key => $value) {
    $current = getenv($key);
    if ($current === false || $current === '') {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// Vercel terminates TLS at the edge proxy and forwards HTTP to PHP; mark request HTTPS
// so CodeIgniter 4's Request::isSecure() and secure cookies work cleanly.
if (
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || getenv('VERCEL')
) {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}

// Create writable /tmp directories on Vercel's read-only filesystem
foreach ([
    '/tmp/writable/cache',
    '/tmp/writable/debugbar',
    '/tmp/writable/logs',
    '/tmp/writable/session',
    '/tmp/writable/uploads',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Ensure isolated Neon PostgreSQL schema, tables, ci_sessions, and demo user exist (runs once per warm container)
require_once __DIR__ . '/../app/Libraries/PostgresBootstrapper.php';
\App\Libraries\PostgresBootstrapper::ensureReady();

require __DIR__ . '/../public/index.php';
