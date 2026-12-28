<?php
require __DIR__.'/../bootstrap.php';
require __DIR__.'/../jalali.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit; }
$digits = static fn ($s) => strtr(trim((string)$s), array_combine(preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY), str_split('01234567890123456789')));
$name = trim((string)($_POST['name'] ?? ''));
$phone = $digits($_POST['phone'] ?? '');
$date = jalali_to_iso((string)($_POST['date'] ?? '')) ?? '';
$time = $digits($_POST['time'] ?? '');
$parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
if ($name === '' || mb_strlen($name) > 120 || !preg_match('/^09[0-9]{9}$/', $phone)
    || !$parsed || $parsed->format('Y-m-d') !== $date || $date < date('Y-m-d')
    || !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $time)
    || $time < '08:00' || $time > '20:00'
    || ($date === date('Y-m-d') && $time <= date('H:i'))
    || time() - ($_SESSION['last_reservation'] ?? 0) < 30) {
    $_SESSION['error'] = true;
} else {
    $hex = bin2hex(random_bytes(16));
    $hex[12] = '4'; $hex[16] = dechex((hexdec($hex[16]) & 3) | 8);
    $id = substr($hex,0,8).'-'.substr($hex,8,4).'-'.substr($hex,12,4).'-'.substr($hex,16,4).'-'.substr($hex,20);
    $row = ['external_id'=>$id,'name'=>$name,'phone'=>$phone,'preferred_date'=>$date,'preferred_time'=>$time];
    $db = database();
    $db->prepare('INSERT INTO reservations (external_id,name,phone,preferred_date,preferred_time,created_at) VALUES (?,?,?,?,?,?)')
        ->execute([...array_values($row), date('c')]);
    if (deliver($row)) $db->prepare('UPDATE reservations SET delivered=1 WHERE external_id=?')->execute([$id]);
    $_SESSION['last_reservation'] = time();
    $_SESSION['success'] = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
header('Location: /#reservation', true, 303);
