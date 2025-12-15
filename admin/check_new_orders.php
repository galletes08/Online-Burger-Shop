<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config/constants.php');

header('Content-Type: application/json'); // force JSON output

$sql = "SELECT id, customer_name 
        FROM tbl_order 
        WHERE is_notified = 0 
        ORDER BY id DESC 
        LIMIT 1";

$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    echo json_encode([
        'newOrder' => true,
        'orderId' => $row['id'],
        'customerName' => $row['customer_name']
    ]);
} else {
    echo json_encode(['newOrder' => false]);
}
