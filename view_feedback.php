<?php
session_start();
require_once "db_connect.php"; // Make sure this file exists and works

// Get unit_id from URL
$unit_id = $_GET['unit_id'] ?? 0;

// Prepare statement to fetch feedback for this unit
$stmt = $conn->prepare("
    SELECT f.rating, f.comments, u.unit_name, l.name AS lecturer_name
    FROM feedback f
    JOIN units u ON f.unit_id = u.unit_id
    JOIN lecturers l ON u.lecturer_id = l.lecturer_id
    WHERE f.unit_id = ?
");
$stmt->bind_param("i", $unit_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Unit Feedback</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f5f5f5; }
        h2 { color: #333; }
        .feedback-card { background: white; padding: 15px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);}
        .rating { font-weight: bold; color: #ff9800; }
        a { text-decoration: none; color: #2196f3; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Feedback for Unit</h2>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="feedback-card">
            <p class="rating">⭐ <?= $row['rating'] ?></p>
            <p><?= htmlspecialchars($row['comments']) ?></p>

            <!-- Removed student name to keep feedback anonymous -->
            <small>Submitted anonymously</small>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No feedback has been submitted for this unit yet.</p>
<?php endif; ?>

<a href="admin_feedback.php">← Back to Admin Dashboard</a>

</body>
</html>
