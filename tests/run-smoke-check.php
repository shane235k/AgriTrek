<?php

/**
 * Live smoke test — run while `php artisan serve` is active.
 * Usage: php tests/run-smoke-check.php
 */

$base = 'http://127.0.0.1:8000';
$cookieFile = sys_get_temp_dir() . '/agritrek_smoke_cookies.txt';
@unlink($cookieFile);

function http(string $method, string $url, array $opts = []): array
{
    global $cookieFile;
    $ch = curl_init($url);
    $headers = $opts['headers'] ?? [];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_COOKIEJAR => $cookieFile,
        CURLOPT_COOKIEFILE => $cookieFile,
        CURLOPT_HTTPHEADER => $headers,
    ]);
    if (! empty($opts['body'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $opts['body']);
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['code' => $code, 'raw' => $raw ?: ''];
}

function ok(int $code, array $allowed): string
{
    return in_array($code, $allowed, true) ? '✓' : '✗';
}

echo "=== AgriTrek Live Smoke Test ===\n\n";

$r = http('GET', "{$base}/");
echo ok($r['code'], [200]) . " Homepage: {$r['code']}\n";

$r = http('GET', "{$base}/login");
echo ok($r['code'], [200]) . " Login page: {$r['code']}\n";

$r = http('GET', "{$base}/admin/weather");
echo ok($r['code'], [302]) . " Weather guest redirect: {$r['code']}\n";

preg_match('/name="_token" value="([^"]+)"/', $r['raw'] ?? '', $m);
$token = $m[1] ?? '';
if (! $token) {
    preg_match('/name="_token" value="([^"]+)"/', http('GET', "{$base}/login")['raw'], $m2);
    $token = $m2[1] ?? '';
}

if ($token) {
    $login = http('POST', "{$base}/login", [
        'body' => http_build_query([
            '_token' => $token,
            'email' => 'admin@agritrek.com',
            'password' => 'password',
        ]),
        'headers' => ['Content-Type: application/x-www-form-urlencoded'],
    ]);
    echo ok($login['code'], [302]) . " Admin login POST: {$login['code']}\n";

    $weather = http('GET', "{$base}/admin/weather");
    echo ok($weather['code'], [200]) . " Weather dashboard (logged in): {$weather['code']}\n";

    $widget = http('GET', "{$base}/admin/weather/api/widget");
    echo ok($widget['code'], [200]) . " Weather API widget JSON: {$widget['code']}\n";

    foreach (['districts', 'analytics', 'alerts', 'history', 'map'] as $page) {
        $p = http('GET', "{$base}/admin/weather/{$page}");
        echo ok($p['code'], [200]) . " Weather /{$page}: {$p['code']}\n";
    }
} else {
    echo "✗ CSRF token not found — skip authenticated checks\n";
}

@unlink($cookieFile);
echo "\nDone.\n";
