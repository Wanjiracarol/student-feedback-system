<?php
session_start();
require_once "db_connect.php"; // your database connection

// Fetch units with lecturer info and feedback stats
$query = "
    SELECT u.unit_id, u.unit_name, l.name AS lecturer_name, 
           IFNULL(AVG(f.rating), 0) AS avg_rating, COUNT(f.id) AS total_reviews
    FROM units u
    JOIN lecturers l ON u.lecturer_id = l.lecturer_id
    LEFT JOIN feedback f ON u.unit_id = f.unit_id
    GROUP BY u.unit_id
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Student Feedback</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 30px; }
        h1 { text-align: center; color: #333; }
        .card-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); width: 250px; }
        .card h3 { margin-top: 0; color: #2196f3; }
        .card p { margin: 5px 0; }
        .btn { display: inline-block; padding: 8px 12px; background-color: #4CAF50; color: white; border-radius: 5px; text-decoration: none; }
        .btn:hover { background-color: #45a049; }
    </style>
</head>
<body>
<h1>Admin Dashboard - Student Feedback</h1>
<div class="card-container">
<?php
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $unit_id = $row['unit_id'];
        echo '<div class="card">';
        echo '<h3>' . htmlspecialchars($row['lecturer_name']) . '</h3>';
        echo '<p>Unit: ' . htmlspecialchars($row['unit_name']) . '</p>';
        echo '<p>⭐ Average Rating: ' . number_format($row['avg_rating'], 1) . '</p>';
        echo '<p>📝 Total Reviews: ' . $row['total_reviews'] . '</p>';
        echo '<a class="btn" href="view_feedback.php?unit_id=' . $unit_id . '">View All Feedback</a>';
        echo '</div>';
    }
} else {
    echo '<p>No units or feedback found.</p>';
}
?>
</div>
</body>
</html>
