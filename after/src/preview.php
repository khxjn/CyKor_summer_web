<?php
$url = $_GET['url'] ?? '';
$parts = parse_url($url);

$scheme = strtolower($parts['scheme'] ?? '');
$host = $parts['host'] ?? '';
$port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

if (
    !filter_var($url, FILTER_VALIDATE_URL) ||
    !in_array($scheme, ['http', 'https'], true) ||
    $host === '' ||
    !in_array($port, [80, 443], true)
) {
    http_response_code(400);
    exit('Invalid URL');
}

$ip = filter_var($host, FILTER_VALIDATE_IP)
    ? $host
    : gethostbyname($host);

if (
    filter_var(
        $ip,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
    ) === false
) {
    http_response_code(403);
    exit('Private or reserved address is not allowed');
}

$resolve = $host . ':' . $port . ':' . $ip;
$command =
    "curl -sS --connect-timeout 3 --max-time 5 --proto '=http,https' " .
    '--resolve ' . escapeshellarg($resolve) . ' ' .
    '-- ' . escapeshellarg($url);

$html = shell_exec($command);

if ($html === null) {
    http_response_code(502);
    exit('Preview request failed');
}

preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $title);
echo html_entity_decode(strip_tags($title[1] ?? $url));
