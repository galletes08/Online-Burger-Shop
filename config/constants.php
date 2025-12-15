<?php 
    
    //Start Session
    session_start();




    //Create Constants to Store Non Reapeting Values
        define('SITEURL', 'http://localhost/food-order/');
        define('LOCALHOST', 'localhost');
        define('DB_USERNAME', 'root');
        define('DB_PASSWORD', '');
        define('DB_NAME', 'food_order');
    
        // database connection
      $conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD, DB_NAME, 3306);


        $db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn));
        


?>