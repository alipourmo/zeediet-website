<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Tehran');
session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function esc(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function database(): PDO {
    $path = getenv('ZEEDIET_SITE_DB') ?: __DIR__.'/storage/site.sqlite';
    $db = new PDO('sqlite:'.$path, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('CREATE TABLE IF NOT EXISTS reservations (external_id TEXT PRIMARY KEY, name TEXT NOT NULL, phone TEXT NOT NULL, preferred_date TEXT NOT NULL, preferred_time TEXT NOT NULL, delivered INTEGER NOT NULL DEFAULT 0, created_at TEXT NOT NULL)');
    return $db;
}
function deliver(array $row): bool {
    $url = getenv('ZEEDIET_PANEL_API') ?: '';
    $token = getenv('RESERVATION_API_TOKEN') ?: '';
    if (!$url || strlen($token) < 32 || !str_starts_with($url, 'https://')) return false;
    $payload = array_intersect_key($row, array_flip(['external_id','name','phone','preferred_date','preferred_time']));
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json', 'Authorization: Bearer '.$token],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR)]);
    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $status === 200 && is_string($response) && (json_decode($response, true)['accepted'] ?? false) === true;
}
