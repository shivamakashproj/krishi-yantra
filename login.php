<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishi Yantra | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>
<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="index.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
  </div>
</nav>

<div class="auth-wrapper">
    <div class="glass-card auth-card p-4 text-center">
        <i class="fa-solid fa-leaf text-primary" style="font-size: 3rem; margin-bottom:10px;"></i>
        <h2>Welcome Back!</h2>
        <p class="mb-3">Login to your Krishi Yantra account.</p>

        <form method="post">
            <div class="form-group">
                <label>Email Address</label>
                <input class="form-control" type="email" name="email" placeholder="Enter Email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="password" name="password" placeholder="Enter Password" required>
            </div>
            <button class="btn btn-primary w-100" name="login"><i class="fa-solid fa-arrow-right-to-bracket"></i> Login</button>
        </form>

        <div class="mt-3">
            <p>Don't have an account? <a href="register.php" class="text-primary">Register here</a></p>
        </div>

        <?php
        if(isset($_POST['login'])){
            $email = trim($_POST['email']);
            $pass = $_POST['password'];

            $stmt = $conn->prepare("SELECT user_id, password, role FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){
                $user = $result->fetch_assoc();
                if(password_verify($pass, $user['password']) || $pass === $user['password']){
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['role'] = $user['role'];
                    
                    if($pass === $user['password']) {
                        $new_hash = password_hash($pass, PASSWORD_DEFAULT);
                        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                        $update_stmt->bind_param("si", $new_hash, $user['user_id']);
                        $update_stmt->execute();
                    }
                    
                    header("Location: dashboard.php");
                    exit();
                } else {
                    echo "<div class='alert alert-danger mt-3'><i class='fa-solid fa-circle-exclamation'></i> Invalid credentials!</div>";
                }
            } else {
                echo "<div class='alert alert-danger mt-3'><i class='fa-solid fa-circle-exclamation'></i> Invalid credentials!</div>";
            }
            $stmt->close();
        }
        ?>
    </div>
</div>
</body>
</html>
