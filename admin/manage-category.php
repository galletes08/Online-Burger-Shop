<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1 style="font-size:30px; text-shadow:1px 1px 2px rgba(66,61,61,0.27); font-weight:800; padding:5px;">
            Manage Category
        </h1>
        <br>

        <?php
        if (isset($_SESSION['add'])) { echo $_SESSION['add']; unset($_SESSION['add']); }
        if (isset($_SESSION['delete'])) { echo $_SESSION['delete']; unset($_SESSION['delete']); }
        if (isset($_SESSION['update'])) { echo $_SESSION['update']; unset($_SESSION['update']); }
        ?>
        <br>

        <!-- Add Category Button -->
        <button id="openAddModalBtn" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Add Category
        </button>
        <br><br>

        <!-- Category Table -->
        <table class="tbl-full">
            <tr>
                <th>S.N</th>
                <th>Title</th>
                <th>Image</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>

            <?php
            $sql = "SELECT * FROM tbl_category ORDER BY id DESC";
            $res = mysqli_query($conn, $sql);
            $sn = 1;

            if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    $active = $row['active'];
                    $data_image = htmlspecialchars($image_name, ENT_QUOTES);
            ?>
            <tr>
                <td><?php echo $sn++; ?></td>
                <td><?php echo htmlspecialchars($title); ?></td>
                <td>
                    <?php if ($image_name == "") {
                        echo "<div class='error'>No Image</div>";
                    } else { ?>
                        <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" width="100px"
                            style="border-radius:6px;">
                    <?php } ?>
                </td>
                <td><?php echo $active; ?></td>
                <td>
                    <button class="btn-icon btn-primary-update editBtn"
                        data-id="<?php echo $id; ?>"
                        data-title="<?php echo htmlspecialchars($title, ENT_QUOTES); ?>"
                        data-image="<?php echo $data_image; ?>"
                        data-active="<?php echo $active; ?>"
                        title="Update Category">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>

                    <a href="javascript:void(0);" class="btn-icon btn-danger-admin delete-btn"
                        data-url="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>"
                        title="Delete Category">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='6' class='error'>No Categories Found</td></tr>";
            }
            ?>
        </table>
    </div>

    
</div>

<!-- ADD CATEGORY MODAL -->
<div id="addModal" class="modal-centered" aria-hidden="true">
    <div class="modal-box">
        <button class="modal-close" data-target="addModal">&times;</button>
        <h2 class="modal-title">Add Category</h2>

        <form method="POST" enctype="multipart/form-data">
            <table class="tbl-add_admin" style="width:100%;">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" required></td>
                </tr>
                <tr>
                    <td>Select Image:</td>
                    <td>
                        <input type="file" name="image" id="add_image_input" accept="image/*">
                        <div id="add_image_preview" style="margin-top:8px;"></div>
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
                        <button type="submit" name="add_submit" class="btn-secondary-add">Add Category</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<!-- UPDATE CATEGORY MODAL -->
<div id="updateModal" class="modal-centered" aria-hidden="true">
    <div class="modal-box">
        <button class="modal-close" data-target="updateModal">&times;</button>
        <h2 class="modal-title">Update Category</h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="upd_id">
            <input type="hidden" name="current_image" id="upd_current_image">

            <table class="tbl-add_admin" style="width:100%;">
                <tr>
                    <td>Title:</td>
                    <td><input type="text" name="title" id="upd_title" required></td>
                </tr>
                <tr>
                    <td>Current Image:</td>
                    <td><div id="upd_current_image_preview" style="margin-bottom:8px;"></div></td>
                </tr>
                <tr>
                    <td>Select New Image:</td>
                    <td>
                        <input type="file" name="image" id="upd_image_input" accept="image/*">
                        <div id="upd_new_image_preview" style="margin-top:8px;"></div>
                    </td>
                </tr>

                <tr>
                    <td>Active:</td>
                    <td>
                        <label><input type="radio" name="active" id="upd_active_yes" value="Yes"> Yes</label>
                        <label style="margin-left:10px;"><input type="radio" name="active" id="upd_active_no" value="No"> No</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;">
                        <button type="submit" name="update_submit" class="btn-secondary-add">Update Category</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    function openModal(id){document.getElementById(id).style.display="flex";}
    function closeModal(id){document.getElementById(id).style.display="none";}
    document.getElementById("openAddModalBtn").addEventListener("click",()=>openModal("addModal"));
    document.querySelectorAll(".modal-close").forEach(btn=>{
        btn.addEventListener("click",()=>closeModal(btn.dataset.target));
    });
    document.querySelectorAll(".modal-centered").forEach(m=>{
        m.addEventListener("click",(e)=>{if(e.target===m)closeModal(m.id);});
    });

    document.querySelectorAll(".delete-btn").forEach(btn=>{
        btn.addEventListener("click",()=>{
            const url = btn.getAttribute("data-url");
            Swal.fire({
                title: "Are you sure?",
                text: "This category will be permanently deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
            }).then((result)=>{if(result.isConfirmed)window.location.href=url;});
        });
    });

    const addImageInput=document.getElementById("add_image_input");
    const addPreview=document.getElementById("add_image_preview");
    if(addImageInput){
        addImageInput.addEventListener("change",(e)=>{
            const f=e.target.files[0];
            if(!f){addPreview.innerHTML='';return;}
            const url=URL.createObjectURL(f);
            addPreview.innerHTML=`<img src="${url}" style="max-width:140px;border-radius:6px;">`;
        });
    }

    const updImageInput=document.getElementById("upd_image_input");
    const updNewPreview=document.getElementById("upd_new_image_preview");
    if(updImageInput){
        updImageInput.addEventListener("change",(e)=>{
            const f=e.target.files[0];
            if(!f){updNewPreview.innerHTML='';return;}
            const url=URL.createObjectURL(f);
            updNewPreview.innerHTML=`<img src="${url}" style="max-width:140px;border-radius:6px;">`;
        });
    }

    document.querySelectorAll(".editBtn").forEach(btn=>{
        btn.addEventListener("click",()=>{
            document.getElementById("upd_id").value=btn.dataset.id;
            document.getElementById("upd_title").value=btn.dataset.title;
            document.getElementById("upd_current_image").value=btn.dataset.image;
            document.getElementById("upd_active_yes").checked=(btn.dataset.active==="Yes");
            document.getElementById("upd_active_no").checked=(btn.dataset.active!=="Yes");
            const img=btn.dataset.image;
            const prev=document.getElementById("upd_current_image_preview");
            prev.innerHTML=img?`<img src="<?php echo SITEURL; ?>images/category/${img}" style="max-width:140px;border-radius:6px;">`:`<div class='error'>No Image</div>`;
            document.getElementById("upd_new_image_preview").innerHTML='';
            openModal("updateModal");
        });
    });
});
</script>

