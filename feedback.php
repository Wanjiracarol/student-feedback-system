<?php
session_start();
require_once "db_connect.php"; // DB connection

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get unit ID from URL
if (!isset($_GET['unit_id'])) {
    echo "No unit selected.";
    exit();
}

$unit_id = $_GET['unit_id'];

// Get unit name and lecturer for display at top
$sql = "SELECT u.unit_name, l.name AS lecturer 
        FROM units u 
        JOIN lecturers l ON u.lecturer_id = l.lecturer_id 
        WHERE u.unit_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $unit_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Unit not found.";
    exit();
}

$unit = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'] ?? '';
    $comments = $_POST['comments'] ?? '';

    $insert = "INSERT INTO feedback (student_id, unit_id, rating, comments, created_at) 
               VALUES (?, ?, ?, ?, NOW())";
    $stmt2 = $conn->prepare($insert);
    $stmt2->bind_param("iiss", $student_id, $unit_id, $rating, $comments);
    if ($stmt2->execute()) {
        $success = "Feedback submitted successfully!";
    } else {
        $error = "Error: " . $stmt2->error;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Feedback - <?= htmlspecialchars($unit['unit_name']); ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; padding: 0; margin: 0; }
        .container { max-width: 500px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);}
        h2 { color: #0097e6; text-align: center; }
        p.unit { font-weight: bold; text-align: center; margin-bottom: 20px; }
        label { display: block; margin-top: 15px; }
        select, textarea { width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
        button { background-color: #0097e6; color: #fff; border: none; padding: 12px 20px; border-radius
