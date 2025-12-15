<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66,61,61,0.27); font-weight:800; padding:5px;">
            Manage Foods
        </h1>
        <br>

        <?php
            if (isset($_SESSION['add'])) { echo $_SESSION['add']; unset($_SESSION['add']); }
            if (isset($_SESSION['delete'])) { echo $_SESSION['delete']; unset($_SESSION['delete']); }
            if (isset($_SESSION['remove'])) { echo $_SESSION['remove']; unset($_SESSION['remove']); }
            if (isset($_SESSION['update'])) { echo $_SESSION['update']; unset($_SESSION['update']); }
        ?>
        <br>

        <!-- Add Food button (opens modal) -->
        <button id="openAddModalBtn" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Add Products
        </button>
        <br><br>

        <!-- Filter Dropdown -->
        <form method="GET" action="" style="margin-bottom:20px;">
            <label for="category">Filter by Category: </label>
            <select name="category_id" id="category" onchange="this.form.submit()">
                <option value="">-- All Categories --</option>
                <?php
                    $cat_sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                    $cat_res = mysqli_query($conn, $cat_sql);
                    while($cat = mysqli_fetch_assoc($cat_res)) {
                        $selected = (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? "selected" : "";
                        echo "<option value='".$cat['id']."' $selected>".htmlspecialchars($cat['title'])."</option>";
                    }
                ?>
            </select>
        </form>

        <!-- Food table -->
        <table class="tbl-full">
            <tr>
                <th>S.N</th>
                <th>Title</th>
                <th>Price</th>
                <th>Image</th>
                <th>Featured</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>

            <?php
                // Build base query and apply category filter if present
                $sql = "SELECT * FROM tbl_foods";
                if (isset($_GET['category_id']) && $_GET['category_id'] != "") {
                    $category_id = intval($_GET['category_id']);
                    $sql .= " WHERE category_id = $category_id";
                }
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
                $sn = 1;

                if ($count > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = (int)$row['id'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $image_name = $row['image_name'];
                        $featured = $row['featured'];
                        $active = $row['active'];
                        $description = $row['description'];
                        $category_id = $row['category_id'];

                        // escape attributes safely
                        $data_title = htmlspecialchars($title, ENT_QUOTES);
                        $data_desc = htmlspecialchars($description, ENT_QUOTES);
                        $data_image = htmlspecialchars($image_name, ENT_QUOTES);
            ?>
            <tr>
                <td><?php echo $sn++; ?></td>
                <td><?php echo $title; ?></td>
                <td>₱<?php echo number_format($price,2); ?></td>
                <td>
                    <?php if ($image_name == "") {
                        echo "<div class='error'>Image not Added</div>";
                    } else { ?>
                    <img src="<?php echo SITEURL;?>images/foods/<?php echo $image_name; ?>" width="100px"
                        style="border-radius:6px;">
                    <?php } ?>
                </td>
                <td><?php echo $featured; ?></td>
                <td><?php echo $active; ?></td>
                <td>
                    <!-- Edit button opens Update modal and passes all fields using data-attributes -->
                    <button class="btn-icon btn-primary-update editBtn" data-id="<?php echo $id;?>"
                        data-title="<?php echo $data_title;?>" data-description="<?php echo $data_desc;?>"
                        data-price="<?php echo $price;?>" data-image="<?php echo $data_image;?>"
                        data-category="<?php echo $category_id;?>" data-featured="<?php echo $featured;?>"
                        data-active="<?php echo $active;?>" title="Update Food">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>

                    <!-- Delete with SweetAlert -->
                    <a href="javascript:void(0);" class="btn-icon btn-danger-admin delete-btn"
                        data-url="<?php echo SITEURL;?>admin/delete-product.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>"
                        title="Delete Product">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='error'>No Product Found</td></tr>";
                }
            ?>
        </table>
    </div>

    
</div>

<!-- ===========================
     ADD FOOD MODAL (CENTERED)
   =========================== -->
<div id="addModal" class="modal-centered" aria-hidden="true">
    <div class="modal-box">
        <button class="modal-close" data-target="addModal">&times;</button>
        <h2 class="modal-title">Add Food</h2>

        <form id="addForm" method="POST" enctype="multipart/form-data">
            <table class="tbl-add_admin" style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:120px;">Title:</td>
                    <td><input type="text" name="title" required></td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td><textarea name="description" rows="4" required></textarea></td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td><input type="number" step="0.01" name="price" min="1" required></td>
                </tr>
                <tr>
                    <td>Select Image:</td>
                    <td>
                        <input type="file" name="image" accept="image/*" id="add_image_input">
                        <div id="add_image_preview" style="margin-top:8px;"></div>
                    </td>
                </tr>
                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category" required>
                            <?php
                            // list categories
                            $sqlc = "SELECT * FROM tbl_category WHERE active='Yes'";
                            $resc = mysqli_query($conn, $sqlc);
                            if ($resc && mysqli_num_rows($resc) > 0) {
                                while ($rc = mysqli_fetch_assoc($resc)) {
                                    echo "<option value='".intval($rc['id'])."'>".htmlspecialchars($rc['title'])."</option>";
                                }
                            } else {
                                echo "<option value='0'>No Category Found</option>";
                            }
                        ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Featured:</td>
                    <td>
                        <label><input type="radio" name="featured" value="Yes"> Yes</label>
                        <label style="margin-left:10px;"><input type="radio" name="featured" value="No" checked>
                            No</label>
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <label><input type="radio" name="active" value="Yes" checked> Yes</label>
                        <label style="margin-left:10px;"><input type="radio" name="active" value="No"> No</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;">
                        <button type="submit" name="add_submit" class="btn-secondary-add">Add Food</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<!-- ===========================
     UPDATE FOOD MODAL (CENTERED)
   =========================== -->
<div id="updateModal" class="modal-centered" aria-hidden="true">
    <div class="modal-box">
        <button class="modal-close" data-target="updateModal">&times;</button>
        <h2 class="modal-title">Update Food</h2>

        <form id="updateForm" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="upd_id">
            <input type="hidden" name="current_image" id="upd_current_image">

            <table class="tbl-add_admin" style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:120px;">Title:</td>
                    <td><input type="text" name="title" id="upd_title" required></td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td><textarea name="description" id="upd_description" rows="4" required></textarea></td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td><input type="number" step="0.01" name="price" id="upd_price" min="1" required></td>
                </tr>
                <tr>
                    <td>Current Image:</td>
                    <td>
                        <div id="upd_current_image_preview" style="margin-bottom:8px;"></div>
                    </td>
                </tr>
                <tr>
                    <td>Select New Image:</td>
                    <td>
                        <input type="file" name="image" id="upd_image_input" accept="image/*">
                        <div id="upd_new_image_preview" style="margin-top:8px;"></div>
                    </td>
                </tr>
                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category" id="upd_category" required>
                            <?php
                            // reuse category list for update modal
                            $sqlc2 = "SELECT * FROM tbl_category WHERE active='Yes'";
                            $resc2 = mysqli_query($conn, $sqlc2);
                            if ($resc2 && mysqli_num_rows($resc2) > 0) {
                                while ($rc2 = mysqli_fetch_assoc($resc2)) {
                                    echo "<option value='".intval($rc2['id'])."'>".htmlspecialchars($rc2['title'])."</option>";
                                }
                            } else {
                                echo "<option value='0'>No Category Found</option>";
                            }
                        ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Featured:</td>
                    <td>
                        <label><input type="radio" name="featured" id="upd_feat_yes" value="Yes"> Yes</label>
                        <label style="margin-left:10px;"><input type="radio" name="featured" id="upd_feat_no"
                                value="No"> No</label>
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <label><input type="radio" name="active" id="upd_active_yes" value="Yes"> Yes</label>
                        <label style="margin-left:10px;"><input type="radio" name="active" id="upd_active_no"
                                value="No"> No</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;">
                        <button type="submit" name="update_submit" class="btn-secondary-add">Update Food</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<!-- SweetAlert2 + JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    // Modal helpers
    function openModal(id) {
        const modal = document.getElementById(id);
        modal.style.display = "flex";
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.style.display = "none";
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Open Add modal
    document.getElementById('openAddModalBtn').addEventListener('click', () => openModal('addModal'));
    // Close buttons
    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', () => closeModal(btn.dataset.target));
    });
    // click outside to close
    document.querySelectorAll('.modal-centered').forEach(m => {
        m.addEventListener('click', (e) => {
            if (e.target === m) closeModal(m.id);
        });
    });

    // delete confirmation
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', () => {
            const deleteUrl = button.getAttribute('data-url');
            Swal.fire({
                title: "Are you sure?",
                text: "This food item will be permanently deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) window.location.href = deleteUrl;
            });
        });
    });

    // IMAGE PREVIEWS - Add modal
    const addImageInput = document.getElementById('add_image_input');
    const addPreview = document.getElementById('add_image_preview');
    if (addImageInput) {
        addImageInput.addEventListener('change', (e) => {
            const f = e.target.files[0];
            if (!f) {
                addPreview.innerHTML = '';
                return;
            }
            const url = URL.createObjectURL(f);
            addPreview.innerHTML = `<img src="${url}" style="max-width:140px; border-radius:6px;">`;
        });
    }

    // IMAGE PREVIEWS - Update modal (new image)
    const updImageInput = document.getElementById('upd_image_input');
    const updNewPreview = document.getElementById('upd_new_image_preview');
    if (updImageInput) {
        updImageInput.addEventListener('change', (e) => {
            const f = e.target.files[0];
            if (!f) {
                updNewPreview.innerHTML = '';
                return;
            }
            const url = URL.createObjectURL(f);
            updNewPreview.innerHTML = `<img src="${url}" style="max-width:140px; border-radius:6px;">`;
        });
    }

    // OPEN UPDATE modal and populate fields from data-attributes
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const title = btn.getAttribute('data-title');
            const description = btn.getAttribute('data-description');
            const price = btn.getAttribute('data-price');
            const image = btn.getAttribute('data-image');
            const category = btn.getAttribute('data-category');
            const featured = btn.getAttribute('data-featured');
            const active = btn.getAttribute('data-active');

            // set fields
            document.getElementById('upd_id').value = id;
            document.getElementById('upd_title').value = title;
            document.getElementById('upd_description').value = description;
            document.getElementById('upd_price').value = price;
            document.getElementById('upd_current_image').value = image || '';

            // current image preview
            const currImgDiv = document.getElementById('upd_current_image_preview');
            if (image) {
                currImgDiv.innerHTML =
                    `<img src="<?php echo SITEURL; ?>images/foods/${image}" style="max-width:140px; border-radius:6px;">`;
            } else {
                currImgDiv.innerHTML = `<div class="error">No Image</div>`;
            }

            // set category select (if present)
            const sel = document.getElementById('upd_category');
            if (sel) {
                for (let i = 0; i < sel.options.length; i++) {
                    if (sel.options[i].value == category) {
                        sel.selectedIndex = i;
                        break;
                    }
                }
            }

            // featured / active radios
            document.getElementById('upd_feat_yes').checked = (featured === 'Yes');
            document.getElementById('upd_feat_no').checked = (featured !== 'Yes');
            document.getElementById('upd_active_yes').checked = (active === 'Yes');
            document.getElementById('upd_active_no').checked = (active !== 'Yes');

            // clear new image preview
            document.getElementById('upd_new_image_preview').innerHTML = '';

            // open modal
            openModal('updateModal');
        });
    });
});
</script>

