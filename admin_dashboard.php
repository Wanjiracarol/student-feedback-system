<?php
session_start();

// Simple access check
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Student Feedback System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        .header { background: #007BFF; color: #fff; padding: 20px; text-align: center; box-shadow: 0 3px 10px rgba(0,0,0,0.1); position: relative; }
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 8px 15px;
            background: #f44336;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
        }
        .logout-btn:hover { background: #d32f2f; }
        .container { max-width: 800px; margin: 30px auto; padding: 0 20px; text-align: center; }
        .action-btn { display: inline-block; padding: 10px 20px; margin: 10px; background: #007BFF; color: #fff; text-decoration: none; border-radius: 5px; transition: background 0.2s; }
        .action-btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="header">
    <h1>Welcome, Admin 👋</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <h3>What would you like to do?</h3>

    <a href="admin_feedback.php" class="action-btn">View All Feedback</a>
    <!-- Add more admin action buttons here if needed -->
</div>

</body>
</html>
