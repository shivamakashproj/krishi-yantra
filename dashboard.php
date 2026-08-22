<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Krishi Yantra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>

<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="dashboard.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
    <ul class="nav-links">
      <li><a href="logout.php" class="btn btn-outline" style="border-color: #dc2626; color: #dc2626;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
    <div class="dashboard-header">
        <h2>Welcome to Krishi Yantra <i class="fa-solid fa-seedling text-primary"></i></h2>
        <p>Rent premium machinery or list your own agricultural equipment with ease.</p>
    </div>

    <div class="grid grid-cols-4">
        <a href="profile.php" class="glass-card text-center p-4 text-dark" style="text-decoration:none;">
            <i class="fa-solid fa-user text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
            <h4>My Profile</h4>
            <p>View your rentals & listings</p>
        </a>
        
        <a href="add_equipment.php" class="glass-card text-center p-4 text-dark" style="text-decoration:none;">
            <i class="fa-solid fa-tractor text-accent" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
            <h4>Add Equipment</h4>
            <p>List a new machine for rent</p>
        </a>
        
        <a href="view_equipment.php" class="glass-card text-center p-4 text-dark" style="text-decoration:none;">
            <i class="fa-solid fa-list-ul text-primary" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
            <h4>View Equipment</h4>
            <p>Browse the rental registry</p>
        </a>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <a href="admin.php" class="glass-card text-center p-4" style="text-decoration:none; border: 2px solid #dc2626;">
            <i class="fa-solid fa-chart-pie" style="font-size: 2.5rem; margin-bottom: 15px; color: #dc2626;"></i>
            <h4 style="color: #dc2626;">Admin Panel</h4>
            <p>Manage the platform data</p>
        </a>
        <?php endif; ?>
    </div>
</div>

<br><br>
</body>
</html>
