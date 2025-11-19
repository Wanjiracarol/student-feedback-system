<?php
session_start();

// Connect to DB
$conn = new mysqli("localhost", "root", "open", "feedback_system");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get submitted data
$adm_no = $_POST['adm_no'];
$password = $_POST['password'];

// Fetch student by admission number
$stmt = $conn->prepare("SELECT * FROM students WHERE adm_no = ?");
$stmt->bind_param("s", $adm_no);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
    // Verify hashed password
    if (password_verify($password, $student['password'])) {
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['name'] = $student['name'];
        header("Location: student_dashboard.php");
        exit;
    } else {
        echo "<script>alert('Invalid admission number or password!'); window.location='student_login.php';</script>";
    }
} else {
    echo "<script>alert('Invalid admission number or password!'); window.location='student_login.php';</script>";
}

$stmt->close();
$conn->close();
?>
