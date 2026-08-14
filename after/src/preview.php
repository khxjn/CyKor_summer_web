<?php
$url = $_GET['url'] ?? '';
$parts = parse_url($url);

$scheme = strtolower($parts['scheme'] ?? '');
$host = $parts['host'] ?? '';

if (
    !filter_var($url, FILTER_VALIDATE_URL) ||
    !in_array($scheme, ['http', 'https'], true) ||
    $host === ''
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
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT => 5,
    CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
]);
$html = curl_exec($ch);
if ($html === false) {
    curl_close($ch);
    http_response_code(502);
    exit('Preview request failed');
}
curl_close($ch);

preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $title);
echo html_entity_decode(strip_tags($title[1] ?? $url));
