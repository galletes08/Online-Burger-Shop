<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">
            Manage Deals
        </h1>
        <br><br>

        <?php
        if(isset($_SESSION['add-deals'])) { echo $_SESSION['add-deals']; unset($_SESSION['add-deals']); }
        if(isset($_SESSION['delete'])) { echo $_SESSION['delete']; unset($_SESSION['delete']); }
        if(isset($_SESSION['update'])) { echo $_SESSION['update']; unset($_SESSION['update']); }
        ?>
        <br>

        <!-- ✅ Button to open ADD modal -->
        <button id="openAddModalBtn" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Add Deals
        </button>

        <br><br><br>

        <!-- ✅ Deals Table -->
        <table class="tbl-full">
            <tr>
                <th>S.N</th>
                <th>Title</th>
                <th>Price</th>
                <th>Image</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>

            <?php
            $sql = "SELECT * FROM tbl_deals";
            $res = mysqli_query($conn, $sql);
            $sn = 1;

            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $price = $row['price'];
                    $image_name = $row['image_name'];
                    $featured = $row['featured'];
            ?>
            <tr>
                <td><?= $sn++; ?></td>
                <td><?= $title; ?></td>
                <td>₱<?= $price; ?></td>
                <td>
                    <?php if($image_name != "") { ?>
                        <img src="<?= SITEURL; ?>images/deals/<?= $image_name; ?>" width="100px">
                    <?php } else { echo "<div class='error'>No Image</div>"; } ?>
                </td>
                <td><?= $featured; ?></td>
                <td>
                    <button 
                        class="btn-icon btn-primary-update openUpdateModalBtn"
                        data-id="<?= $id; ?>"
                        data-title="<?= htmlspecialchars($title); ?>"
                        data-price="<?= $price; ?>"
                        data-featured="<?= $featured; ?>"
                        data-image="<?= $image_name; ?>">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>

                    <a href="javascript:void(0);" 
                       class="btn-icon btn-danger-admin delete-btn"
                       data-url="<?= SITEURL;?>admin/delete-deals.php?id=<?= $id; ?>&image_name=<?= $image_name; ?>"
                       title="Delete Deals">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='7' class='error'>No Deals Added Yet</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<!-- ✅ ADD DEAL MODAL -->
<div id="addDealModal" class="modal">
  <div class="modal-content">
    <span class="closeBtn">&times;</span>
    <h2>Add New Deal</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" min="1" required>

        <label>Select Image:</label>
        <input type="file" name="image">

        <label>Featured:</label>
        <div class="radio-group">
            <label><input type="radio" name="featured" value="Yes"> Yes</label>
            <label><input type="radio" name="featured" value="No" checked> No</label>
        </div>

        <button type="submit" name="add_submit" class="btn-secondary-add">Add Deal</button>
    </form>
  </div>
</div>

<!-- ✅ UPDATE DEAL MODAL -->
<div id="updateDealModal" class="modal">
  <div class="modal-content">
    <span class="closeUpdateBtn">&times;</span>
    <h2>Update Deal</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="update_id">
        <input type="hidden" name="current_image" id="update_current_image">

        <label>Title:</label>
        <input type="text" name="title" id="update_title" required>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" id="update_price" min="1" required>

        <label>Current Image:</label>
        <div id="currentImagePreview"></div>

        <label>Select New Image:</label>
        <input type="file" name="image">

        <label>Featured:</label>
        <div class="radio-group">
            <label><input type="radio" name="featured" id="update_featured_yes" value="Yes"> Yes</label>
            <label><input type="radio" name="featured" id="update_featured_no" value="No"> No</label>
        </div>

        <button type="submit" name="update_submit" class="btn-secondary-add">Update Deal</button>
    </form>
  </div>
</div>

