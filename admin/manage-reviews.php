<?php
include('partials/menu.php');
?>

<div class="main-content">
  <div class="wrapper">
    <h1 class="text-center dash-h1">Customer Reviews</h1>
    <p class="subtitle">See what customers are saying about their orders</p>
    <br>

    <div class="reviews-container">
      <?php
      // JOIN reviews + users + orders
      $sql = "SELECT r.*, 
                     u.username, 
                     o.customer_name, 
                     o.product
              FROM tbl_reviews r
              INNER JOIN tbl_users u ON r.user_id = u.id
              INNER JOIN tbl_order o ON r.order_id = o.id
              ORDER BY r.id DESC";

      $res = mysqli_query($conn, $sql);

      if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
          $username = $row['username'];
          $customer_name = $row['customer_name'];
          $product = $row['product'];
          $rating = (int)$row['rating'];
          $review_text = $row['review_text'];
          $date_raw = $row['date_created'];
          $date_formatted = date("F j, Y g:i A", strtotime($date_raw));

          // Generate star rating
          $stars = str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);
          ?>
          
          <div class="review-card">
            <div class="review-header">
              <h3><?php echo htmlspecialchars($customer_name); ?></h3>
              <span class="rating"><?php echo $stars; ?></span>
            </div>
            <p class="review-text">"<?php echo htmlspecialchars($review_text); ?>"</p>
            <div class="review-footer">
              <small>Order: <strong><?php echo htmlspecialchars($product); ?></strong></small><br>
              <small>By: <em><?php echo htmlspecialchars($username); ?></em></small><br>
              <small class="date"><?php echo htmlspecialchars($date_formatted); ?></small>
            </div>
          </div>
          
          <?php
        }
      } else {
        echo "<p class='no-reviews'>No reviews found.</p>";
      }
      ?>
    </div>
  </div>
</div>

<style>
/* Overall Page */
.main-content {
  background: #f8f3ef;
  height: 100vh;
    overflow-y: auto;
  scrollbar-width: none;
  font-family: "Poppins", sans-serif;
}

.wrapper {
  max-width: 1200px;
  margin: auto;
}

h1.dash-h1 {
  color: #333333;
  font-weight: 700;
  font-size: 2rem;
  margin-bottom: 10px;
}

.subtitle {
  color: #333333;
  text-align: center;
  font-size: 1rem;
  margin-bottom: 30px;
}

/* Review Cards */
.reviews-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

.review-card {
  background: #ffffff;
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  border-left: 6px solid #333333;
}

.review-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.review-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.review-header h3 {
  color: #3b2a20;
  font-size: 1.2rem;
  margin: 0;
}

.rating {
  color: #d4a05a;
  font-size: 1.1rem;
  letter-spacing: 1px;
}

.review-text {
  font-size: 1rem;
  color: #4e4e4e;
  margin: 10px 0;
  line-height: 1.5;
  font-style: italic;
}

.review-footer {
  font-size: 0.9rem;
  color: #333333;
}

.review-footer strong {
  color: #333333;
}

.review-footer .date {
  display: inline-block;
  margin-top: 5px;
  color: #a58b79;
  font-size: 0.85rem;
}

.no-reviews {
  text-align: center;
  font-size: 1.2rem;
  color: #333333;
  margin-top: 50px;
}

/* Responsive adjustments */
@media (max-width: 600px) {
  h1.dash-h1 {
    font-size: 1.6rem;
  }
  .review-card {
    padding: 15px;
  }
  .review-header h3 {
    font-size: 1rem;
  }
}
</style>
