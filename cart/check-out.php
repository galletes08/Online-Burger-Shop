<?php
include('../includes/constants.php');

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "Cart is empty.";
    exit;
}

// Store each item to DB
foreach ($_SESSION['cart'] as $item) {
    $name = $item['name'];
    $price = $item['price'];
    $qty = $item['qty'];
    $total = $price * $qty;

    $sql = "INSERT INTO `order` (product_name, price, qty, total, order_date) 
            VALUES ('$name', $price, $qty, $total, NOW())";
    mysqli_query($conn, $sql);
}

// Clear cart
unset($_SESSION['cart']);

echo "<script>alert('Order placed successfully!');window.location.href='../index.php';</script>";