<!-- ✅ SweetAlert2 + JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    // --- Add Modal
    const addModal = document.getElementById("addDealModal");
    const openAddBtn = document.getElementById("openAddModalBtn");
    const closeAddBtn = document.querySelector(".closeBtn");

    openAddBtn.onclick = () => addModal.style.display = "flex";
    closeAddBtn.onclick = () => addModal.style.display = "none";
    window.onclick = e => { if (e.target == addModal) addModal.style.display = "none"; };

    // --- Update Modal
    const updateModal = document.getElementById("updateDealModal");
    const closeUpdateBtn = document.querySelector(".closeUpdateBtn");

    document.querySelectorAll(".openUpdateModalBtn").forEach(btn => {
        btn.addEventListener("click", () => {
            const id = btn.dataset.id;
            const title = btn.dataset.title;
            const price = btn.dataset.price;
            const featured = btn.dataset.featured;
            const image = btn.dataset.image;

            document.getElementById("update_id").value = id;
            document.getElementById("update_title").value = title;
            document.getElementById("update_price").value = price;
            document.getElementById("update_current_image").value = image;

            if (image) {
                document.getElementById("currentImagePreview").innerHTML =
                    `<img src="<?= SITEURL; ?>images/deals/${image}" width="120px">`;
            } else {
                document.getElementById("currentImagePreview").innerHTML = `<div class='error'>No Image</div>`;
            }

            if (featured === "Yes") {
                document.getElementById("update_featured_yes").checked = true;
            } else {
                document.getElementById("update_featured_no").checked = true;
            }

            updateModal.style.display = "flex";
        });
    });

    closeUpdateBtn.onclick = () => updateModal.style.display = "none";
    window.onclick = e => { if (e.target == updateModal) updateModal.style.display = "none"; };

    // --- Delete Confirmation
    document.querySelectorAll(".delete-btn").forEach(button => {
        button.addEventListener("click", () => {
            const deleteUrl = button.getAttribute("data-url");
            Swal.fire({
                title: "Are you sure?",
                text: "This deal will be permanently deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
            }).then(result => {
                if (result.isConfirmed) window.location.href = deleteUrl;
            });
        });
    });
});
</script>

<!-- ✅ CSS -->
<style>
.modal {
  display: none;
  position: fixed;
  z-index: 10;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
}
.modal-content {
  background: #fdfaf5;
  padding: 25px 35px;
  border-radius: 15px;
  width: 400px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
  position: relative;
  border: 2px solid #9c8754;
}
.closeBtn, .closeUpdateBtn {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 22px;
  cursor: pointer;
}
.modal-content h2 {
  text-align: center;
  color: #5d4a23;
  margin-bottom: 20px;
}
.modal-content input[type="text"],
.modal-content input[type="number"],
.modal-content input[type="file"] {
  width: 100%;
  padding: 8px;
  margin: 8px 0 12px;
  border: 1px solid #c7b58b;
  border-radius: 8px;
}
.radio-group {
  display: flex;
  gap: 20px;
  margin-bottom: 20px;
}
.btn-secondary-add {
  background-color: #a3833c;
  color: white;
  border: none;
  padding: 10px 15px;
  border-radius: 8px;
  cursor: pointer;
  width: 100%;
  font-weight: bold;
  transition: 0.3s;
}
.btn-secondary-add:hover {
  background-color: #7a622b;
}
</style>

<?php
// ✅ ADD DEAL
if(isset($_POST['add_submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = floatval($_POST['price']);
    $featured = $_POST['featured'] ?? "No";
    $image_name = "";

    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $image_name = uniqid() . "-" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/deals/" . $image_name);
    }

    $sql = "INSERT INTO tbl_deals (title, price, image_name, featured) VALUES ('$title', $price, '$image_name', '$featured')";
    mysqli_query($conn, $sql);
    $_SESSION['add-deals'] = "<div class='success'>Deal Added Successfully!</div>";
    echo "<script>window.location.href='".SITEURL."admin/manage-deals.php';</script>";
}

// ✅ UPDATE DEAL
if(isset($_POST['update_submit'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = floatval($_POST['price']);
    $featured = $_POST['featured'];
    $current_image = $_POST['current_image'];
    $image_name = $current_image;

    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $image_name = uniqid() . "-" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/deals/" . $image_name);
        if($current_image && file_exists("../images/deals/$current_image")) {
            unlink("../images/deals/$current_image");
        }
    }

    $sql = "UPDATE tbl_deals SET title='$title', price=$price, image_name='$image_name', featured='$featured' WHERE id=$id";
    mysqli_query($conn, $sql);
    $_SESSION['update'] = "<div class='success'>Deal Updated Successfully!</div>";
    echo "<script>window.location.href='".SITEURL."admin/manage-deals.php';</script>";
}
?>
