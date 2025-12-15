<?php
session_start();

$cart_count = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty']; // total qty
    }
}

echo $cart_count;
?>