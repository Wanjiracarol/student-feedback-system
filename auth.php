<?php
session_start();
include 'db.php';

$message = "";

// REGISTER PROCESS
if (isset($_POST['register'])) {
    $adm = $_POST['adm'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, password) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssss", $adm, $name, $email, $password);
        if ($stmt->execute()) {
            $message = "Registration successful! You can now login.";
        } else {
            $message = "Registration failed: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Prepare failed: " . $conn->error;
    }
}

// LOGIN PROCESS
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT student_id, name, email, password FROM students WHERE email=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $name, $email, $hashed);
            $stmt->fetch();
            if (password_verify($password, $hashed)) {
                $_SESSION['student_id'] = $id;
                $_SESSION['name'] = $name;
                header("Location: student_dashboard.php");
                exit();
            } else {
                $message = "Invalid password!";
            }
        } else {
            $message = "No account found!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login & Registration</title>
</head>
<body>
    <h2>Student Portal</h2>

    <p style="color:red;"><?php echo $message; ?></p>

    <h3>Login</h3>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>

    <hr>

    <h3>Register</h3>
    <form method="POST">
        <input type="text" name="adm" placeholder="Admission Number" required><br><br>
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>

</body>
</html>
