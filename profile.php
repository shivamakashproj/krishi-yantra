<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$user_id = intval($_SESSION['user_id']);
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Krishi Yantra</title>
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
    <div class="glass-card p-4 mb-4 flex align-center justify-between" style="flex-wrap: wrap;">
        <div class="flex align-center gap-2">
            <div style="width:70px; height:70px; background:var(--primary); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:2rem;">
                <i class="fa-solid fa-user"></i>
            </div>
            <div>
                <h2><?php echo $user_info['name']; ?></h2>
                <p><i class="fa-solid fa-envelope"></i> <?php echo $user_info['email']; ?></p>
            </div>
        </div>
        <div style="background: rgba(255,255,255,0.8); padding: 10px 20px; border-radius: 8px; font-weight: bold;">
            UID: #<?php echo $user_id; ?>
        </div>
    </div>

    <div class="grid grid-cols-2">
        <div class="glass-card p-4">
            <h4 class="mb-3" style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 10px;">
                <i class="fa-solid fa-clock-rotate-left text-accent"></i> My Rental History
            </h4>
            <div style="overflow-x:auto;">
                <table>
                    <tr>
                        <th>Item</th>
                        <th>Days</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                    <?php
                    $stmt_rentals = $conn->prepare("SELECT r.rental_id, r.days, r.total_amount, e.name, p.status 
                                             FROM rental r 
                                             JOIN equipment e ON r.equipment_id = e.equipment_id 
                                             LEFT JOIN payment p ON r.rental_id = p.rental_id 
                                             WHERE r.user_id = ? ORDER BY r.rental_id DESC");
                    $stmt_rentals->bind_param("i", $user_id);
                    $stmt_rentals->execute();
                    $rentals = $stmt_rentals->get_result();
                    
                    if($rentals->num_rows > 0){
                        while($row = $rentals->fetch_assoc()){
                            $status = !empty($row['status']) ? $row['status'] : 'Pending';
                            $badge = $status == 'Paid' ? "<span class='badge' style='background:#dcfce7; color:#166534;'>Paid</span>" : "<span class='badge' style='background:#fef3c7; color:#92400e;'>{$status}</span>";
                            
                            echo "<tr>
                                    <td><strong>{$row['name']}</strong></td>
                                    <td>{$row['days']} days</td>
                                    <td class='text-primary'><strong>₹{$row['total_amount']}</strong></td>
                                    <td>{$badge}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>No rentals found.</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>

        <div class="glass-card p-4">
            <div class="flex justify-between align-center mb-3" style="border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 10px;">
                <h4><i class="fa-solid fa-tractor text-primary"></i> My Listings</h4>
                <a href="add_equipment.php" class="btn btn-primary" style="padding: 6px 12px; font-size:0.9rem;">Add New</a>
            </div>
            
            <ul style="list-style:none;">
            <?php
            $stmt_eq = $conn->prepare("SELECT * FROM equipment WHERE owner_id = ? ORDER BY equipment_id DESC");
            $stmt_eq->bind_param("i", $user_id);
            $stmt_eq->execute();
            $my_eq = $stmt_eq->get_result();
            
            if($my_eq->num_rows > 0){
                while($row = $my_eq->fetch_assoc()){
                    echo "<li class='flex justify-between align-center py-1' style='border-bottom:1px solid rgba(0,0,0,0.05);'>
                            <div>
                                <strong>{$row['name']}</strong><br>
                                <span class='badge badge-type' style='font-size:0.7rem;'>{$row['type']}</span>
                            </div>
                            <span class='text-primary' style='font-weight:bold; font-size:1.2rem;'>₹{$row['rent_per_day']}<span style='font-size:0.8rem;color:#555;'>/day</span></span>
                          </li>";
                }
            } else {
                echo "<li class='text-center mt-3'>You haven't listed any equipment yet.</li>";
            }
            ?>
            </ul>
        </div>
    </div>
</div>
<br><br>
</body>
</html>
