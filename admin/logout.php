<?php
    //include constant php for site URL
    include('../config/constants.php');
    // To Back to Login Page
    session_destroy();

    header('location:'. SITEURL.'admin/login.php');

?>