<!-- CENTERED MODAL & STYLING (modern) -->
<style>
/* modal centered */
.modal-centered {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.45);
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.modal-box {
    width: 680px;
    max-width: 96%;
    background: #fff;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
    border: 1px solid rgba(156, 135, 84, 0.12);
    animation: modalFade .18s ease;
    position: relative;
}

@keyframes modalFade {
    from {
        transform: translateY(-8px);
        opacity: 0
    }

    to {
        transform: translateY(0);
        opacity: 1
    }
}

.modal-title {
    font-size: 20px;
    color: #5d4a23;
    text-align: center;
    margin-bottom: 12px;
    font-weight: 700;
}

.modal-close {
    position: absolute;
    right: 12px;
    top: 8px;
    background: transparent;
    border: none;
    font-size: 22px;
    cursor: pointer;
    color: #6b4f2f;
}

/* keep your tbl-add_admin look but responsive in modal */
.tbl-add_admin td {
    padding: 6px 8px;
    vertical-align: middle;
}

.tbl-add_admin input[type="text"],
.tbl-add_admin input[type="number"],
.tbl-add_admin textarea,
.tbl-add_admin select {
    width: 100%;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ddd;
}


.btn-secondary-add {
    background: #333333;
    color: #fff;
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}

/* small image preview */
#add_image_preview img,
#upd_current_image_preview img,
#upd_new_image_preview img {
    max-height: 120px;
    display: block;
}

