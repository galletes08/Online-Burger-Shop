<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();
require_once 'partials-front/nav.php'; // assumes $conn and SITEURL are available



// ---- Session user check ----
if (!isset($_SESSION['user_id'])) {
    header("Location: " . SITEURL . "users/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM tbl_users WHERE id = '$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($user_query);

// ---- Cart check ----
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items) && !isset($_SESSION['order_success_cod'])) {
    header('Location: cart.php');
    exit;
}

$error_msg = '';

if (isset($_POST['place_order'])) {
    if ($store_status === 'closed') {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // sanitize inputs
    $customer_name = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes'] ?? ''));

    date_default_timezone_set('Asia/Manila');
    $order_date_db = date("Y-m-d H:i:s");
    $order_date = date("F j Y g:iA");

    $grand_total = 0.0;
    $items_list = [];

    // --- Compute totals and gather item descriptions ---
    foreach ($cart_items as $cart_item) {
        if (!is_array($cart_item)) continue;
        $title = $cart_item['title'] ?? 'Unknown Item';
        $price = (float)($cart_item['price'] ?? 0);
        $qty = (int)($cart_item['qty'] ?? 1);

        $line = $price * $qty;
        $grand_total += $line;

        $items_list[] = $title . " (x$qty)";
    }

    $product_column_value = implode(", ", $items_list);
    $initial_status = "Ordered";

    mysqli_begin_transaction($conn);

    $stmt = mysqli_prepare($conn, "INSERT INTO tbl_order 
        (product, total, order_date, status, customer_name, customer_contact, customer_email, customer_address, payment_method, notes, is_notified) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    if (!$stmt) {
        $error_msg = "Prepare failed: " . mysqli_error($conn);
        mysqli_rollback($conn);
    } else {
        mysqli_stmt_bind_param($stmt, 'sdssssssss',
            $product_column_value, $grand_total, $order_date_db, $initial_status,
            $customer_name, $contact, $email, $address, $payment_method, $notes);
        $exec = mysqli_stmt_execute($stmt);

if ($exec) {
    $order_id = mysqli_insert_id($conn);

    // Commit transaction
    mysqli_commit($conn);

    // Clear cart only after redirect
    if ($payment_method === 'Online Payment') {
        $_SESSION['Ordered'] = [
            'customer_name' => $customer_name,
            'email' => $email,
            'contact' => $contact,
            'address' => $address,
            'payment_method' => 'Online Payment',
            'order_date' => $order_date,
            'grand_total' => $grand_total,
            'items' => $items_list,
            'notes' => $notes
        ];
        header('Location: paymongo-payment/create_payment.php');
        exit;
    } else {
        unset($_SESSION['cart']);
        $_SESSION['order_success_cod'] = true;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
 else {
            $error_msg = "Error inserting order: " . mysqli_stmt_error($stmt);
            mysqli_rollback($conn);
            mysqli_stmt_close($stmt);
        }
    }
}

// === HTML + CSS + JS  ===
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
   
}

.main-content {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 12px;
    box-sizing: border-box;
    background: radial-gradient(circle, rgba(252, 246, 187, 1) 0%, rgba(255, 255, 255, 1) 100%);
}

.container-checkout {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 28px;
    width: 100%;
    max-width: 1100px;
    background: #f7f3ef;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    padding: 36px;
    box-sizing: border-box;
}

/* Tablet breakpoint */
@media (max-width: 992px) {
    .container-checkout {
        grid-template-columns: 1fr;
        width: 95%;
        padding: 24px;
    }
}

/* Mobile tweaks */
@media (max-width: 600px) {
    .container-checkout {
        padding: 16px;
        border-radius: 12px;
    }
    .main-content {
        padding: 20px 8px;
    }
}

/* ---------- Typography & Sections (kept original style but responsive) ---------- */
h1 {
    color: #4a2c2a;
    font-weight: 600;
    border-left: 5px solid #c75c3c;
    padding-left: 10px;
    margin-bottom: 15px;
    font-size: 1.15rem;
}

.order-summary {
    background: #faf6f4;
    padding: 18px;
    border-radius: 15px;
    box-sizing: border-box;
}

.customer-form {
    background: #fdf9f6;
    padding: 18px;
    border-radius: 15px;
    box-sizing: border-box;
   
}

.customer-form label {
    display: block;
    margin-top: 10px;
    font-weight: 500;
    color: #4a2c2a;
    font-size: 0.95rem;
}

.customer-form input,
.customer-form textarea,
.customer-form select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
    font-size: 0.95rem;
}

.customer-form input[readonly] {
    background-color: #f3f3f3;
    color: #666;
}

.payment-method {
    display: flex;
    flex-direction: column;
    gap: 1px;
    margin-top: 1px;
}

.radio-option {
    display: flex;
    align-items: center;
    font-weight: 500;
    font-size: 0.95rem;
    margin-bottom: 5px;
}

.radio-option input[type="radio"] {
    accent-color: #333333;
    width: 12px;
    height: 12px;
    cursor: pointer;
}

.btn {
    background: #333333;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease;
    margin-top: 15px;
    font-size: 1rem;
}

.btn:hover {
    background: #000000ff;
}

/* Make buttons full width on mobile for better tap targets */
@media (max-width: 480px) {
    .btn {
        width: 100%;
        padding: 14px 18px;
    }
}

/* ---------- Table responsiveness ---------- */
/* Wrap table with .table-responsive on small screens (scroll) */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Basic table appearance (kept similar to your original) */
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px; /* allows horizontal scroll on small screens */
}
thead th {
    padding: 16px;
    background: transparent;
    text-align: left;
    color: #4a2c2a;
    font-weight: 600;
}
tbody td {
    padding: 14px;
    border-bottom: 1px solid #eee;
    vertical-align: top;
}


/* ---------- Mobile: stack table rows into card-like blocks ---------- */
@media (max-width: 700px) {
    table {
        min-width: 0; /* let it shrink so our stack styles take over */
    }

    thead {
        display: none;
    }

    tbody tr {
        display: block;
        margin-bottom: 12px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        padding: 12px;
    }

    tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 10px;
        border-bottom: none;
    }

    /* show label on left side of each cell */
    tbody td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #4a2c2a;
        margin-right: 10px;
        flex: 1 0 auto;
        font-size: 0.92rem;
    }

    tbody td span.value {
        flex: 1 0 auto;
        text-align: right;
        font-weight: 500;
    }

}

