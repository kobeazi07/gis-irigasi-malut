<?php

$host = 'www.arcgis.com';

echo "PHP DNS Test\n";

$start = microtime(true);
$ip = gethostbyname($host);
$duration = microtime(true) - $start;

echo "Host: {$host}\n";
echo "IP: {$ip}\n";
echo "Duration: " . round($duration, 3) . " seconds\n";

if ($ip === $host) {
    echo "DNS FAILED\n";
} else {
    echo "DNS SUCCESS\n";
}
