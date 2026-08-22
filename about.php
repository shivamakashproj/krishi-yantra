<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Krishi Yantra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">

    <style>
        .about-section {
            padding: 60px 20px;
            background: rgba(255, 252, 242, 0.95);
            border-radius: 16px;
            margin-top: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .about-content p {
            font-size: 1.15rem;
            color: #4a3320;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .highlight {
            color: var(--primary);
            font-weight: bold;
        }
    </style>
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="container flex justify-between align-center">

        <a href="index.php" class="brand-logo">
            <i class="fa-solid fa-wheat-awn text-accent"></i>
            Krishi Yantra
        </a>

        <ul class="nav-links">
            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="about.php" class="text-primary">About Us</a>
            </li>

            <?php if(isset($_SESSION['user_id'])): ?>
                <li>
                    <a href="dashboard.php" class="btn btn-primary">
                        Dashboard
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="login.php" class="btn btn-outline">
                        Login
                    </a>
                </li>
            <?php endif; ?>
        </ul>

    </div>
</nav>


<!-- About Section -->
<div class="container">

    <div class="about-section glass-card">

        <div class="text-center mb-5">

            <h1 class="text-primary" style="text-shadow: none;">
                Our Story - Krishi Yantra
            </h1>

            <p style="font-size: 1.3rem; color: var(--accent); font-weight: 600;">
                A true companion for farmers, creating a better path to progress.
            </p>

        </div>


        <div class="grid grid-cols-2 gap-3 align-center">

            <!-- Farmer Image -->
            <div>
                <img 
                    src="uploads/about.png" 
                    alt="Indian Farmer"
                    style="
                        width: 100%;
                        border-radius: 12px;
                        border: 4px solid var(--accent);
                        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    "
                >
            </div>


            <!-- About Content -->
            <div class="about-content">

                <h3>Our Mission</h3>

                <p>
                    India is a country where agriculture plays a major role in the lives
                    of millions of people. However, many small and marginal farmers
                    cannot afford expensive agricultural machines such as tractors,
                    harvesters, and other modern farming equipment.
                    <span class="highlight">Krishi Yantra</span>
                    aims to provide a simple and affordable solution to this problem.
                </p>


                <h3>How Does It Work?</h3>

                <p>
                    Krishi Yantra is a digital platform where
                    <strong>machine owners</strong> can list their unused agricultural
                    machines for rent. On the other hand,
                    <strong>farmers in need</strong> can easily find and book
                    machines available in their village or nearby areas at affordable
                    rental prices.
                </p>


                <!-- Features -->
                <ul style="
                    list-style-type: none;
                    padding-left: 0;
                    margin-top: 20px;
                ">

                    <li style="
                        margin-bottom: 10px;
                        font-size: 1.1rem;
                    ">
                        <i class="fa-solid fa-check text-accent me-2"></i>
                        <strong>Affordable Farming:</strong>
                        Access modern farming equipment without purchasing expensive machines.
                    </li>


                    <li style="
                        margin-bottom: 10px;
                        font-size: 1.1rem;
                    ">
                        <i class="fa-solid fa-check text-accent me-2"></i>
                        <strong>Additional Income:</strong>
                        Earn extra income by renting out your agricultural machines.
                    </li>


                    <li style="
                        margin-bottom: 10px;
                        font-size: 1.1rem;
                    ">
                        <i class="fa-solid fa-check text-accent me-2"></i>
                        <strong>Local Network:</strong>
                        Connect with farmers and machine owners within your district and community.
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>


<!-- Footer -->
<footer style="
    background: rgba(45, 19, 5, 0.9);
    padding: 40px;
    text-align: center;
    color: white;
    margin-top: auto;
">

    <div class="container">

        <h3 class="text-accent">
            <i class="fa-solid fa-wheat-awn text-accent"></i>
            Krishi Yantra
        </h3>

        <p>
            &copy; <?php echo date('Y'); ?>
            Built proudly for the Indian Farmer.
        </p>

    </div>

</footer>

</body>
</html>