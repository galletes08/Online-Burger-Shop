<?php include('partials/menu.php') ?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/*  MODAL STYLES  */
.modal-overlay {
    display: none;
    position: fixed;
    z-index: 999;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.5);
}

.modal {
    position: fixed;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    background: #fff8f0;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    width: 90%;
    max-width: 400px;
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translate(-50%, -45%);}
    to {opacity: 1; transform: translate(-50%, -50%);}
}

.modal h2 {
    margin-bottom: 15px;
    color: #3e2723;
    text-align: center;
}

.modal input[type="text"],
.modal input[type="password"] {
    width: 100%;
    padding: 8px;
    margin: 6px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}

.modal button {
    padding: 8px 15px;
    background: #664a1a;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
    margin-top: 10px;
    font-weight: bold;
}

.modal button:hover {
    background: #a97c50;
}

.close-btn {
    position: absolute;
    top: 10px; right: 15px;
    cursor: pointer;
    font-weight: bold;
    color: #555;
    font-size: 20px;
}

.close-btn:hover {
    color: #000;
}
</style>

<!-- MAIN CONTENT -->
<div class="main-content">
  <div class="wrapper">
    <h1 style="font-size: 30px; text-shadow: 1px 1px 2px rgba(66, 61, 61, 0.27); font-weight: 800; padding: 5px;">Manage Admin</h1>

    <?php 
      if(isset($_SESSION['add'])) { echo $_SESSION['add']; unset($_SESSION['add']); }
      if(isset($_SESSION['delete'])) { echo $_SESSION['delete']; unset($_SESSION['delete']); }
      if(isset($_SESSION['update'])) { echo $_SESSION['update']; unset($_SESSION['update']); }
      if(isset($_SESSION['success'])) { echo $_SESSION['success']; unset($_SESSION['success']); }
    ?>
    <br><br>

    <!-- Button to trigger modal -->
    <button id="openModalBtn" class="btn-primary">
      <i class="fa-solid fa-user-plus"></i> Add Admin
    </button>

    <br><br><br>

    <table class="tbl-full">
      <tr>
        <th>S.N.</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Actions</th>
      </tr>

      <?php 
        $sql = "SELECT * FROM tbl_admin";
        $res = mysqli_query($conn, $sql);
        if($res==TRUE) {
          $count = mysqli_num_rows($res);
          $sn = 1;
          if($count>0) {
            while($rows=mysqli_fetch_assoc($res)) {
              $id=$rows['id'];
              $full_name=$rows['full_name'];
              $username=$rows['username'];
              ?>
              <tr>
                <td><?php echo $sn++;?></td>
                <td><?php echo $full_name; ?></td>
                <td><?php echo $username;?></td>
                <td>
                  <a href="#" class="btn-icon btn-danger-admin delete-btn" data-id="<?php echo $id; ?>" title="Delete Admin">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                </td>
              </tr>
              <?php
            }
          }
        }
      ?>
    </table>
  </div>
</div>

<!-- ADD ADMIN MODAL -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <span class="close-btn" id="closeModalBtn">&times;</span>
    <h2>Add Admin</h2>
    <form method="POST">
      <label>Full Name:</label>
      <input type="text" name="full_name" placeholder="Enter your name" required>

      <label>Username:</label>
      <input type="text" name="username" placeholder="Enter your username" required>

      <label>Password:</label>
      <input type="password" name="password" placeholder="Enter your password" required>

      <button type="submit" name="submit">Add Admin</button>
    </form>
  </div>
</div>

<!-- JS for modal + delete confirm -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const overlay = document.getElementById('modalOverlay');
  const openModalBtn = document.getElementById('openModalBtn');
  const closeModalBtn = document.getElementById('closeModalBtn');
  const deleteButtons = document.querySelectorAll('.delete-btn');

  // open modal
  openModalBtn.addEventListener('click', () => overlay.style.display = 'block');

  // close modal
  closeModalBtn.addEventListener('click', () => overlay.style.display = 'none');
  overlay.addEventListener('click', (e) => { if (e.target === overlay) overlay.style.display = 'none'; });

  // sweetalert delete
  deleteButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      const adminId = this.getAttribute('data-id');
      Swal.fire({
        title: 'Are you sure?',
        text: "This admin will be permanently deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#005aadff',
        confirmButtonText: 'Yes, delete it!',
        background: '#fff8f0',
        color: '#3e2723'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = '<?php echo SITEURL; ?>admin/delete-admin.php?id=' + adminId;
        }
      });
    });
  });
});
</script>

<?php 
// ADD ADMIN LOGIC 
if(isset($_POST['submit'])) {
  $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $raw_password = md5($_POST['password']);
  $password = mysqli_real_escape_string($conn, $raw_password);

  $sql = "INSERT INTO tbl_admin SET 
          full_name='$full_name',
          username='$username',
          password='$password'";

  $res = mysqli_query($conn, $sql);

  if($res==TRUE) {
    $_SESSION['add'] = "<div class='success'>Admin Added Successfully</div>";
    header("location:".SITEURL.'admin/manage-admin.php');
    exit;
  } else {
    $_SESSION['add'] = "<div class='error'>Failed to Add Admin</div>";
    header("location:".SITEURL.'admin/manage-admin.php');
    exit;
  }
}
?>
