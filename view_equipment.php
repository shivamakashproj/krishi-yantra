<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment | Krishi Yantra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>

<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="dashboard.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
    <ul class="nav-links">
      <li><a href="dashboard.php" class="btn btn-outline">Back</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
    <div class="glass-card p-4 flex justify-between align-center mb-4">
        <h3 class="text-primary"><i class="fa-solid fa-list"></i> Available Equipment</h3>
        <a href="add_equipment.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> List New</a>
    </div>

    <div class="grid grid-cols-3">
        <?php
        $res = $conn->query("SELECT * FROM equipment");
        if($res->num_rows > 0) {
            while($row = $res->fetch_assoc()){
                $type = strtolower($row['type']);
                $icon = "fa-tractor";
                if(strpos($type, 'harvester') !== false) $icon = "fa-truck-field";
                if(strpos($type, 'pump') !== false) $icon = "fa-droplet";
                
                $img_markup = "";
                if(!empty($row['image_path']) && file_exists($row['image_path'])){
                    $img_markup = "<img src='{$row['image_path']}' class='equipment-img' alt='Equipment'>";
                } else {
                    $img_markup = "<div class='equipment-img flex align-center justify-center' style='background:rgba(255,255,255,0.5);'>
                        <i class='fa-solid {$icon}' style='font-size:4rem; color:var(--primary); opacity:0.5;'></i>
                    </div>";
                }
                
                $location = !empty($row['location']) ? $row['location'] : 'N/A';
                $phone = !empty($row['phone']) ? $row['phone'] : 'N/A';
                
                echo "
                <div class='glass-card flex-col'>
                    {$img_markup}
                    <div class='equipment-details flex-col' style='flex-grow:1; justify-content:space-between;'>
                        <div>
                            <h4>{$row['name']}</h4>
                            <p class='mb-1'><span class='badge badge-type'>{$row['type']}</span></p>
                            <p class='mb-1 text-dark'><strong>Location:</strong> {$location}</p>
                            <p class='mb-2 text-dark'><strong>Phone:</strong> {$phone}</p>
                        </div>
                        <div class='flex justify-between align-center mt-3 pt-3' style='border-top:1px solid rgba(0,0,0,0.1);'>
                            <div style='font-size: 1.4rem; font-weight: bold; color: var(--primary);'>₹{$row['rent_per_day']}<span style='font-size:0.9rem; color:#555;'>/day</span></div>
                            <a class='btn btn-primary' href='rent.php?id={$row['equipment_id']}'>Rent Now</a>
                        </div>
                    </div>
                </div>";
            }
        } else {
            echo "<div class='glass-card p-5 text-center' style='grid-column: 1 / -1;'>
                    <i class='fa-solid fa-box-open text-primary' style='font-size:3rem;'></i>
                    <h3 class='mt-2'>No equipment available.</h3>
                  </div>";
        }
        ?>
    </div>
</div>
<br><br>
</body>
</html>
