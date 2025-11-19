<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', 'open', 'feedback_system');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch only the feedback for this student
$student_id = $_SESSION['student_id'];
$sql = "SELECT * FROM feedback WHERE student_id = '$student_id' ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Submitted Feedback</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        h2 { text-align: center; }
        table { border-collapse: collapse; width: 80%; margin: auto; background: white; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .logout { text-align: center; margin-top: 15px; }
        .logout a { text-decoration: none; font-weight: bold; color: #5a67d8; }
    </style>
</head>
<body>
    <h2>My Submitted Feedback</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Course</th>
                <th>Lecturer</th>
                <th>Rating</th>
                <th>Comments</th>
                <th>Date Submitted</th>
