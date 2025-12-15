<?php
require_once('../config/constants.php');


if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['profile_image']['tmp_name'];
    $fileName = basename($_FILES['profile_image']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($fileExt, $allowed)) {
        $newFileName = 'user_'.$user_id.'_'.time().'.'.$fileExt;
        $uploadDir = '../uploads/';
        $uploadPath = $uploadDir . $newFileName;

        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        if (move_uploaded_file($fileTmp, $uploadPath)) {
            // Save to DB
            $sql = "UPDATE tbl_users SET profile_image=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $newFileName, $user_id);
            mysqli_stmt_execute($stmt);

            echo "success";
        } else {
            echo "error: Upload failed";
        }
    } else {
        echo "error: Invalid file type";
    }
} else {
    echo "error: No file uploaded";
}
?>
