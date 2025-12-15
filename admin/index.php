<?php include('partials/menu.php'); ?>
<?php date_default_timezone_set('Asia/Manila'); ?>

<div class="main-content">
  <div class="wrapper">
    <h1 class="text-center dash-h1">Dashboard Overview</h1>
    <br><br>

    <?php
      if (isset($_SESSION['login'])) {
          echo $_SESSION['login'];
          unset($_SESSION['login']);
      }
    ?>
    <br>

    <?php
    // ===== STORE STATUS TOGGLE HANDLER =====
    // NOTE: we assume $conn is available from partials/menu.php
    // If you use a different table (tbl_settings), change table name accordingly.

    // safely fetch current store status
    $store_status = 'closed';
    $status_q = "SELECT status FROM tbl_store_status WHERE id = 1 LIMIT 1";
    $status_res = mysqli_query($conn, $status_q);
    if ($status_res && mysqli_num_rows($status_res) > 0) {
        $status_row = mysqli_fetch_assoc($status_res);
        $store_status = $status_row['status'];
    }

    // Handle toggle POST
    if (isset($_POST['toggle_store'])) {
        $new_status = ($store_status === 'open') ? 'closed' : 'open';
        $update_q = "UPDATE tbl_store_status SET status = '".mysqli_real_escape_string($conn, $new_status)."' WHERE id = 1";
        mysqli_query($conn, $update_q);
        // Refresh the page to reflect changes (prevents resubmission loop)
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
    ?>

    <!-- STORE STATUS TOGGLE -->
    <form method="POST" style="text-align:center; margin-bottom: 20px;">
        <h3 style="font-size:20px; margin-bottom:10px;">
            🏪 Store Status:
            <span style="color: <?= ($store_status === 'open') ? 'green' : 'red'; ?>; font-weight:700;">
                <?= strtoupper($store_status); ?>
            </span>
        </h3>

        <button type="submit" name="toggle_store"
            style="
                padding:10px 24px;
                border:none;
                border-radius:8px;
                color:#fff;
                font-weight:700;
                cursor:pointer;
                background: <?= ($store_status === 'open') ? '#c0392b' : '#27ae60'; ?>;
            ">
            <?= ($store_status === 'open') ? 'Close Store' : 'Open Store'; ?>
        </button>
    </form>

    <hr style="margin:20px 0; border:none; border-top:1px solid #eee;">
    <br>

    <!-- ====== DASHBOARD CARDS ====== -->
    <div class="cards">
      <div class="col-4 text-center">
        <?php
          $sql = "SELECT * FROM tbl_category";
          $res = mysqli_query($conn, $sql);
          $count = ($res) ? mysqli_num_rows($res) : 0;
        ?>
        <h1><?php echo $count; ?></h1>
        <br>Categories
      </div>

      <div class="col-4 text-center">
        <?php
          $sql2 = "SELECT * FROM tbl_foods";
          $res2 = mysqli_query($conn, $sql2);
          $count2 = ($res2) ? mysqli_num_rows($res2) : 0;
        ?>
        <h1><?php echo $count2; ?></h1>
        <br>Products
      </div>

      <div class="col-4 text-center">
        <?php
          $sql4 = "SELECT * FROM tbl_users";
          $res4 = mysqli_query($conn, $sql4);
          $count4 = ($res4) ? mysqli_num_rows($res4) : 0;
        ?>
        <h1><?php echo $count4; ?></h1>
        <br>Users
      </div>

      <div class="col-4 text-center">
        <?php
          $sql5 = "SELECT * FROM tbl_deals";
          $res5 = mysqli_query($conn, $sql5);
          $count5 = ($res5) ? mysqli_num_rows($res5) : 0;
        ?>
        <h1><?php echo $count5; ?></h1>
        <br>Deals
      </div>
    </div>

    <div class="clearfix"></div>
    <br><br>

    <!-- ORDER NOTIFICATION -->
<div id="orderNotification" style="
    display:none;
    position:fixed;
    top:20px;
    right:20px;
    background:#4caf50;
    color:#fff;
    padding:15px 20px;
    border-radius:5px;
    box-shadow:0 4px 6px rgba(0,0,0,0.2);
    z-index:9999;
    font-weight:bold;">
    New order received!
</div>

    <?php
    // ====== REVENUE + ORDERS CHART ======
    // Keep your original chart logic. Make sure constants.php path works in your environment.
    include_once($_SERVER['DOCUMENT_ROOT'] . '/food-order/config/constants.php');

    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $months[] = date("F Y", strtotime("-{$i} months"));
    }

    $start_date = date("Y-m-01", strtotime("-5 months"));
    $sql = "
      SELECT DATE_FORMAT(order_date, '%M %Y') AS month_label,
             COUNT(*) AS total_orders,
             SUM(total) AS revenue
      FROM tbl_order
      WHERE order_date >= '$start_date' AND status='Delivered'
      GROUP BY YEAR(order_date), MONTH(order_date)
      ORDER BY YEAR(order_date), MONTH(order_date)
    ";

    $res = mysqli_query($conn, $sql);
    $dataMap = [];
    $totalRevenue = 0;
    $totalOrders = 0;

    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $label = $row['month_label'];
            $dataMap[$label] = [
                'orders' => (int)$row['total_orders'],
                'revenue' => (float)$row['revenue']
            ];
            $totalRevenue += $row['revenue'];
            $totalOrders += $row['total_orders'];
        }
    }

    $revenues = [];
    $orders = [];
    foreach ($months as $m) {
        $revenues[] = isset($dataMap[$m]) ? $dataMap[$m]['revenue'] : 0;
        $orders[] = isset($dataMap[$m]) ? $dataMap[$m]['orders'] : 0;
    }
    ?>

    <h2 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">📊 Monthly Revenue & Orders</h2>

    <div class="chart-card">
      <canvas id="revenueOrdersChart"></canvas>
    </div>

    <!-- Summary Row -->
    <div class="summary-box">
      <div class="summary-item">
        <h3 style="font-size: 20px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800;">Total Delivered Orders</h3>
        <p><?php echo number_format($totalOrders); ?></p>
      </div>
      <div class="summary-item">
        <h3 style="font-size: 20px;  font-weight: 800;">Total Revenue</h3>
        <p>₱<?php echo number_format($totalRevenue, 2); ?></p>
      </div>
    </div>

