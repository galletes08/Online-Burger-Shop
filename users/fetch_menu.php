<?php

include('../config/constants.php'); // adjust path if needed

$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;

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

if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $id = $row['id'];
        $title = htmlspecialchars($row['title']);
        $description = htmlspecialchars($row['description']);
        $price = htmlspecialchars($row['price']);
        $image_name = $row['image_name'];
        ?>
        <div class="food-menu-box">
            <div class="food-menu-img">
                <?php if ($image_name == "") { ?>
                    <div class='error'>Image not Available</div>
                <?php } else { ?>
                    <img src="<?php echo SITEURL; ?>images/foods/<?php echo $image_name; ?>" alt="<?php echo $title; ?>">
                <?php } ?>
            </div>
            <div class="food-menu-desc">
                <h4><?php echo $title; ?></h4>
                <p class="food-price">₱<?php echo $price; ?></p>
                <p class="food-detail"><?php echo $description; ?></p>
                <br>
                <?php if (!isset($_SESSION['user_id'])) { ?>
                    <a href="user-login.php"><button class="btn btn-primary add-to-cart-btn">Add to Cart</button></a>
                <?php } else { ?>
                    <button type="button" class="btn btn-primary add-to-cart-btn" data-id="<?php echo $id; ?>">Add to Cart</button>
                <?php } ?>
            </div>
        </div>
        <?php
    }
} else {
    echo "<div class='error'>Item not found.</div>";
}