.error {
    color: #c0392b;
    font-weight: 600;
    padding: 6px 0;
}
</style>

<?php
// ---------------------- PHP: HANDLE ADD SUBMIT ----------------------
if (isset($_POST['add_submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = intval($_POST['category']);
    $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
    $active = isset($_POST['active']) ? $_POST['active'] : "No";

    // validate
    if (empty($title) || empty($description) || $price <= 0 || $category == 0) {
        $_SESSION['add'] = "<div class='error'>Please fill in all required fields with valid data.</div>";
        echo "<script>window.location.href='".SITEURL."admin/manage-foods.php';</script>";
        exit();
    }

    // image
    $image_name = "";
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $orig = $_FILES['image']['name'];
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $image_name = uniqid() . "-" . strtolower(str_replace(' ', '-', $title)) . "." . $ext;
        $dst = "../images/foods/" . $image_name;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $dst)) {
            $_SESSION['add'] = "<div class='error'>Failed to upload image.</div>";
            echo "<script>window.location.href='".SITEURL."admin/manage-foods.php';</script>";
            exit();
        }
    }

    $sql2 = "INSERT INTO tbl_foods (title, description, price, image_name, category_id, featured, active)
             VALUES ('$title', '$description', $price, '$image_name', $category, '$featured', '$active')";
    $res2 = mysqli_query($conn, $sql2);

    $_SESSION['add'] = $res2 ? "<div class='success'>Food Added Successfully.</div>" : "<div class='error'>Failed to Add Food.</div>";
    echo "<script>window.location.href='".SITEURL."admin/manage-foods.php';</script>";
    exit();
}