<?php
// ====== TOP-SELLING PRODUCTS ======
$sql_top_foods = "
    SELECT product, COUNT(*) AS total_sold
    FROM tbl_order
    WHERE status = 'Delivered'
    GROUP BY product
";

$res_top = mysqli_query($conn, $sql_top_foods);

$merged_foods = [];

if ($res_top && mysqli_num_rows($res_top) > 0) {
    while ($row = mysqli_fetch_assoc($res_top)) {
        $food_name = trim($row['product']);

        // Remove formats like "1x Latte" or "Latte (x1)" or "Mocha x2"
        $clean_name = preg_replace([
            '/^\d+x\s*/i',      // removes "1x Latte"
            '/\s*\(x\d+\)/i',   // removes "(x1)" or "(x2)"
            '/\s*x\d+/i'        // removes "x1" or "x2" without parentheses
        ], '', $food_name);

        // Merge duplicates
        if (!isset($merged_foods[$clean_name])) {
            $merged_foods[$clean_name] = 0;
        }
        $merged_foods[$clean_name] += (int)$row['total_sold'];
    }
}

// Sort and limit
arsort($merged_foods);
$top_foods = array_slice($merged_foods, 0, 5, true);

$food_names = array_keys($top_foods);
$food_sales = array_values($top_foods);
?>


<h2 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">Top-Selling Products</h2>

<div class="chart-card">
  <canvas id="topFoodsChart"></canvas>
</div>



    <!-- ====== RECENT ORDERS TABLE ====== -->
    <h2 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">🧾 Recent Orders</h2>

<div class="recent-orders">
  <table class="tbl-full" id="recentOrdersTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody id="recentOrdersBody">
      <tr><td colspan="5" style="text-align:center;">Loading...</td></tr>
    </tbody>
  </table>
