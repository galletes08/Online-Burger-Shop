<?php
session_start();
include('../config/constants.php');

if (isset($_POST['id'])) {
    $item_id = intval($_POST['id']);

    // First, try to fetch from tbl_foods
    $sql = "SELECT * FROM tbl_foods WHERE id = $item_id";
    $res = mysqli_query($conn, $sql);

    // If not found, try tbl_deals
    if (!$res || mysqli_num_rows($res) == 0) {
        $sql = "SELECT * FROM tbl_deals WHERE id = $item_id";
        $res = mysqli_query($conn, $sql);
    }

    if ($res && mysqli_num_rows($res) > 0) {
        $item = mysqli_fetch_assoc($res);

        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Add item to cart
        $found = false;
        foreach ($_SESSION['cart'] as &$cartItem) {
            if ($cartItem['id'] == $item_id) {
                $cartItem['qty'] += 1;
                $found = true;
                break;
            }
        }
        unset($cartItem);

        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $item_id,
                'title' => $item['title'],
                'price' => $item['price'],
                'qty' => 1,
                'image_name' => $item['image_name']
            ];
        }

        echo json_encode(['status' => 'success', 'message' => 'Item added to cart']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Item not found']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