// ---------------------- PHP: HANDLE UPDATE SUBMIT ----------------------
if (isset($_POST['update_submit'])) {
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = intval($_POST['category']);
    $featured = $_POST['featured'] ?? 'No';
    $active = $_POST['active'] ?? 'No';
    $current_image = $_POST['current_image'] ?? '';

    // handle new image
    $image_name = $current_image;
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $orig = $_FILES['image']['name'];
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $image_name = uniqid() . "-" . strtolower(str_replace(' ', '-', $title)) . "." . $ext;
        $dst = "../images/foods/" . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $dst)) {
            $_SESSION['update'] = "<div class='error'>Failed to upload new image.</div>";
            echo "<script>window.location.href='".SITEURL."admin/manage-foods.php';</script>";
            exit();
        }

        // remove old image
        if ($current_image && file_exists("../images/foods/".$current_image)) {
            @unlink("../images/foods/".$current_image);
        }
    }

    // update
    $sql3 = "UPDATE tbl_foods SET
                title = '$title',
                description = '$description',
                price = $price,
                image_name = '$image_name',
                category_id = $category,
                featured = '$featured',
                active = '$active'
             WHERE id = $id";
    $res3 = mysqli_query($conn, $sql3);

    $_SESSION['update'] = $res3 ? "<div class='success'>Product Updated Successfully.</div>" : "<div class='error'>Failed to Update Product.</div>";
    echo "<script>window.location.href='".SITEURL."admin/manage-foods.php';</script>";
    exit();
}
?>