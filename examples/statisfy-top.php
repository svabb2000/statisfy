<?php

declare(strict_types=1);

// Preia top 10 site-uri (ultima lună) din API-ul public Statisfy.
$url = 'https://statisfy.ro/api/v1/rankings?period=luna&per_page=10';
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => "Accept: application/json\r\nUser-Agent: Statisfy-Example/1.0 (+https://statisfy.ro)\r\n",
        'timeout' => 10,
        'ignore_errors' => true,
    ],
]);

$body = @file_get_contents($url, false, $context);
if ($body === false) {
    fwrite(STDERR, "Eroare: nu s-a putut contacta API-ul Statisfy.\n");
    exit(1);
}

// Verifică codul HTTP din răspuns.
$statusLine = $http_response_header[0] ?? '';
if (!preg_match('/\s(\d{3})\s/', $statusLine, $m) || (int) $m[1] !== 200) {
    fwrite(STDERR, "Eroare: răspuns invalid de la API ($statusLine).\n");
    exit(1);
}

$payload = json_decode($body, true);
if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
    fwrite(STDERR, "Eroare: răspuns JSON neașteptat.\n");
    exit(1);
}

foreach ($payload['data'] as $site) {
    $position = $site['position'] ?? '?';
    $name = $site['name'] ?? '(necunoscut)';
    $domain = $site['domain'] ?? '-';
    $stats = (!empty($site['private_stats']) || $site['pageviews'] === null)
        ? 'statistici private'
        : ((int) $site['pageviews']) . ' vizualizări';

    echo "#{$position}  {$name} — {$domain} — {$stats}\n";
}
