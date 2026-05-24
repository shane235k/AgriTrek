<?php
$context = stream_context_create(['http' => ['ignore_errors' => true]]);
$c = @file_get_contents('http://127.0.0.1:8000/login', false, $context);
preg_match('/<title>(.*?)<\/title>/is', $c, $matches);
echo isset($matches[1]) ? trim($matches[1]) : "No title found";
if (preg_match('/<div class="exception_message">\s*(.*?)\s*<\/div>/is', $c, $matches2)) {
    echo "\nException: " . trim(strip_tags($matches2[1]));
}
if (preg_match('/"message":\s*"(.*?)"/s', $c, $matches3)) {
    echo "\nMessage: " . trim($matches3[1]);
}
if (preg_match('/<div class="text-xl font-semibold mb-4">\s*(.*?)\s*<\/div>/is', $c, $matches4)) {
    echo "\nException Msg: " . trim(strip_tags($matches4[1]));
}
