<?php
include('../config/constants.php'); // Adjust path kung saan naka-config ang DB

if(!isset($_POST['id'])) {
    echo "No user ID provided";
    exit;
}

$id = intval($_POST['id']);
$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password']; // optional
$mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);
$location = mysqli_real_escape_string($conn, $_POST['location']);

// Check if email/username already exists for another user (optional)
// ...

// Prepare password update
$pass_sql = "";
if(!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $pass_sql = ", password='$hashed'";
}

// Update query
$sql = "UPDATE tbl_users SET 
        full_name='$full_name',
        username='$username',
        email='$email',
        mobile_number='$mobile_number',
        location='$location'
        $pass_sql
        WHERE id='$id'";

if(mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
