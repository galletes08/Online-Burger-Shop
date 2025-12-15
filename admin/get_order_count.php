<?php
include('../config/constants.php');

// Bilangin lahat ng orders na may status = "Ordered"
$sql = "SELECT COUNT(*) AS total FROM tbl_order WHERE status = 'Ordered'";
$res = mysqli_query($conn, $sql);

if ($res) {
    $row = mysqli_fetch_assoc($res);
    echo $row['total'];
} else {
    echo "0";
}
?>
