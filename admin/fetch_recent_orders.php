<?php
include('../config/constants.php');
date_default_timezone_set('Asia/Manila');

$sql = "SELECT * FROM tbl_order ORDER BY id DESC LIMIT 5";
$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $statusColor = match ($row['status']) {
            'Delivered' => 'green',
            'Pending' => 'orange',
            'Cancelled' => 'red',
            default => 'gray'
        };

        $formattedDate = date('F j Y g:iA', strtotime($row['order_date']));

        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['customer_name']}</td>
            <td>₱" . number_format($row['total'], 2) . "</td>
            <td style='color:{$statusColor}; font-weight:bold;'>{$row['status']}</td>
            <td>{$formattedDate}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5' style='text-align:center;'>No recent orders found.</td></tr>";
}
?>
