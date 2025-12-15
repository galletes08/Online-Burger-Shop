<?php include_once('partials-front/nav.php'); ?>

<?php
// store status from DB
$store_sql = "SELECT status FROM tbl_store_status WHERE id = 1 LIMIT 1";
$store_res = mysqli_query($conn, $store_sql);
$store_data = mysqli_fetch_assoc($store_res);
$store_status = $store_data ? $store_data['status'] : 'closed';
?>


<!-- Hero Section -->
<section class="home-hero">

    <div class="hero-image-side">
        <div class="yellow-circle-bg"></div>
        <img src="../images/burger.jpg" alt="burger image" class="burger-img">
    </div>

    <div class="hero-content-side">
        <h1 class="hero-headline">
            <span class="bite-part">BITE</span>RIGHT<br>
            <span class="live-part">LIVE</span><span class="right-part">RIGHT</span>
        </h1>
        <p class="hero-subtext">
            Crave it. Click it. Get it.<br>
            Your favorite fast food, served fresh and fast — right at your fingertips!
        </p>
        <a href="menu.php" class="order-btn">Order Now</a>
    </div>

</section>

<!-- Food Menu Section -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Customer Favorites</h2>
        <?php
        $sql2 = "SELECT * FROM tbl_foods WHERE active='Yes' AND featured='Yes' LIMIT 6";
        $res2 = mysqli_query($conn, $sql2);
        $count2 = mysqli_num_rows($res2);

        if ($count2 > 0) {
            while ($row = mysqli_fetch_assoc($res2)) {
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];
                ?>
        <div class="food-menu-box">
            <div class="food-menu-img">
                <?php if ($image_name != "") { ?>
                <img src="<?php echo SITEURL; ?>images/foods/<?php echo $image_name; ?>" alt="<?php echo $title; ?>"
                    class="img-responsive img-curves">
                <?php } else { ?>
                <div class='error'>Image not available.</div>
                <?php } ?>
            </div>

            <div class="food-menu-desc">
                <h4><?php echo $title; ?></h4>
                <p class="food-price">₱<?php echo number_format($price, 2); ?></p>
                <p class="food-detail"><?php echo $description; ?></p>
                <br>
                <?php 
                    if (!isset($_SESSION['user_id'])) {
                        ?>
                <a href="user-login.php" class="btn btn-primary" data-id="<?php echo $id; ?>">Add to
                    Cart</a>

                <?php
                        $_SESSION['log-in'] = "<div class='error'>Please log in first.</div>";
                    }
                    else
                    {
                        ?>
                <?php if ($store_status == 'closed') { ?>
                <button type="button" class="btn btn-primary add-to-cart-btn show-closed"
                    data-id="<?php echo $id; ?>">Add to Cart</button>
                <?php } else { ?>
                <button type="button" class="btn btn-primary add-to-cart-btn" data-id="<?php echo $id; ?>">Add to
                    Cart</button>
                <?php } ?>
                <?php
                    }
                    ?>

            </div>
        </div>
        <?php
            }
        } else {
            echo "<div class='error'>Food not found.</div>";
        }
        ?>

        <div class="see-all" style="margin-top: 20px">
            <a href="menu.php" class="see-all-foods">
                <h3>See all menu</h3>
            </a>
        </div>

    </div>
    <!-- store-closed modal popup (center) -->
    <div id="storeClosedPopup" class="popup-overlay" style="display:none;">
        <div class="popup-section">
            <div class="popup-box">
                <h3>Sorry, we're closed!</h3>
                <p>Our store is currently unavailable for orders.</p>
                <button onclick="closeStorePopup()">OK</button>
            </div>
        </div>
    </div>
</section>
<?php include_once('partials-front/footer.php'); ?>

<!-- Popup Notification -->
<div id="popup"
    style="display:none; position:fixed; top:20px; right:20px; background-color: #FFCC00; color: black; padding: 15px 20px; border-radius: 8px; z-index: 1000;">
    <span id="popup-message"></span>
</div>

<style>
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

  .popup-section {
        width: 90%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;

    }

   .popup-box {
        background: #fffaf3;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        width: 320px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        animation: popIn 0.25s ease;
    }

.popup-box h3 {
  color: #333333;
  margin-bottom: 10px;
}
.popup-box p { color: #444; margin-bottom: 14px; }
.popup-box button {
  background: #333333;
  color: white;
  border: none;
  padding: 8px 20px;
  border-radius: 6px;
  cursor: pointer;
}
.popup-box button:hover { 
    background: #000000ff; 
    }
</style>

<?php
// Load SweetAlert2 library
echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";

if (isset($_SESSION['login_success']) && $_SESSION['login_success'] === true) {

    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

    echo "
    <script>
    Swal.fire({
        title: 'Welcome to BiteRight, " . addslashes($username) . "!',
        text: 'Where burgers meet flavor.',
        icon: 'success',
        confirmButtonColor: '#333333',
        background: '#fff8f0',
        color: '#333333',
        iconColor: 'black',
        confirmButtonText: 'Let’s Go!'
    });
    </script>
    ";

    unset($_SESSION['login_success']); // prevent showing again after refresh
}
?>





<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    // Add to cart
    $('.add-to-cart-btn').click(function() {
        var foodId = $(this).data('id'); // Get the id from data attribute

                // if user is logged-in and store is closed => show center modal
        var storeStatus = "<?php echo $store_status; ?>";
        if (storeStatus === 'closed') {
            // Show store-closed modal
            $('#storeClosedPopup').fadeIn();
            return;
        }


        $.ajax({
            url: 'add_to_cart.php', // The server-side file that processes the cart addition
            type: 'POST',
            data: {
                id: foodId
            },
            success: function(response) {
            $('#popup-message').text('added to cart!');
                    $('#popup').fadeIn().delay(1800).fadeOut();
                    // Update cart count    
                    updateCartCount();
            },
            error: function() {
                alert('Error adding to cart.');
            }
        });
    });
});

// close store modal
function closeStorePopup() {
    $('#storeClosedPopup').fadeOut();
}





</script>