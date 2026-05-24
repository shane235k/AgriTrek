<?php

/**
 * Browser-style validation — checks HTML content, not just HTTP codes.
 * Run: php tests/browser-check.php
 */

$base = 'http://127.0.0.1:8000';
$cookieFile = sys_get_temp_dir() . '/agritrek_browser_cookies.txt';
@unlink($cookieFile);

$passed = 0;
$failed = 0;
$issues = [];

function browserRequest(string $method, string $url, array $opts = []): array
{
    global $cookieFile;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_FOLLOWLOCATION => $opts['follow'] ?? false,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_COOKIEJAR => $cookieFile,
        CURLOPT_COOKIEFILE => $cookieFile,
        CURLOPT_HTTPHEADER => $opts['headers'] ?? [],
    ]);
    if (! empty($opts['body'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $opts['body']);
    }
    $raw = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    return [
        'code' => $code,
        'headers' => substr($raw ?: '', 0, $headerSize),
        'body' => substr($raw ?: '', $headerSize),
    ];
}

function check(string $label, bool $ok, string $detail = ''): void
{
    global $passed, $failed, $issues;
    if ($ok) {
        $passed++;
        echo "  ✓ {$label}\n";
    } else {
        $failed++;
        $msg = "  ✗ {$label}" . ($detail ? " — {$detail}" : '');
        echo "{$msg}\n";
        $issues[] = $label . ($detail ? ": {$detail}" : '');
    }
}

function htmlHasError(string $html): ?string
{
    $needles = [
        'Whoops, something went wrong',
        'Symfony\\Component',
        'Internal Server Error',
        'SQLSTATE[',
        'Undefined variable',
        'Call to undefined',
        '403 Forbidden',
        'Unauthorized access',
    ];
    foreach ($needles as $n) {
        if (stripos($html, $n) !== false) {
            return $n;
        }
    }
    return null;
}

echo "\n🌐 AgriTrek Browser Validation\n";
echo str_repeat('=', 50) . "\n\n";

// ── 1. Public pages ──
echo "PUBLIC PAGES\n";
$home = browserRequest('GET', "{$base}/");
check('Homepage loads (200)', $home['code'] === 200);
check('Homepage has AgriTrek branding', stripos($home['body'], 'AgriTrek') !== false || stripos($home['body'], 'agri') !== false);
$err = htmlHasError($home['body']);
check('Homepage no PHP errors', $err === null, $err ?? '');

$login = browserRequest('GET', "{$base}/login");
check('Login page loads (200)', $login['code'] === 200);
check('Login has email field', str_contains($login['body'], 'name="email"'));
check('Login has password field', str_contains($login['body'], 'name="password"'));
$err = htmlHasError($login['body']);
check('Login page no errors', $err === null, $err ?? '');

// ── 2. Auth flow ──
echo "\nAUTHENTICATION\n";
preg_match('/name="_token" value="([^"]+)"/', $login['body'], $m);
$token = $m[1] ?? '';
check('Login CSRF token present', $token !== '');

$auth = browserRequest('POST', "{$base}/login", [
    'body' => http_build_query([
        '_token' => $token,
        'email' => 'admin@agritrek.com',
        'password' => 'password',
    ]),
    'headers' => ['Content-Type: application/x-www-form-urlencoded'],
]);
check('Admin login succeeds (302)', $auth['code'] === 302);

// ── 3. Admin + Weather (logged in) ──
echo "\nADMIN & WEATHER (authenticated)\n";

$pages = [
    'Admin Dashboard' => '/admin/dashboard',
    'Weather Command Center' => '/admin/weather',
    'Weather Districts' => '/admin/weather/districts',
    'Weather Analytics' => '/admin/weather/analytics',
    'Weather Alerts' => '/admin/weather/alerts',
    'Weather History' => '/admin/weather/history',
    'Weather Map' => '/admin/weather/map',
];

foreach ($pages as $label => $path) {
    $r = browserRequest('GET', "{$base}{$path}");
    $err = htmlHasError($r['body']);
    check("{$label} HTTP 200", $r['code'] === 200, "got {$r['code']}");
    check("{$label} no errors in HTML", $err === null, $err ?? '');
}

$weather = browserRequest('GET', "{$base}/admin/weather");
check('Weather page has Command Center title', stripos($weather['body'], 'Weather Command Center') !== false || stripos($weather['body'], 'Weather Intel') !== false);
check('Weather page has ApexCharts', stripos($weather['body'], 'apexcharts') !== false || stripos($weather['body'], 'ApexCharts') !== false);
check('Weather page has district selector', stripos($weather['body'], 'district') !== false);
check('Weather page has sync button', stripos($weather['body'], 'Sync') !== false);

// ── 4. Weather APIs ──
echo "\nWEATHER APIs (JSON)\n";
$apis = [
    'Chart API' => '/admin/weather/api/chart-data',
    'Map overlay API' => '/admin/weather/api/map-overlay',
    'Widget API' => '/admin/weather/api/widget',
];
foreach ($apis as $label => $path) {
    $r = browserRequest('GET', "{$base}{$path}");
    $json = json_decode($r['body'], true);
    check("{$label} HTTP 200", $r['code'] === 200, "got {$r['code']}");
    check("{$label} valid JSON", is_array($json), 'invalid json');
}

$widget = json_decode(browserRequest('GET', "{$base}/admin/weather/api/widget")['body'], true);
check('Widget has temperature', isset($widget['temperature']));
check('Widget has district', ! empty($widget['district']));

// ── 5. Guest blocked correctly ──
echo "\nSECURITY\n";
@unlink($cookieFile);
$guestWeather = browserRequest('GET', "{$base}/admin/weather");
check('Guest weather redirects to login', $guestWeather['code'] === 302);

// ── 6. Database has data ──
echo "\nDATABASE\n";
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$logs = App\Models\WeatherLog::count();
$alerts = App\Models\WeatherAlert::count();
check("Weather logs in DB ({$logs})", $logs > 0);
check('Weather alerts table readable', $alerts >= 0);

@unlink($cookieFile);

echo "\n" . str_repeat('=', 50) . "\n";
echo "RESULT: {$passed} passed, {$failed} failed\n";
if ($issues) {
    echo "\nIssues:\n";
    foreach ($issues as $i) {
        echo "  • {$i}\n";
    }
}
echo "\n";
exit($failed > 0 ? 1 : 0);
