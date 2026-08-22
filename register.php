<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishi Yantra | Register</title>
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
        <i class="fa-solid fa-seedling text-accent" style="font-size: 3rem; margin-bottom:10px;"></i>
        <h2>Create Account</h2>
        <p class="mb-3">Join Krishi Yantra to rent farm equipment today.</p>

        <form method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input class="form-control" type="text" name="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input class="form-control" type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="password" name="password" placeholder="Password" required>
            </div>
            <button class="btn btn-accent w-100" name="register"><i class="fa-solid fa-user-plus"></i> Sign Up</button>
        </form>

        <div class="mt-3">
            <p>Already have an account? <a href="login.php" class="text-primary">Login here</a></p>
        </div>

        <?php
        if(isset($_POST['register'])){
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            
            if(!empty($name) && !empty($email) && !empty($password)){
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $hashed_password);
                
                if($stmt->execute()){
                    echo "<div class='alert alert-success mt-3'><i class='fa-solid fa-circle-check'></i> Registered Successfully! <a href='login.php'>Login</a></div>";
                } else {
                    echo "<div class='alert alert-danger mt-3'><i class='fa-solid fa-circle-exclamation'></i> Registration failed. Email might exist.</div>";
                }
                $stmt->close();
            } else {
                echo "<div class='alert alert-danger mt-3'>Please fill in all fields.</div>";
            }
        }
        ?>
    </div>
</div>
</body>
</html>
