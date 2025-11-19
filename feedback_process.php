<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$conn = new mysqli("localhost", "root", "open", "feedback_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$unit_id = $_POST['unit_id'];
$rating = $_POST['rating'];
$comments = $_POST['comments'];

// Insert feedback (anonymous to admin)
$stmt = $conn->prepare("INSERT INTO feedback (student_id, unit_id, rating, comments, created_at) VALUES (?, ?, ?, ?, NOW())");
if(!$stmt){
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}

$stmt->bind_param("iiis", $student_id, $unit_id, $rating, $comments);

if($stmt->execute()){
    echo "Feedback submitted successfully! <a href='student_dashboard.php'>Submit another</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
