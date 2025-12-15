<?php
session_start();

if (isset($_POST['remove']) && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Remove the item from cart session
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        // Reindex cart array
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    // Redirect back to cart.php in root
    header("Location: ../cart.php");
    exit();
} else {
    echo "Invalid request.";
}
