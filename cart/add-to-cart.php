<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $drink = $_POST['drink'];
    $price = (float) $_POST['price'];
    $qty = (int) $_POST['qty'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'drink' => $drink,
            'price' => $price,
            'qty' => $qty
        ];
    }

    echo 'success';
}
?>