</div>

    <!-- ====== CHART.JS SCRIPT ====== -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function fetchRecentOrders() {
  fetch('fetch_recent_orders.php')
    .then(response => response.text())
    .then(html => {
      document.getElementById('recentOrdersBody').innerHTML = html;
    })
    .catch(err => {
      console.error('Error fetching orders:', err);
    });
}

// Load initially
fetchRecentOrders();

// Auto-refresh every 10 seconds
setInterval(fetchRecentOrders, 10000);
    const labels = <?php echo json_encode($months); ?>;
    const revenueData = <?php echo json_encode($revenues); ?>;
    const ordersData = <?php echo json_encode($orders); ?>;

    const ctx = document.getElementById('revenueOrdersChart').getContext('2d');

    new Chart(ctx, {
      data: {
        labels: labels,
        datasets: [
          {
            type: 'bar',
            label: 'Revenue (₱)',
            data: revenueData,
            yAxisID: 'y',
            backgroundColor: 'rgba(191,165,116,0.85)',
            borderColor: 'rgba(191,165,116,1)',
            borderWidth: 1,
          },
          {
            type: 'line',
            label: 'Orders',
            data: ordersData,
            yAxisID: 'y1',
            tension: 0.25,
            fill: false,
            borderColor: 'rgba(140,123,88,1)',
            backgroundColor: 'rgba(140,123,88,1)',
            pointRadius: 4
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        stacked: false,
        plugins: {
          legend: { position: 'top' }
        },
        scales: {
          y: {
            beginAtZero: true,
            position: 'left',
            title: { display: true, text: 'Revenue (₱)' }
          },
          y1: {
            beginAtZero: true,
            position: 'right',
            grid: { drawOnChartArea: false },
            title: { display: true, text: 'Orders' }
          }
        }
      }
    });

    function checkNewOrders() {
    fetch("check_new_orders.php")
    .then(res => res.json())
    .then(data => {
        if (data.newOrder) {
            // Show popup
            let notif = document.getElementById("orderNotification");
            notif.innerText = "📦 New order from " + data.customerName;
            notif.style.display = "block";

            // Hide after 5 seconds
            setTimeout(() => { notif.style.display = "none"; }, 5000);

            // Play sound (make sure notif.mp3 exists in /admin/)
            let audio = new Audio("notif.wav");
            audio.play();

            // Mark as notified
            fetch("mark_notified.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "orderId=" + data.orderId
            });
        }
    })
    .catch(err => console.error("Order check failed", err));
}

// Check every 5 seconds
setInterval(checkNewOrders, 5000);


    // ====== TOP-SELLING PRODUCTS CHART ======
    const topFoodsCtx = document.getElementById('topFoodsChart').getContext('2d');
    new Chart(topFoodsCtx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($food_names); ?>,
        datasets: [{
          label: 'Total Sold',
          data: <?php echo json_encode($food_sales); ?>,
          backgroundColor: 'rgba(191,165,116,0.85)',
          borderColor: 'rgba(140,123,88,1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            title: { display: true, text: 'Quantity Sold' }
          },
          x: {
            title: { display: true, text: 'Food Name' }
          }
        },
        plugins: {
          legend: { display: false },
          title: {
            display: false
          }
        }
      }
    });
    </script>

    <style>
        
      .chart-card {
        background: #fff;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        margin-bottom: 1.5rem;
        height: 280px; /* reduced chart height */
      }
      #revenueOrdersChart {
        width: 100%;
        height: 100%;
      }

      .summary-box {
        display: flex;
        justify-content: space-around;
        background: #f9f9f9;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      }

      .summary-item h3 {
        margin: 0;
        font-size: 1rem;
        color: #333333;
      }

      .summary-item p {
        margin: 0;
        font-size: 1.4rem;
        font-weight: bold;
        color: #333;
      }

      .recent-orders {
        margin-top: 1rem;
        background: #fff;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      }

      .recent-orders table {
        width: 100%;
        border-collapse: collapse;
      }

      .recent-orders th,
      .recent-orders td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
      }

      .recent-orders th {
        background-color: #333333;
        color: #fff;
      }

      .recent-orders tr:hover {
        background-color: #f3f3f3;
      }
    </style>
  </div>
</div>
