<?php
include('../includes/constants.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['qty']) && isset($_POST['index'])) {
        $index = $_POST['index'];
        $qty = intval($_POST['qty']);

        if (isset($_SESSION['cart'][$index])) {
            $_SESSION['cart'][$index]['qty'] = max(1, $qty);
        }
    }
}

header("Location: ../cart.php");
