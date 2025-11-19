<?php
session_start();

// Connect to DB
$mysqli = new mysqli("localhost", "root", "open", "feedback_system");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Check POST data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($email) || empty($password)){
    header("Location: admin_login.php?error=Please enter email and password");
    exit();
}

// Prepare statement to avoid SQL injection
$stmt = $mysqli->prepare("SELECT * FROM admins WHERE email=? AND password=?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if($result && $result->num_rows == 1){
    $admin = $result->fetch_assoc();
    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_name'] = $admin['name'];
    header("Location: admin_feedback.php");
    exit();
}else{
    header("Location: admin_login.php?error=Invalid email or password!");
    exit();
}
?>
