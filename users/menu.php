<?php include('partials-front/nav.php'); ?>

<?php
// kunin store status from DB
$store_sql = "SELECT status FROM tbl_store_status WHERE id = 1 LIMIT 1";
$store_res = mysqli_query($conn, $store_sql);
$store_data = mysqli_fetch_assoc($store_res);
$store_status = $store_data ? $store_data['status'] : 'closed';
?>

<style>
/* ---------- your full original CSS (copied from what you sent) ---------- */
.section-foods {
    width: 100%;
    padding: 4em 1em;
    background: radial-gradient(circle, rgba(252, 246, 187, 1) 0%, rgba(255, 255, 255, 1) 100%);
    box-sizing: border-box;
}

.all-foods {
    width: 100%;
    min-height: 60vh;
    background: #f7f3ef;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: 0;
    margin: 0 auto;
    max-width: 1400px; /* Increased slightly to accommodate 2/3 columns + sidebar */
}

/* Sidebar - Vertical list on desktop, wrap on mobile */
.sidebar {
    width: 100%;
    max-width: 220px; /* Slightly wider for better text fit */
    background: #f5f5f5;
    padding: 20px;
    margin: 0 auto 20px auto;
    border-radius: 24px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.48);
    box-sizing: border-box;
    display: flex;
    flex-direction: column; /* Vertical by default */
}

.sidebar h3 {
    margin: 0 0 15px 0;
    font-size: 1.1em;
    color: #333333;
    text-align: center;
    font-weight: bold;
}

.sidebar ul {
    display: flex;
    flex-direction: column; /* Vertical list */
    padding: 0;
    margin: 0;
    list-style: none;
    gap: 8px; /* Small gap between items */
}

.sidebar li {
    padding: 14px; 
    cursor: pointer;
    border-radius: 8px; 
    text-align: left; 
    transition: background 0.3s ease, transform 0.2s ease; 
    box-sizing: border-box;
}

.sidebar li:hover {
    background: #e0e0e0;
    transform: translateX(2px); 
}

.sidebar li.active {
    background: #333333; 
    color: #fff;
}

.sidebar li.active:hover {
    background: #111111ff; 
}

.sidebar a {
    text-decoration: none;
    color: inherit; 
    display: block;
    font-weight: 500; 
}

/* Content - Default 1 column on mobile */
.content {
    padding: 2em;
    display: grid;
    grid-template-columns: 1fr; 
    gap: 0.5em; 
    justify-items: stretch;
    background: #ffffffff;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.48);
    border-radius: 24px;
    height: 70vh;
    margin: 0 auto;
    width: 100%;
    max-width: 100%;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: none;
    box-sizing: border-box;
}

/* Item card  */
.food-menu-box {
    display: flex;
    flex-direction: row; 
    align-items: center;
    background: #ffffffff;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.27);
    padding: 1em;
    width: 100%;
    max-width: 100%; /* Full width in grid cell */
    height: 15em;
    gap: 0.7em;
    box-sizing: border-box;
}

