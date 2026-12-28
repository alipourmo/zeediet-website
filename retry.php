<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/bootstrap.php';
$db = database();
foreach ($db->query('SELECT * FROM reservations WHERE delivered=0')->fetchAll(PDO::FETCH_ASSOC) as $row) {
    if (deliver($row)) {
        $db->prepare('UPDATE reservations SET delivered=1 WHERE external_id=?')->execute([$row['external_id']]);
        echo $row['external_id']." delivered\n";
    }
}
