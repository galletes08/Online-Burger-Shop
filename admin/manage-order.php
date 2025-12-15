<?php include('partials/menu.php'); ?>
<?php 
date_default_timezone_set('Asia/Manila'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $id = intval($_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $cancel_reason = isset($_POST['cancel_reason']) ? mysqli_real_escape_string($conn, $_POST['cancel_reason']) : '';

    $update_sql = "UPDATE tbl_order SET status='$status', cancel_reason='$cancel_reason' WHERE id=$id";
    mysqli_query($conn, $update_sql);

    echo "success";
    exit;
}
?>

<style>
/* --- same styles, no change --- */
.main-content {
    padding: 20px;
    background-color: #f5f3ef;
    height: 94vh;
    overflow-y: scroll;
    scrollbar-width: none;
}

.main-content::-webkit-scrollbar {
    display: none;
}

h1 {
    font-family: "Poppins", sans-serif;
    font-size: 26px;
    font-weight: bold;
    color: #3b2f1e;
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.filter-form select,
#searchInput {
    padding: 8px 12px;
    border: 1px solid #c2b48b;
    border-radius: 8px;
    background-color: white;
    color: #3b2f1e;
    font-weight: 500;
}

.order-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-bottom: 15px;
    border-left: 6px solid #333333;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.order-card:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.order-header h3 {
    font-size: 18px;
    color: #333333;
}

.status {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 600;
    color: white;
    font-size: 12px;
}

.status.Ordered {
    background-color: gray;
}

.status.OnDelivery {
    background-color: orange;
}

.status.Delivered {
    background-color: green;
}

.status.Cancelled {
    background-color: red;
}

.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
}

.btn-update {
    background-color: #4CAF50;
    color: white;
}

.btn-update:hover {
    background-color: #45a049;
}

.btn-view {
    background-color: #333333;
    color: white;
    margin-left: 8px;
}

.btn-view:hover {
    background-color: #000000ff;
}

.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    padding-top: 0px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow-y: auto;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: #fff;
    margin: 50px auto;
    padding: 25px;
    border-radius: 10px;
    width: 90%;
    max-width: 520px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    animation: fadeIn 0.3s ease-in-out;
}

.cancel-reason-input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #c2b48b;
    font-size: 14px;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
}

.cancel-reason-input:focus {
    outline: none;
    border-color: #8A784E;
    box-shadow: 0 0 5px rgba(138, 120, 78, 0.4);
}

.modal-close {
    color: #666;
    float: right;
    font-size: 24px;
    cursor: pointer;
}

.modal-close:hover {
    color: black;
}

.modal h2 {
    margin: 10px 0 15px;
    color: #3b2f1e;
    text-align: center;
}

form.update-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

form.update-form select {
    width: 100%;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #c2b48b;
    font-size: 14px;
}

form.update-form input[type=submit] {
    background-color: #4CAF50;
    color: white;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

form.update-form input[type=submit]:hover {
    background-color: #45a049;
}

#searchInput {
    flex-grow: 1;
}
</style>