<style>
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
    position: relative;
    width: 680px;
    max-width: 96%;
    background: #fff;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
    border: 1px solid rgba(156, 135, 84, 0.12);
}

/* Simple X button (no background) */
.modal-close {
    position: absolute;
    right: 10px;
    top: 8px;
    background: none;
    border: none;
    font-size: 22px;
    color: #4a4a4a;
    cursor: pointer;
    font-weight: bold;
}
.modal-close:hover {
    color: #000;
    transform: scale(1.1);
    transition: 0.2s ease;
}

.modal-title {
    font-size: 20px;
    color: #5d4a23;
    text-align: center;
    margin-bottom: 12px;
    font-weight: 700;
}

.tbl-add_admin td {
    padding: 6px 8px;
}
.tbl-add_admin input[type=text],
.tbl-add_admin textarea,
.tbl-add_admin select {
    width: 100%;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ddd;
}

.btn-secondary-add {
    background: #a3833c;
    color: #fff;
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}
.btn-secondary-add:hover {
    background: #8c7131;
}

.error {
    color: #c0392b;
    font-weight: 600;
    padding: 6px 0;
}
</style>


<?php
// ADD CATEGORY
if(isset($_POST['add_submit'])){
    $title=mysqli_real_escape_string($conn,$_POST['title']);
    $active=$_POST['active']??'No';
    $image_name="";
    if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
        $orig=$_FILES['image']['name'];
        $ext=pathinfo($orig,PATHINFO_EXTENSION);
        $image_name=uniqid()."-".strtolower(str_replace(" ","-",$title)).".".$ext;
        $dst="../images/category/".$image_name;
        move_uploaded_file($_FILES['image']['tmp_name'],$dst);
    }
    $sql2="INSERT INTO tbl_category SET title='$title', image_name='$image_name', active='$active'";
    $res2=mysqli_query($conn,$sql2);
    $_SESSION['add']=$res2?"<div class='success'>Category Added Successfully.</div>":"<div class='error'>Failed to Add Category.</div>";
    echo "<script>window.location.href='".SITEURL."admin/manage-category.php';</script>";exit;
}

// UPDATE CATEGORY
if(isset($_POST['update_submit'])){
    $id=intval($_POST['id']);
    $title=mysqli_real_escape_string($conn,$_POST['title']);
    $active=$_POST['active']??'No';
    $current_image=$_POST['current_image']??'';
    $image_name=$current_image;

    if(isset($_FILES['image']['name']) && $_FILES['image']['name']!=""){
        $orig=$_FILES['image']['name'];
        $ext=pathinfo($orig,PATHINFO_EXTENSION);
        $image_name=uniqid()."-".strtolower(str_replace(" ","-",$title)).".".$ext;
        $dst="../images/category/".$image_name;
        move_uploaded_file($_FILES['image']['tmp_name'],$dst);
        if($current_image && file_exists("../images/category/".$current_image)){@unlink("../images/category/".$current_image);}
    }

    $sql3="UPDATE tbl_category SET title='$title', image_name='$image_name', active='$active' WHERE id=$id";
    $res3=mysqli_query($conn,$sql3);
    $_SESSION['update']=$res3?"<div class='success'>Category Updated Successfully.</div>":"<div class='error'>Failed to Update Category.</div>";
    echo "<script>window.location.href='".SITEURL."admin/manage-category.php';</script>";exit;
}
?>