/* ---------- Modal styles (responsive) ---------- */
#storeClosedPopup {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.45);
    justify-content: center;
    align-items: center;
    z-index: 2000;
    padding: 16px;
    box-sizing: border-box;
}
#storeClosedPopup .popup-box {
    background: #fffaf3;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    width: 100%;
    max-width: 380px;
    box-shadow: 0 0 15px rgba(0,0,0,0.15);
}
#storeClosedPopup .popup-box h3 { color: #8b5e3c; margin-bottom: 8px; font-size: 1.15rem; }
#storeClosedPopup .popup-box p { color: #444; margin-bottom: 14px; font-size: 0.95rem; }
#storeClosedPopup .popup-box button { background: #8b5e3c; color: #fff; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; }
#storeClosedPopup .popup-box button:hover { background: #a97c50; }

/* small tweaks for totals */
.grand-total-wrap {
    margin-top: 14px;
    text-align: right;
    font-weight: 700;
    font-size: 1.05rem;
}
.error-msg { color: #b33; margin-bottom: 10px; font-weight: 600; }

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    padding: 20px 30px;
    border-radius: 12px;
    text-align: center;
    max-width: 420px;
    width: 90%;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.modal-actions {
    margin-top: 16px;
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-primary {
    background: #c75c3c;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}

.btn-ghost {
    background: white;
    border: 1px solid #ddd;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
}

</style>

<div class="main-content">
    <form method="post" id="placeOrderForm" action="">
        <div class="container-checkout">
            <!-- LEFT: Order Summary -->
            <div class="order-summary">
                <h1>🛍️ Order Summary</h1>
                <?php if (!empty($error_msg)): ?>
                <div class="error-msg"><?= htmlspecialchars($error_msg) ?></div>
                <?php endif; ?>
                <?php if (empty($cart_items)): ?>
                <p style="text-align:center; padding:20px;">🛒 Your cart is empty.</p>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grand_total = 0;
                        foreach ($cart_items as $cart_item):
                            $title = $cart_item['title'] ?? 'Unknown Item';
                            $price = (float)($cart_item['price'] ?? 0);
                            $qty = (int)($cart_item['qty'] ?? 1);
                            $line_total = $price * $qty;
                            $grand_total += $line_total;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($title) ?></td>
                            <td>₱<?= number_format($price, 2) ?></td>
                            <td><?= $qty ?></td>
                            <td>₱<?= number_format($line_total, 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="grand-total-wrap">Grand Total: ₱<?= number_format($grand_total, 2) ?></div>
                <?php endif; ?>
            </div>

            <!-- RIGHT: Customer Form -->
            <div class="customer-form">
                <h1>👤 Customer Details</h1>
                <label>Full Name:</label>
                <input type="text" name="customer_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                    required>

                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>

                <label>Contact Number:</label>
                <input type="text" name="contact" value="<?= htmlspecialchars($user['mobile_number'] ?? '') ?>"
                    required>

                <label>Address:</label>
                <textarea name="address" rows="3" required><?= htmlspecialchars($user['location'] ?? '') ?></textarea>

                <label>Notes (optional):</label>
                <textarea name="notes" rows="2" placeholder="Add special instructions"></textarea>

                <label style="margin-top:12px;">Payment Method:</label>
                <div class="payment-method">
                    <label class="radio-option">
                        <input type="radio" name="payment_method" value="Cash on Delivery" required>
                        <span>Cash on Delivery</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="payment_method" value="Online Payment" required>
                        <span>Online Payment</span>
                    </label>
                </div>

                <button type="submit" name="place_order" class="btn">Place Order</button>
            </div>
        </div>
    </form>
</div>

<?php if (!empty($_SESSION['order_success_cod'])): ?>
<div id="orderModal" class="modal" style="display:flex;">
    <div class="modal-content">
        <h2>✅ Order Placed!</h2>
        <p>Your Cash on Delivery order was placed successfully.</p>
        <div class="modal-actions">
            <button class="btn-primary" onclick="window.location.href='<?= SITEURL ?>users/index.php'">Back to
                Home</button>
            <button class="btn-ghost" onclick="document.getElementById('orderModal').style.display='none'">Stay
                Here</button>
        </div>
    </div>
</div>
<?php unset($_SESSION['order_success_cod']); endif; ?>
<?php ob_end_flush(); ?>