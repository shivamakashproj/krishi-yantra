<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body><div class='container mt-5 text-center'><div class='glass-card p-4'><h3 class='text-danger'>Access Denied!</h3><a href='dashboard.php' class='btn btn-outline'>Back</a></div></div></body></html>";
    exit();
}

if(isset($_GET['delete_eq'])){
    $eq_id = intval($_GET['delete_eq']);
    
    $rentals = $conn->prepare("SELECT rental_id FROM rental WHERE equipment_id = ?");
    $rentals->bind_param("i", $eq_id);
    $rentals->execute();
    $res = $rentals->get_result();
    
    $stmt_del_pay = $conn->prepare("DELETE FROM payment WHERE rental_id = ?");
    while($r = $res->fetch_assoc()){
        $stmt_del_pay->bind_param("i", $r['rental_id']);
        $stmt_del_pay->execute();
    }
    $stmt_del_pay->close();
    $rentals->close();

    $stmt_del_rent = $conn->prepare("DELETE FROM rental WHERE equipment_id = ?");
    $stmt_del_rent->bind_param("i", $eq_id);
    $stmt_del_rent->execute();
    $stmt_del_rent->close();
    
    $stmt_del_eq = $conn->prepare("DELETE FROM equipment WHERE equipment_id = ?");
    $stmt_del_eq->bind_param("i", $eq_id);
    $stmt_del_eq->execute();
    $stmt_del_eq->close();
    
    echo "<script>alert('Equipment deleted.'); window.location.href='admin.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Krishi Yantra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>

<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="dashboard.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
    <div class="flex align-center gap-2">
      <span style="font-weight:bold; color:var(--primary);"><i class="fa-solid fa-shield-halved"></i> Admin Mode</span>
      <a href="dashboard.php" class="btn btn-outline" style="margin-left: 20px;">Exit Admin</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="glass-card p-4 mb-4">
        <h2 class="text-primary"><i class="fa-solid fa-chart-line"></i> Admin Control Panel</h2>
    </div>

    <div class="glass-card p-4 mb-4" style="overflow-x:auto;">
        <h4><i class="fa-solid fa-users text-primary"></i> Registered Users</h4>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            <?php
            $res = $conn->query("SELECT *, (SELECT COUNT(*) FROM rental WHERE rental.user_id = users.user_id) as total_rentals FROM users");
            while($row = $res->fetch_assoc()){
                $roleBadge = $row['role'] == 'admin' ? "<span class='badge' style='background:#fecaca; color:#991b1b;'>Admin</span>" : "<span class='badge' style='background:#e5e7eb; color:#374151;'>User</span>";
                echo "<tr>
                        <td>#{$row['user_id']}</td>
                        <td><strong>{$row['name']}</strong></td>
                        <td>{$row['email']} <span class='badge' style='background:#f3f4f6; color:black;'>Rentals: {$row['total_rentals']}</span></td>
                        <td>{$roleBadge}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <div class="glass-card p-4 mb-4" style="overflow-x:auto;">
        <h4><i class="fa-solid fa-tractor text-accent"></i> Listed Equipment</h4>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Rent/Day</th>
                <th>Owner ID</th>
                <th>Action</th>
            </tr>
            <?php
            $res = $conn->query("SELECT * FROM equipment");
            while($row = $res->fetch_assoc()){
                echo "<tr>
                        <td>#{$row['equipment_id']}</td>
                        <td><strong>{$row['name']}</strong></td>
                        <td><span class='badge badge-type'>{$row['type']}</span></td>
                        <td class='text-primary'><strong>₹{$row['rent_per_day']}</strong></td>
                        <td>UID-{$row['owner_id']}</td>
                        <td>
                            <a href='admin.php?delete_eq={$row['equipment_id']}' class='btn btn-danger' style='padding:5px 10px; font-size:0.8rem;' onclick='return confirm(\"Delete permanent?\");'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <div class="glass-card p-4 mb-4">
        <h4><i class="fa-solid fa-chart-pie text-primary"></i> Analytics (Group By Type)</h4>
        <div class="grid grid-cols-4 mt-2">
            <?php
            $res = $conn->query("SELECT type, COUNT(*) as count FROM equipment GROUP BY type");
            if($res && $res->num_rows > 0) {
                while($row = $res->fetch_assoc()){
                    echo "
                    <div style='background:rgba(255,255,255,0.8); padding:20px; border-radius:12px; text-align:center;'>
                        <h2 class='text-primary'>{$row['count']}</h2>
                        <span>{$row['type']}</span>
                    </div>";
                }
            } else {
                echo "<p>No analytics available.</p>";
            }
            ?>
        </div>
    </div>

</div>
<br><br>
</body>
</html>
