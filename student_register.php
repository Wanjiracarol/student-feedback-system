<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; display:flex; justify-content:center; align-items:center; height:100vh;}
        .container { background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);}
        input { display:block; width:100%; padding:10px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc;}
        button { padding:10px; width:100%; background:#4CAF50; color:white; border:none; border-radius:5px; cursor:pointer;}
        button:hover { background:#45a049; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <form action="student_register_process.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="adm_no" placeholder="Admission Number" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="student_login.php">Login here</a></p>
    </div>
</body>
</html>
