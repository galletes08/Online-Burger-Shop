<?php
session_start();

// Clear session
session_unset();
session_destroy();

// Set flag so homepage can show the modal
session_start();
$_SESSION['logout_success'] = true;

// Redirect back to homepage
header("Location: ../index.php");
exit();
