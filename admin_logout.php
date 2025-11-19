<?php
session_start();
session_destroy(); // destroy all session data
header("Location: admin_login.php"); // redirect to admin login page
exit();
?>
