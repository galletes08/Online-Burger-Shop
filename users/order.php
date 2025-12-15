<?php
include_once('partials-front/nav.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: user-login.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;

// Get user's email
$sql_user = "SELECT email FROM tbl_users WHERE id = '$user_id' LIMIT 1";
$res_user = mysqli_query($conn, $sql_user);
$row_user = mysqli_fetch_assoc($res_user);
$user_email = $row_user['email'] ?? '';

$show_toast = false;
$toast_message = '';

// Handle review submission
if (isset($_POST['submit_review'])) {
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    // Check if review already exists
    $sql_check_review = "SELECT * FROM tbl_reviews WHERE order_id='$order_id' LIMIT 1";
    $res_check_review = mysqli_query($conn, $sql_check_review);

    if (mysqli_num_rows($res_check_review) == 0) {
        $sql_review = "INSERT INTO tbl_reviews (order_id, user_id, rating, review_text)
                       VALUES ('$order_id', '$user_id', '$rating', '$review_text')";
        mysqli_query($conn, $sql_review);
        $show_toast = true;
        $toast_message = "Thank you for your feedback!";
    } else {
        $show_toast = true;
        $toast_message = "You already submitted a review for this order.";
    }
}

// Handle "Order Received"
if (isset($_POST['order_received'])) {
    $order_id = $_POST['order_id'];
    $sql_update = "UPDATE tbl_order SET status='Delivered' WHERE id='$order_id' AND customer_email='$user_email'";
    mysqli_query($conn, $sql_update);
    $show_toast = true;
    $toast_message = "Thank you for confirming your order!";
}
?>

<div id="toast"><?php echo $toast_message; ?></div>

<style>
/* Order History Styles */
.order-history {
    min-height: 100vh;
    padding: 40px 20px;
    background: radial-gradient(circle, rgba(252, 246, 187, 1) 0%, #fff 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.order-history h1 {
    text-align: center;
    margin-bottom: 40px;
    font-size: 2rem;
    color: #4a3f35;
}

.order-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin: 20px auto;
    width: 90%;
    max-width: 800px;
    transition: transform 0.2s;
}

.order-card:hover {
    transform: translateY(-5px);
}

.order-card h3 {
    color: #4a3f35;
    margin-bottom: 10px;
}

.order-details {
    font-size: 15px;
    color: #333;
    margin-bottom: 10px;
    line-height: 1.6;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    margin-top: 5px;
}

.status.ordered {
    background: #e0e7ff;
    color: #3730a3;
}

.status.ondelivery {
    background: #fff4e5;
    color: #d97706;
}

.status.delivered {
    background: #e6f7e9;
    color: #15803d;
}

.status.cancelled {
    background: #fde8e8;
    color: #dc2626;
}

.btn-received,
.btn-review {
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
    font-weight: 500;
}

.btn-received {
    background-color: #333;
    color: #fff;
}

.btn-received:hover {
    background-color: #000;
}

.btn-review {
    background-color: #333;
    color: #fff;
}

.btn-review:hover {
    background-color: #000000ff;
}

/* Review Modal */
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
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    width: 400px;
    max-width: 90%;
    position: relative;
}

.modal-content h2 {
    color: #4a3f35;
    text-align: center;
    margin-bottom: 15px;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 22px;
    color: #a33;
    cursor: pointer;
}

.modal-content form select,
.modal-content form textarea {
    width: 100%;
    margin: 10px 0;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.modal-content form button {
    background: #333;
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.modal-content form button:hover {
    background: #000;
}

/* Toast styling */
#toast {
    visibility: hidden;
    min-width: 250px;
    margin-left: -125px;
    background-color: #FFCC00;
    color: #000;
    text-align: center;
    border-radius: 8px;
    padding: 15px;
    position: fixed;
    z-index: 1000;
    left: 50%;
    bottom: 30px;
    font-size: 16px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    opacity: 0;
    transition: opacity 0.5s, bottom 0.5s;
}

#toast.show {
    visibility: visible;
    opacity: 1;
    bottom: 50px;
}
</style>

<div class="order-history">
    <h1>Order History</h1>
    <?php
    $sql = "SELECT * FROM tbl_order WHERE customer_email='$user_email' ORDER BY order_date DESC";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0){
        while($row = mysqli_fetch_assoc($res)){
            $order_id = $row['id'];
            $product = $row['product'];
            $total = $row['total'];
            $order_date = date('F j, Y g:i A', strtotime($row['order_date']));
            $payment_method = $row['payment_method'];
            $status = $row['status'];
            $address = $row['customer_address'];

            // Normalize status
            $status_normalized = strtolower(str_replace(' ', '', trim($status)));


            // Check if review exists
            $check_review = mysqli_query($conn, "SELECT * FROM tbl_reviews WHERE order_id='$order_id'");
            $review_exists = mysqli_num_rows($check_review) > 0;

            echo "<div class='order-card'>
                    <h3>$product</h3>
                    <p class='order-details'>Total: <b>₱$total</b></p>
                    <p class='order-details'>Order Date: <b>$order_date</b></p>
                    <p class='order-details'>Payment: <b>$payment_method</b></p>
                    <p class='order-details'>Address: <b>$address</b></p>
                    <span class='status ".$status_normalized."'>$status</span><br>";

            // Order Received button
            if($status_normalized === "ondelivery"){
                echo "<form method='POST' style='display:inline-block;'>
                        <input type='hidden' name='order_id' value='$order_id'>
                        <button type='submit' name='order_received' class='btn-received'>Order Received</button>
                      </form>";
            }

            // Leave Review button, only if delivered AND review not yet submitted
            if($status_normalized === "delivered" && !$review_exists){
                echo "<button class='btn-review' onclick='openReviewModal($order_id)'>Leave Review</button>";
            }

            echo "</div>";
        }
    } else {
        echo "<p style='text-align:center; color:#555;'>No orders found.</p>";
    }
    ?>
</div>

<!-- Review Modal -->
<div class="modal" id="reviewModal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeReviewModal()">&times;</span>
        <h2>Rate Your Order</h2>
        <form method="POST">
            <input type="hidden" name="order_id" id="order_id">
            <label>Rating:</label>
            <select name="rating" required>
                <option value="">Select Rating</option>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
            <label>Feedback:</label>
            <textarea name="review_text" rows="4" placeholder="Write your feedback..." required></textarea>
            <button type="submit" name="submit_review">Submit Review</button>
        </form>
    </div>
</div>

<script>
function openReviewModal(orderId) {
    document.getElementById('reviewModal').style.display = 'flex';
    document.getElementById('order_id').value = orderId;
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
}

function showToast() {
    var toast = document.getElementById("toast");
    toast.classList.add("show");
    setTimeout(() => {
        toast.classList.remove("show");
        window.location.href = 'order.php';
    }, 2500);
}

<?php if($show_toast): ?>
window.onload = function() {
    showToast();
};
<?php endif; ?>
</script>

<?php include_once('partials-front/footer.php'); ?>