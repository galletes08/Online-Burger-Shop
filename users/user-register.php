<?php
include('../config/constants.php');

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
    } else {
        // Check if username or email already exists
        $check_sql = "SELECT * FROM tbl_users WHERE username='$username' OR email='$email' LIMIT 1";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            $_SESSION['error'] = "Username or Email already exists.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert directly into DB (no email verification)
            $insert_sql = "INSERT INTO tbl_users (username, email, password, created_at)
                           VALUES ('$username', '$email', '$hashed_password', NOW())";

            if (mysqli_query($conn, $insert_sql)) {
                $_SESSION['success'] = "Registration successful! You can now log in.";
            } else {
                $_SESSION['error'] = "Database error. Please try again.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <style>
    @font-face {
        font-family: menufont;
        src: url(fonts/TAN-NIMBUS.otf);
    }

    body {
        font-family: Arial, sans-serif;
   
        height: 100vh;
        margin: 0;
    }

    .main-content {
        height: 100vh;
        background-image: url(../images/burger-store.png);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;

    }

    label {
        color: black;
        font-weight: 600;
    }

    .register-container {
        background: #F8F4E6;
        padding: 60px 70px;
        border-radius: 10px;
        box-shadow: 0px 10px 40px black;
        width: 350px;
        opacity: 0.95;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;

    }

 
    .register-container h2 {
        font-size: 30px;
        font-weight: 800;
        text-align: center;
        margin-bottom: 20px;
        color: black;

    }

    .register-container input {
        width: 95%;
        padding: 12px;
        margin: 8px 0;
        border-radius: 5px;
        
        border: 1px solid #000000ff;
    }

    .register-container button {
        width: 100%;
        padding: 10px;
        background: #000000ff;
        border: none;
        color: white;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }

    .register-container button:hover {
        background: rgba(20, 20, 20, 1);
    }

    .register-container p {
        text-align: center;
        margin-top: 15px;
        color: black;
      
    }

    .register-container a {
        color: #000000ff;
        text-decoration: none;
        text-shadow: 0px 0px 1px black;
    }

    .register-container a:hover {
        text-decoration: underline;
    }

    .error {
        color: red;
        font-size: 14px;
        text-align: center;
    }

    .success {
        color: green;
        font-size: 14px;
        text-align: center;
    }

    @media (max-width: 480px) {
        .register-container {
            padding: 10px 30px;
            width: 300px;
        }
    }
    </style>
</head>

<body>
    <div class="main-content">
        <div class="register-container">
            <img src="../images/bite-right-logo-black.png" alt="Sip&Snip Logo" height="60px"
                style="margin-bottom: 15px; margin: 0 auto;">
            <h2>Sign up</h2>
            <?php
            if (isset($_SESSION['error'])) {
                echo "<div class='error'>" . $_SESSION['error'] . "</div>";
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo "<div class='success'>" . $_SESSION['success'] . "</div>";
                unset($_SESSION['success']);
            }
            ?>
            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Username" required>
                <br><br>
                <label>Email:</label>
                <input type="email" name="email" placeholder="Email" required>
                <br><br>
                <label>Password:</label>
                <input type="password" name="password" placeholder="Password" required>
                <br><br>
                <label>Confirm Password:</label>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" name="register">Register</button>
            </form>
            <p>Already have an account? <a href="user-login.php">Login here</a></p>
        </div>
    </div>
</body>

</html>