<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "open", "feedback_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['student_id']; // store internally, not shown to admin
    $lecturer = $_POST['lecturer'];
    $unit = $_POST['unit'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];

    $stmt = $conn->prepare("INSERT INTO feedback (student_id, lecturer, unit, rating, comments) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $student_id, $lecturer, $unit, $rating, $comments);

    if ($stmt->execute()) {
        echo "Feedback submitted successfully! <a href='student_feedback.php'>Submit another</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback</title>
</head>
<body>
<h2>Submit Feedback (Anonymous)</h2>

<form method="POST" action="">
    <label>Unit:</label>
    <select name="unit" required>
        <option value="">Select Unit</option>
        <option value="Advanced Software Engineering">Advanced Software Engineering</option>
        <option value="Research Project">Research Project</option>
        <option value="Advanced Database Systems">Advanced Database Systems</option>
        <option value="Computer System Security">Computer System Security</option>
        <option value="Parallel Systems">Parallel Systems</option>
        <option value="Transaction Processing and Distributed Systems">Transaction Processing and Distributed Systems</option>
    </select><br><br>

    <label>Lecturer:</label>
    <select name="lecturer" required>
        <option value="">Select Lecturer</option>
        <option value="Stephen Ngure">Stephen Ngure</option>
        <option value="Jane Masaa">Jane Masaa</option>
        <option value="Dr Charles Njogu">Dr Charles Njogu</option>
    </select><br><br>

    <label>Rating (1-5):</label>
    <input type="number" name="rating" min="1" max="5" required><br><br>

    <label>Comments:</label><br>
    <textarea name="comments" rows="4" cols="50" placeholder="Your comments..." required></textarea><br><br>

    <button type="submit">Submit Feedback</button>
</form>

<a href="student_logout.php">Logout</a>

</body>
</html>
