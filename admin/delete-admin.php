<?php 

    //include constatnt php
    include("../config/constants.php");

    // get the ID of admin to be deleted
    $id = $_GET['id'];
    // create sql querry to delete admin
    $sql ="DELETE FROM tbl_admin WHERE id=$id";

    //execute the query
    $res = mysqli_query($conn, $sql);

    //check if success
    if($res==TRUE)
    {
        //query seccess
        //echo "Admin Deleted";
        //create Session variable to display message
        $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.</div>";

        //Redirect to Manage Admin Page
        header('location:'.SITEURL.'admin/manage-admin.php');
    }
    else
    {
        //failed
        //echo "Failed to Deleted Admin";
        $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin. Try Again Later</div>";
        header('location:'.SITEURL.'admin/manage-admin.php');
    }
    // redirect to manage admin page with message

?>