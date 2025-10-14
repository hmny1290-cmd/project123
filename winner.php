<?php
// winner.php
include_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

// اجلب اسم عشوائي من الجدول
$sql = "SELECT firstName, lastName FROM users ORDER BY RAND() LIMIT 1";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo json_encode([
        'success'   => true,
        'firstName' => $row['firstName'],
        'lastName'  => $row['lastName']
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'لا يوجد مشاركون حتى الآن'
    ], JSON_UNESCAPED_UNICODE);
}

include 'db_close.php';