<div class="main-content">
    <div class="wrapper-orders">
        <div class="order-header">
            <h1>Manage Orders</h1>
            <div class="filter-form">
                <input type="text" id="searchInput" placeholder="Search orders by name, product, payment, or date...">
                <form method="GET">
                    <select name="filter" onchange="this.form.submit()">
                        <option value="">All Orders</option>
                        <option value="day"
                            <?php if(isset($_GET['filter']) && $_GET['filter']=="day") echo "selected"; ?>>Today
                        </option>
                        <option value="month"
                            <?php if(isset($_GET['filter']) && $_GET['filter']=="month") echo "selected"; ?>>This Month
                        </option>
                        <option value="year"
                            <?php if(isset($_GET['filter']) && $_GET['filter']=="year") echo "selected"; ?>>This Year
                        </option>
                    </select>
                </form>
            </div>
        </div>

        <div id="orders-container">
            <?php
            $sql = "SELECT * FROM tbl_order";
            if(isset($_GET['filter']) && $_GET['filter'] != "") {
                $filter = $_GET['filter'];
                if($filter == "day") $sql .= " WHERE DATE(order_date) = CURDATE()";
                elseif($filter == "month") $sql .= " WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE())";
                elseif($filter == "year") $sql .= " WHERE YEAR(order_date) = YEAR(CURDATE())";
            }
            $sql .= " ORDER BY id DESC";
            $res = mysqli_query($conn, $sql);

            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $product = $row['product'];
                    $total = $row['total'];
                    $order_date = $row['order_date'];
                    $status = $row['status'];
                    $customer_name = $row['customer_name'];
                    $payment_method = $row['payment_method'];


            ?>
            <div class="order-card" id="order-<?php echo $id; ?>">
                <div class="order-header">
                    <h3>Order #<?php echo $id; ?> - <?php echo $customer_name; ?></h3>
                    <span class="status <?php echo str_replace(' ', '', $status); ?>"><?php echo $status; ?></span>
                </div>
                <div class="order-body">
                    <p><strong>Item:</strong> <?php echo $product; ?></p>
                    <p><strong>Total:</strong> ₱<?php echo $total; ?></p>
                    <p><strong>Payment:</strong> <?php echo $payment_method; ?></p>
                    <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order_date)); ?></p>
                </div>
                <div class="order-actions">
                    <button class="btn btn-update" onclick="openUpdateModal(<?php echo $id; ?>)">✏️ Update</button>
                    <button class="btn btn-view" onclick="openViewModal(<?php echo $id; ?>)">👁️ View</button>
                </div>
            </div>

            <!-- View Modal -->
            <div id="viewModal-<?php echo $id; ?>" class="modal">
                <div class="modal-content">
                    <span class="modal-close" onclick="closeViewModal(<?php echo $id; ?>)">&times;</span>
                    <h2>Order #<?php echo $id; ?> Details</h2>
                    <p><strong>Customer Name:</strong> <?php echo $customer_name; ?></p>
                    <p><strong>Contact:</strong> <?php echo $row['customer_contact']; ?></p>
                    <p><strong>Email:</strong> <?php echo $row['customer_email']; ?></p>
                    <p><strong>Address:</strong> <?php echo $row['customer_address']; ?></p>

                    <!-- Added Notes -->
                    <?php if(!empty($row['notes'])): ?>
                    <p><strong>Notes:</strong> <?php echo htmlspecialchars($row['notes']); ?></p>
                    <?php endif; ?>

                    <p><strong>Item:</strong> <?php echo $row['product']; ?></p>

                    <p><strong>Total:</strong> ₱<?php echo $row['total']; ?></p>
                    <p><strong>Payment:</strong> <?php echo $row['payment_method']; ?></p>
                    <p><strong>Status:</strong> <?php echo $status; ?></p>
                    <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($row['order_date'])); ?></p>
                    <?php if($status=='Cancelled' && !empty($row['cancel_reason'])): ?>
                    <p><strong>Cancel Reason:</strong> <?php echo $row['cancel_reason']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Update Modal (untouched) -->
            <div id="updateModal-<?php echo $id; ?>" class="modal">
                <div class="modal-content">
                    <span class="modal-close" onclick="closeModal(<?php echo $id; ?>)">&times;</span>
                    <h2>Update Order</h2>
                    <form class="update-form" onsubmit="updateOrder(event, <?php echo $id; ?>)">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <label>Status</label>
                        <select name="status" required onchange="toggleCancelReason(this, <?php echo $id; ?>)">
                            <option value="Ordered" <?php if($status=="Ordered") echo "selected"; ?>>Ordered</option>
                            <option value="On Delivery" <?php if($status=="On Delivery") echo "selected"; ?>>On Delivery
                            </option>
                            <option value="Delivered" <?php if($status=="Delivered") echo "selected"; ?>>Delivered
                            </option>
                            <option value="Cancelled" <?php if($status=="Cancelled") echo "selected"; ?>>Cancelled
                            </option>
                        </select>

                        <div id="cancelReasonDiv-<?php echo $id; ?>"
                            style="display: <?php echo ($status=='Cancelled') ? 'block' : 'none'; ?>; margin-top:10px;">
                            <label>Reason for Cancellation:</label>
                            <input type="text" name="cancel_reason" placeholder="Enter reason"
                                value="<?php echo isset($row['cancel_reason']) ? $row['cancel_reason'] : ''; ?>"
                                class="cancel-reason-input">
                        </div>
                        <input type="submit" value="Update" class="btn btn-update">
                    </form>
                </div>
            </div>

            <?php
                }
            } else {
                echo "<p style='color:red;'>No Orders Found</p>";
            }
            ?>
        </div>
    </div>
</div>

<script>
function openUpdateModal(id) {
    document.getElementById('updateModal-' + id).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById('updateModal-' + id).style.display = 'none';
    document.body.style.overflow = 'auto';
}

function toggleCancelReason(select, id) {
    var reasonDiv = document.getElementById('cancelReasonDiv-' + id);
    if (select.value === 'Cancelled') {
        reasonDiv.style.display = 'block';
    } else {
        reasonDiv.style.display = 'none';
        reasonDiv.querySelector('input').value = '';
    }
}

function updateOrder(event, id) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    formData.append('update_order', true);
    fetch('', {
        method: 'POST',
        body: formData
    }).then(() => {
        closeModal(id);
        fetch(window.location.href).then(r => r.text()).then(html => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            document.getElementById('orders-container').innerHTML = doc.getElementById(
                'orders-container').innerHTML;
        });
    });
}
const searchInput = document.getElementById('searchInput');
searchInput.addEventListener('input', function() {
    const filter = searchInput.value.toLowerCase();
    document.querySelectorAll('.order-card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(filter) ? 'block' : 'none';
    });
});

function openViewModal(id) {
    document.getElementById('viewModal-' + id).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeViewModal(id) {
    document.getElementById('viewModal-' + id).style.display = 'none';
    document.body.style.overflow = 'auto';
}
window.onclick = function(e) {
    document.querySelectorAll('.modal').forEach(modal => {
        if (e.target == modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
}
</script>