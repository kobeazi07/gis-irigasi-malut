<?php

$url = 'https://www.arcgis.com/sharing/rest';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => true,
    CURLOPT_NOBODY => true,
    CURLOPT_CONNECTTIMEOUT => 20,
    CURLOPT_TIMEOUT => 30,
]);

$response = curl_exec($ch);

$result = [
    'success' => $response !== false,
    'http_code' => curl_getinfo($ch, CURLINFO_HTTP_CODE),
    'primary_ip' => curl_getinfo($ch, CURLINFO_PRIMARY_IP),
    'total_time' => curl_getinfo($ch, CURLINFO_TOTAL_TIME),
    'error' => curl_error($ch),
];

curl_close($ch);

header('Content-Type: application/json');

echo json_encode($result, JSON_PRETTY_PRINT);
