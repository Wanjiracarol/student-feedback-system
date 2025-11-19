<?php
session_start();

// Destroy all session data
$_SESSION = []; // Clear session array
session_destroy(); // Destroy session

// Redirect based on a "role" if set
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
} elseif (isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
} else {
    // Default redirect (if no session exists)
    header("Location: student_login.php");
    exit();
}
?>
