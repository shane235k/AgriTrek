<?php
$file = 'c:\\Users\\hrith\\OneDrive\\Desktop\\laravel project\\agritrek\\resources\\views\\welcome.blade.php';
$content = file_get_contents($file);
// Remove any digits followed by a colon and a space at the start of the line, possibly preceded by spaces
$cleaned = preg_replace('/^\s*\d+:\s/m', '', $content);
file_put_contents($file, $cleaned);
echo "Fixed welcome.blade.php\n";
