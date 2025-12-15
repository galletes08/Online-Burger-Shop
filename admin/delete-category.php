<?php 

    include('../config/constants.php');

    //check whether id and image_name is set or not

    if(isset($_GET['id']) && isset($_GET['image_name']))
    {
        //get the value and del
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //remove the physical image file if available
        if($image_name != "")
        {
            //image is availabble then remove
            $path = "../images/category/".$image_name;

            //remove img
            $remove = unlink($path);

            //if failed to remove then add error message
            if($remove==false)
            {
                //message
                $_SESSION['remove'] = "<div class='error'>Failed to Remove Category Image.</div>";
                //redirect to manage category
                header('location: '.SITEURL.'admin/manage-category.php');
                //stop the processs
                die ();
            }


        }
        
        //delete data from database
        //sql query to del data
        $sql  = "DELETE FROM tbl_category WHERE id=$id";

        //execute query
        $res = mysqli_query($conn, $sql);

        //check whether the data is delete from database or not
        if($res==TRUE)
        {
            //set success message and redirect
            $_SESSION['delete'] = "<div class='success'>Category Deleted Successfully. </div>";

            header('location: '.SITEURL.'admin/manage-category.php');
        }
        else
        {
            //set fail message and redirect
            $_SESSION['delete'] = "<div class='error'>Failed to Delete Category. </div>";

            header('location: '.SITEURL.'admin/manage-category.php');
        }
       
    }
    else
    {
        //redirect to manage category page
        header('location: '.SITEURL.'admin/manage-category.php');
    }



?>