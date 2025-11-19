<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch all units with their lecturer
$sql = "SELECT u.unit_id, u.unit_name, l.name AS lecturer
        FROM units u
        JOIN lecturers l ON u.lecturer_id = l.lecturer_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f4f6f8; margin: 0; }
        .header { background: #0097e6; color: #fff; padding: 20px; text-align: center; box-shadow: 0 3px 10px rgba(0,0,0,0.1); position: relative; }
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
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .unit-card { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 3px 15px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .unit-card:hover { transform: translateY(-5px); }
        .unit-name { font-weight: 700; font-size: 20px; color: #333; }
        .lecturer { font-size: 14px; color: #555; margin-bottom: 15px; }
        .feedback-btn { display: inline-block; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 500; color: #fff; background: #0097e6; transition: background 0.2s; }
        .feedback-btn:hover { background: #007bb5; }
        .feedback-btn.disabled { background: #ccc; pointer-events: none; cursor: default; }
    </style>
</head>
<body>

<div class="header">
    <h1>Welcome, Student!</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <?php while($row = $result->fetch_assoc()): ?>
        <?php
        $unit_id = $row['unit_id'];
        $check = "SELECT * FROM feedback WHERE student_id = ? AND unit_id = ?";
        $stmt = $conn->prepare($check);
        $stmt->bind_param("ii", $student_id, $unit_id);
        $stmt->execute();
        $res_check = $stmt->get_result();
        $submitted = ($res_check->num_rows > 0);
        ?>
        <div class="unit-card">
            <div class="unit-name"><?= htmlspecialchars($row['unit_name']); ?></div>
            <div class="lecturer">Lecturer: <?= htmlspecialchars($row['lecturer']); ?></div>
            <?php if ($submitted): ?>
                <a class="feedback-btn disabled">Feedback Submitted</a>
            <?php else: ?>
                <a class="feedback-btn" href="feedback.php?unit_id=<?= $row['unit_id']; ?>">Give Feedback</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
