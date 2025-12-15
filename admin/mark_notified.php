<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config/constants.php');

if (isset($_POST['orderId'])) {
    $orderId = intval($_POST['orderId']);

    $sql = "UPDATE tbl_order SET is_notified = 1 WHERE id = $orderId";
    $res = mysqli_query($conn, $sql);

    if ($res) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No orderId provided']);
}
?>
