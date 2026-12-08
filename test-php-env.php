<?php

echo '<pre>';

echo "PHP VERSION: " . PHP_VERSION . "\n";
echo "PHP SAPI: " . PHP_SAPI . "\n";
echo "PHP INI: " . php_ini_loaded_file() . "\n";

echo "CURL VERSION:\n";
print_r(curl_version());

echo "\nDNS TEST:\n";

$host = 'www.arcgis.com';
$ip = gethostbyname($host);

echo "Host: {$host}\n";
echo "IP: {$ip}\n";

echo "\nHTTP TEST:\n";

$ch = curl_init('https://www.arcgis.com/sharing/rest?f=json');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 30,
    CURLOPT_TIMEOUT => 60,
]);

$result = curl_exec($ch);

echo "HTTP: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . "\n";
echo "IP: " . curl_getinfo($ch, CURLINFO_PRIMARY_IP) . "\n";
echo "ERROR: " . curl_error($ch) . "\n";

curl_close($ch);

echo '</pre>';
