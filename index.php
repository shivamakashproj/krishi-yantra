<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishi Yantra | Agricultural Equipment Rental</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
    <style>
        .hero { text-align: center; padding: 100px 20px; }
        .hero p { color: #f3f4f6; font-size: 1.2rem; max-width: 600px; margin: 0 auto 30px; text-shadow: 1px 1px 3px rgba(0,0,0,0.8); }
        .features { padding: 80px 20px; background: rgba(255,255,255,0.9); }
        .feature-box { text-align: center; padding: 20px; }
        .feature-box img { width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        footer { background: rgba(0,0,0,0.8); padding: 40px; text-align: center; color: white; }
    </style>
</head>
<body>

<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="index.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="view_equipment.php">Machinery</a></li>
      <li><a href="login.php" class="btn btn-outline">Login</a></li>
      <li><a href="register.php" class="btn btn-primary">Sign Up</a></li>
    </ul>
  </div>
</nav>

<div class="hero">
    <h1>Empowering the Indian Farmer</h1>
    <p>Affordable agriculture machinery rentals at your fingertips. Rent top-quality equipment or list your own to earn extra income and boost rural growth.</p>
    <div class="flex justify-center gap-2 mt-3">
        <a href="register.php" class="btn btn-accent"><i class="fa-solid fa-user-plus"></i> Get Started Now</a>
        <a href="view_equipment.php" class="btn btn-primary"><i class="fa-solid fa-tractor"></i> Browse Machinery</a>
    </div>
</div>

<div class="features" id="features">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Why Choose Krishi Yantra?</h2>
            <p>A digital platform tailored for the modern Indian agricultural ecosystem.</p>
        </div>
        <div class="grid grid-cols-3 mt-4">
            <div class="feature-box glass-card">
                <img src="uploads/Equipments.png" alt="EquipmentsS">
                <h4>Wide Range of Equipment</h4>
                <p>Find exactly what you need for your fields—tractors, rotavators, and more.</p>
            </div>
            <div class="feature-box glass-card">
                <img src="uploads/Farmer.png" alt="Field">
                <h4>Cost Effective Farming</h4>
                <p>Save capital by renting instead of buying. Rent out idle equipment.</p>
            </div>
            <div class="feature-box glass-card">
                <img src="uploads/family.png" alt="community">
                <h4>Community Trust</h4>
                <p>Connect directly with trusted farmers in your village or district safely.</p>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <h3 class="text-primary"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</h3>
        <p>&copy; <?php echo date('Y'); ?> Built for the Indian Farmer.</p>
    </div>
</footer>

</body>
</html>
