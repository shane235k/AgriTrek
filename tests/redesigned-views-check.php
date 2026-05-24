<?php

/**
 * Validation script specifically checking our redesigned pages.
 * Run: php tests/redesigned-views-check.php
 */

$base = 'http://127.0.0.1:8000';
$cookieFile = sys_get_temp_dir() . '/agritrek_redesigned_cookies.txt';
@unlink($cookieFile);

$passed = 0;
$failed = 0;
$issues = [];

function request(string $method, string $url, array $opts = []): array
{
    global $cookieFile;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_FOLLOWLOCATION => $opts['follow'] ?? false,
        CURLOPT_TIMEOUT => 15,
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
        'syntax error',
        'ParseError',
    ];
    foreach ($needles as $n) {
        if (stripos($html, $n) !== false) {
            return $n;
        }
    }
    return null;
}

echo "\n🎨 AgriTrek Redesigned UI Pages Validation\n";
echo str_repeat('=', 50) . "\n\n";

// ── 1. Authenticate ──
$loginPage = request('GET', "{$base}/login");
preg_match('/name="_token" value="([^"]+)"/', $loginPage['body'], $m);
$token = $m[1] ?? '';

if (! $token) {
    echo "Could not obtain CSRF token from login page. Ensure server is running at {$base}.\n";
    exit(1);
}

$auth = request('POST', "{$base}/login", [
    'body' => http_build_query([
        '_token' => $token,
        'email' => 'admin@agritrek.com',
        'password' => 'password',
    ]),
    'headers' => ['Content-Type: application/x-www-form-urlencoded'],
]);

if ($auth['code'] !== 302) {
    echo "Authentication failed! Status: {$auth['code']}\n";
    exit(1);
}

echo "Authenticated successfully! Validating page renders:\n\n";

// ── 2. Validate Pages ──
$pages = [
    'Aerial Map Page' => '/admin/map',
    'Trajectory Clusters' => '/admin/trajectory',
    'Land Records Index' => '/admin/lands',
    'Govt Schemes Index' => '/admin/schemes',
    'Farmers Report View' => '/admin/reports/farmers',
    'Land Records Report View' => '/admin/reports/lands',
    'Govt Schemes Report View' => '/admin/reports/schemes',
    'Drone Analytics Report View' => '/admin/reports/drone',
    'Trajectory Clusters Report View' => '/admin/reports/clusters',
];

foreach ($pages as $label => $path) {
    $r = request('GET', "{$base}{$path}");
    $err = htmlHasError($r['body']);
    
    check("{$label} Loads (HTTP 200)", $r['code'] === 200, "got {$r['code']}");
    check("{$label} No Compile/Blade Errors", $err === null, $err ?? '');
}

echo "\n" . str_repeat('=', 50) . "\n";
echo "RESULT: {$passed} passed, {$failed} failed\n";

if ($issues) {
    echo "\nIssues Found:\n";
    foreach ($issues as $i) {
        echo "  • {$i}\n";
    }
}
echo "\n";

@unlink($cookieFile);
exit($failed > 0 ? 1 : 0);
