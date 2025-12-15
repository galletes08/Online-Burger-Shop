<?php 

    include('../config/constants.php');


    if(isset($_GET['id']) && isset($_GET['image_name']))
    {
        //process to del
        //get the value and del
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //remove the physical image file if available
        if($image_name != "")
        {
            //image is availabble then remove
            $path = "../images/foods/".$image_name;

            //remove img
            $remove = unlink($path);

            //if failed to remove then add error message
            if($remove==false)
            {
                //message
                $_SESSION['remove'] = "<div class='error'>Failed to Remove Image File.</div>";
                //redirect to manage category
                header('location: '.SITEURL.'admin/manage-foods.php');
                //stop the processs
                die ();
            }


        }
        
        //delete data from database
        //sql query to del data
        $sql  = "DELETE FROM tbl_foods WHERE id=$id";

        //execute query
        $res = mysqli_query($conn, $sql);

        //check whether the data is delete from database or not
        if($res==TRUE)
        {
            //set success message and redirect
            $_SESSION['drink-delete'] = "<div class='success'>Item successfully deleted. </div>";

            header('location: '.SITEURL.'admin/manage-foods.php');
        }
        else
        {
            //set fail message and redirect
            $_SESSION['drink-delete'] = "<div class='error'>We couldn't delete the drink. Please check and try again. </div>";

            header('location: '.SITEURL.'admin/manage-foods.php');
        }
       
    }
    else
    {
        $_SESSION['delete'] = "<div class='error'>Unauthorized Access</div>";

        header('location: '.SITEURL.'admin/manage-foods.php');
    }

?>