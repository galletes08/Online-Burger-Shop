<?php include('../config/constants.php')?>

<html lang="en">

<head>
     <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        Login_Admin - Coffee Order System
    </title>

    <style>
    /*CSS LOGIN*/
    body {
        margin: 0;
        padding: 0;
    }

    .text-center {
        text-align: center;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-image: url(../images/burger-store.png);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
          box-sizing: border-box;
    }

    .login {
       width: 100%;
       max-width: 400px;  
       min-width: 320px;  
        background: #F8F4E6;
        border-radius: 10px;
        box-shadow: 4px 4px 20px black;
        opacity: 0.95;
        border: 1px solid #3a3636ff;
        margin: 5% auto;
        padding: 2%;
        color: white;
        box-sizing: border-box;

    }

    .login h1 {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 35px;
        font-weight: 900;
        color:  black;
        letter-spacing: 2px;
        
    }

    .login label {
        font-weight: 700;
        color: black;
        font-family: Arial, Helvetica, sans-serif;
    }

    .form-login input {
        margin-left: 25%;
    }

    .form-login h4 {
        margin-left: 25%;
        padding-bottom: 1%;
    }

    .btn-login {
        width: 96%;
        padding: 10px;
        background: #000000ff;
        border: none;
        color: white;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        font-weight: 700;
    }

    .btn-login:hover {
        background: #181717ff;
    }

    .login-container input {
        width: 95%;
        padding: 10px;
        margin: 8px 0;
        border-radius: 5px;
        border: 1px solid #000000ff;
    }



    @media (max-width: 480px) {
        .login{
            padding: 25px 20px;
        }
        h1 { font-size: 1.5rem; }
        .login-container h2 { font-size: 1.2rem; }
    }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login">
            <h1 class="text-center">Login</h1>
            <br><br>

            <?php
    
                    if(isset($_SESSION['login']))
                    {
                        echo $_SESSION['login'];
                        unset($_SESSION['login']);
                    }
    
                    if(isset($_SESSION['no-login-message']))
                    {
                        echo $_SESSION['no-login-message'];
                        unset($_SESSION['no-login-message']);
                    }
                ?>
            <br><br>

            <!--LOGIN FORM-->
            <form action="" method="POST" class="form-login">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Enter Username">
                <br><br>
                <label>Password:</label>
                <input type="password" name="password" placeholder="Enter Password">
                <br><br>
                <button type="submit" name="submit" class="btn-login">Login</button>
            </form>

        </div>
    </div>
</body>

</html>


<?php

    //check submit btn
    if(isset($_POST['submit']))
    {
        //process for login

        //get the data from login form
       $username =mysqli_real_escape_string($conn, $_POST['username']);
       $raw_passord = md5($_POST['password']);
       $password = mysqli_real_escape_string($conn, $raw_passord);

       //sql to check whether the username and password exist or not
       $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";

       //execute the query
       $res = mysqli_query($conn, $sql);

       //count rows to check whether the user exist or not
       $count = mysqli_num_rows($res);

       if($count == 1)
       {
        //user available login success
        $_SESSION['login'] = "<div class='success'>Login Successful. </div>";
        $_SESSION['user'] = $username; // tp check if the user login or not

        //redirect to home page
        header('location:'.SITEURL.'admin/');
       }
       else
       {
        //user not available and login fail
        $_SESSION['login'] = "<div class='error text-center'>Username Or Password did not match. </div>";

        //redirect to home page
        header('location:'.SITEURL.'admin/login.php');
       }
    }

?>