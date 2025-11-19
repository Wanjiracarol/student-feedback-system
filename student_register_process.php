<?php
session_start();

// Connect to DB
$conn = new mysqli("localhost", "root", "open", "feedback_system");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$adm_no = $_POST['adm_no'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash the password

// Check if admission number or email already exists
$check = $conn->prepare("SELECT * FROM students WHERE adm_no = ? OR email = ?");
$check->bind_param("ss", $adm_no, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Admission number or email already exists!'); window.location='student_register.php';</script>";
    exit;
}

// Insert new student
$stmt = $conn->prepare("INSERT INTO students (name, adm_no, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $adm_no, $email, $password);

if ($stmt->execute()) {
    echo "<script>alert('Registration successful! Login here'); window.location='student_login.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
