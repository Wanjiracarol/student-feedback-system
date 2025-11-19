<?php
session_start();
require_once 'db_connect.php'; // Your database connection file

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $unit_id = $_POST['unit_id'] ?? null;
    $rating = $_POST['rating'] ?? null;
    $comments = $_POST['comments'] ?? null;

    if (!$unit_id || !$rating || !$comments) {
        echo "All fields are required!";
        exit;
    }

    // Insert feedback into database anonymously
    $stmt = $conn->prepare("INSERT INTO feedback (student_id, unit_id, rating, comments, created_at) VALUES (?, ?, ?, ?, NOW())");
    if ($stmt === false) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    $stmt->bind_param("iiis", $student_id, $unit_id, $rating, $comments);

    if ($stmt->execute()) {
        echo "<script>
                alert('Feedback submitted successfully!');
                window.location.href='student_dashboard.php';
              </script>";
    } else {
        echo "Error submitting feedback: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: student_dashboard.php");
    exit;
}
?>
