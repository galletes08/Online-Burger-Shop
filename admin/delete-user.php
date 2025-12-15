<?php
include('../config/constants.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM tbl_users WHERE id=$id";
    $res = mysqli_query($conn, $sql);

    if($res) {
        $_SESSION['delete'] = "<div class='success'>User deleted successfully.</div>";
    } else {
        $_SESSION['delete'] = "<div class='error'>Failed to delete user. Try again later.</div>";
    }
}

header('location:' . SITEURL . 'admin/manage-users.php');
exit;
?>
