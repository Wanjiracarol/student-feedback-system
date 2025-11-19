<?php
session_start();
require_once "db_connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Login</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', sans-serif;
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(270deg, #6a11cb, #2575fc, #00f260, #ff6a00);
        background-size: 800% 800%;
        animation: gradientAnimation 15s ease infinite;
    }

    @keyframes gradientAnimation {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .login-box {
        background: rgba(255,255,255,0.95);
        padding: 40px 30px;
        border-radius: 12px;
        width: 380px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        text-align: center;
        transition: transform 0.3s;
    }
    .login-box:hover { transform: translateY(-5px); }
    h2 {
        margin-bottom: 25px;
        color: #2575fc;
    }
    .login-box input {
        width: 90%;
        padding: 12px 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        font-size: 16px;
        transition: border 0.3s;
    }
    .login-box input:focus { border-color: #2575fc; }
    .login-box button {
        width: 95%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #2575fc;
        color: #fff;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .login-box button:hover { background: #1a5cd6; }
    .login-box .link {
        display: block;
        margin-top: 15px;
        color: #555;
        text-decoration: none;
        font-size: 14px;
    }
    .login-box .link:hover { color: #2575fc; }
</style>
</head>
<body>
<div class="login-box">
    <h2>Student Login</h2>
    <form action="student_login_process.php" method="POST">
        <input type="text" name="adm_no" placeholder="Admission Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <a class="link" href="student_register.php">Don't have an account? Register</a>
</div>
</body>
</html>