.food-menu-img {
    width: 8em; 
    height: 8em;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.food-menu-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.food-menu-desc {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: left; /* Always left-aligned, no centering */
    font-family: "Poppins", sans-serif;
    font-weight: 500;
  
}

.food-menu-desc p {
    font-size: 0.9em;
    margin: 0.2em 0;
}

.food-menu-desc h4 {
   
    font-size: 1.1em;
    font-weight: bold;
}

.food-price {
    font-weight: bold;
    color: #333333;
    margin-bottom: 0.4em;
}

.food-detail {
    color: #444;
    font-size: 0.9em;
    margin-bottom: 0.7em;
}

/* Button aligned to left */
.btn.btn-prima,
.add-to-cart-btn {
    background: #FFCC00;
    color: #000000ff;
    border: none;
    border-radius: 0.6em;
    padding: 0.4em 1em;
    cursor: pointer;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-block;
    width: auto;
    min-width: 100px;
    align-self: flex-start; /* Left-aligned */
    margin-top: auto; 
}

.btn.btn-prima:hover,
.add-to-cart-btn:hover {
    background: #e4a908;
}

/* Desktop/Tablet: Row layout with sidebar on left */
@media (min-width: 769px) {
    .all-foods {
        flex-direction: row;
        align-items: flex-start;
    }

    .sidebar {
        width: 220px; /* Fixed width */
        margin: 0 20px 20px 0; /* Right margin for content space */
        flex-direction: column; /* Ensure vertical */
    }

    .sidebar ul {
        gap: 10px; /* Slightly more space on desktop */
    }

    .content {
        flex: 1; /* Take remaining space */
        padding: 2em;
        margin: 0;
        max-width: calc(100% - 240px); /* Account for sidebar */
    }

    /* 2 columns for screens ≤1500px */
    @media (max-width: 1500px) {
        .content {
            grid-template-columns: repeat(2, 1fr); /* 2 cards per row */
            gap: 0.6em;
        }

        .food-menu-box {
            max-width: 100%;
            padding: 1em; /* Generous padding for 2 columns */
            gap: 0.7em;
        }

        .food-menu-img {
            width: 8em;
            height: 8em;
        }

        .food-menu-desc h4 {
            font-size: 1.1em; /* Comfortable size for 2 columns */
        }

        .food-menu-desc p,
        .food-price,
        .food-detail {
            font-size: 0.9em;
        }
    }

    /* 3 columns for screens >1500px */
    @media (min-width: 1501px) {
        .content {
            grid-template-columns: repeat(3, 1fr); /* 3 cards per row */
            gap: 0.5em; 
        }

        .food-menu-box {
            max-width: 100%;
            padding: 0.8em; 
            gap: 0.6em;
        }

        .food-menu-img {
            width: 7em;
            height: 7em; 
        }

        .food-menu-desc h4 {
            font-size: 1em; 
        }

        .food-menu-desc p,
        .food-price,
        .food-detail {
            font-size: 0.85em;
        }
    }
}



/* Mobile: Single column, sidebar wraps to 2 per row */
@media (max-width: 768px) {

    .content {
        grid-template-columns: 1fr 1fr;
        padding: 1em;
        gap: 0.5em;
    }

    .sidebar {
        max-width: 100%;
        padding: 15px;
        margin-bottom: 15px;
    }

    .sidebar ul {
        flex-direction: row; /* Wrap to horizontal on mobile */
        flex-wrap: wrap;
        gap: 8px;
    }

    .sidebar li {
        flex: 1 1 calc(50% - 8px); /* 2 per row on mobile */
        text-align: center; /* Center on small items for balance */
        padding: 12px;
        font-size: 0.9em;
    }

    .food-menu-box {
        max-width: 100%;
        height: auto;
        padding: 1em;
        gap: 0.5em;
    }

    .food-menu-img {
        width: 7em;
        height: 7em;
    }

    .food-menu-desc h4 {
        font-size: 1em;
    }

    .food-menu-desc p,
    .food-price,
    .food-detail {
        font-size: 0.85em;
    }
}

/* Very small mobile (below 480px) */
@media (max-width: 480px) {
    html {
        font-size: 70%;
    }

    .section-foods {
        padding: 1em 0.25em;
    }

    .sidebar {
        padding: 10px;
    }

    .sidebar li {
        flex: 1 1 calc(50% - 8px); /* 2 per row on mobile */
        font-size: 0.85em;
        padding: 10px;
    }



    .content {
         grid-template-columns: 1fr ;
        padding-right: 1.6em;
        gap: 0.1em;
    }

    .food-menu-img {
        width: 6em;
        height: 6em;
    }

    .food-menu-desc h4 {
        font-size: 0.95em;
    }

    .food-menu-desc p,
    .food-price,
    .food-detail {
        font-size: 0.8em;
    }
}

/* small visual for popup if needed */
.add-to-cart-btn[disabled] {
    background: gray !important;
    cursor: not-allowed;
}
</style>


<section class="section-foods">
    <div class="all-foods">
        <!-- Sidebar with header -->
        <div class="sidebar">
            <h3>Categories</h3>
            <ul>
                <?php
                $current_category = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
                echo '<li class="'.($current_category == 0 ? 'active' : '').'">
                        <a href="'.SITEURL.'menu.php" class="category-link" data-id="0">All</a>
                      </li>';

                $cat_sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                $cat_res = mysqli_query($conn, $cat_sql);
                while($cat = mysqli_fetch_assoc($cat_res)) {
                    $active_class = ($current_category == $cat['id']) ? 'active' : '';
                    echo '<li class="'.$active_class.'">
                            <a href="'.SITEURL.'menu.php?category_id='.$cat['id'].'" 
                               class="category-link" 
                               data-id="'.$cat['id'].'">'
                               .htmlspecialchars($cat['title']).'</a>
                          </li>';
                }
                ?>
            </ul>
        </div>

        <!-- Content -->
        <div class="content" id="foods-content">
            <?php
            // Check if category_id is passed
            $category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
            
            if ($category_id > 0) {
                $sql = "SELECT * FROM tbl_foods WHERE active='Yes' AND category_id=$category_id";
                $cat_name_sql = "SELECT title FROM tbl_category WHERE id=$category_id";
                $cat_name_res = mysqli_query($conn, $cat_name_sql);
                if ($cat_row = mysqli_fetch_assoc($cat_name_res)) {
                    echo '<h2 style="grid-column: 1 / -1; text-align:center; margin-bottom:24px;">' 
                         . htmlspecialchars($cat_row['title']) . '</h2>';
                }
            } else {
                $sql = "SELECT * FROM tbl_foods WHERE active='Yes'";
            }
            
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);
            
            if($count > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $description = $row['description'];
                    $price = $row['price'];
                    $image_name = $row['image_name'];
                    ?>
            <div class="food-menu-box">
                <div class="food-menu-img">
                    <?php if($image_name=="") { ?>
                        <div class='error'>Image not Available</div>
                    <?php } else { ?>
                        <img src="<?php echo SITEURL;?>images/foods/<?php echo $image_name;?>" alt="<?php echo $title; ?>">
                    <?php } ?>
                </div>
                <div class="food-menu-desc">
                    <h4><?php echo $title; ?></h4>
                    <p class="food-price">₱<?php echo $price; ?></p>
                    <p class="food-detail"><?php echo $description; ?></p>
                    <br>
                    <?php if (!isset($_SESSION['user_id'])) { ?>
                        <!-- if not logged in, keep redirect to login -->
                        <a href="user-login.php"><button class="btn btn-primary add-to-cart-btn">Add to Cart</button></a>
                        <?php $_SESSION['log-in'] = "<div class='error'>Please log in first.</div>"; ?>
                    <?php } else { ?>
                        <!-- if logged in, show Add to Cart but if store closed => show popup instead of AJAX -->
                        <?php if ($store_status == 'closed') { ?>
                            <button type="button" class="btn btn-primary add-to-cart-btn show-closed" data-id="<?php echo $id; ?>">Add to Cart</button>
                        <?php } else { ?>
                            <button type="button" class="btn btn-primary add-to-cart-btn" data-id="<?php echo $id; ?>">Add to Cart</button>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<div class='error'>Item not found.</div>";
            }
            ?>
        </div>
    </div>
</section>

<!-- popup toast for success / error -->
<div id="popup"
    style="display:none; position:fixed; top:20px; right:20px; background-color: #FFCC00; color: black; padding: 15px 20px; border-radius: 8px; z-index: 1000; max-width: 90%; box-sizing: border-box;">
    <span id="popup-message"></span>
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
        width: 100%;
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

<?php include('partials-front/footer.php'); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready(function() {
    // function to load foods by category
    function loadCategory(categoryId, pushHistory = true) {
        $('#foods-content').html('<p>Loading...</p>');

        $.ajax({
            url: 'fetch_menu.php',
            type: 'POST',
            data: { category_id: categoryId },
            success: function(response) {
                $('#foods-content').html(response);

                // update active state in sidebar
                $('.sidebar li').removeClass('active');
                $('.sidebar a.category-link[data-id="'+categoryId+'"]').parent().addClass('active');

                // update URL
                if (pushHistory) {
                    var newUrl = (categoryId > 0) ? 'menu.php?category_id=' + categoryId : 'menu.php';
                    history.pushState({category: categoryId}, '', newUrl);
                }
            },
            error: function() {
                $('#foods-content').html('<div class="error">Error loading Food.</div>');
            }
        });
    }

    // handle sidebar clicks
    $('.sidebar').on('click', 'a.category-link', function(e) {
        e.preventDefault();
        var categoryId = parseInt($(this).data('id')) || 0;
        loadCategory(categoryId, true);
    });

    // handle browser back/forward
    window.onpopstate = function(e) {
        var params = new URLSearchParams(window.location.search);
        var cat = params.get('category_id') ? parseInt(params.get('category_id')) : 0;
        loadCategory(cat, false);
    };

    // delegated Add-to-Cart click
    $(document).on('click', '.add-to-cart-btn', function(e) {
        var foodId = $(this).data('id');

        // if user is logged-in and store is closed => show center modal
        var storeStatus = "<?php echo $store_status; ?>";
        if (storeStatus === 'closed') {
            // Show store-closed modal
            $('#storeClosedPopup').fadeIn();
            return;
        }

       
        if (!foodId) return;


        $.ajax({
            url: 'add_to_cart.php',
            type: 'POST',
            data: { id: foodId },
            success: function() {
                $('#popup-message').text('Added to cart!');
                $('#popup').fadeIn().delay(1800).fadeOut();
                // Update cart count    
                updateCartCount();
            },
            error: function() {
                $('#popup-message').text('Error adding to cart.');
                $('#popup').fadeIn().delay(1800).fadeOut();
            }
        });
    });
});

// close store modal
function closeStorePopup() {
    $('#storeClosedPopup').fadeOut();
}

// Function to update cart count
function updateCartCount() {
    fetch("get_cart_count.php")
        .then(response => response.text())
        .then(count => {
            if (document.getElementById("cart-count")) {
                document.getElementById("cart-count").innerText = count;
            }
        })
        .catch(error => console.error("Error fetching cart count:", error));
}
</script>
