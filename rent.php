<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$equipment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM equipment WHERE equipment_id = ?");
$stmt->bind_param("i", $equipment_id);
$stmt->execute();
$eq = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$eq){
    die("Equipment Not Found");
}

$location = !empty($eq['location']) ? $eq['location'] : 'Location not specified';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Equipment | Krishi Yantra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>

<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="dashboard.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
    <ul class="nav-links">
      <li><a href="view_equipment.php" class="btn btn-outline">Back</a></li>
    </ul>
  </div>
</nav>

<div class="container flex justify-center mt-5">
    <div class="glass-card" style="max-width: 500px; width: 100%;">
        <?php if(!empty($eq['image_path']) && file_exists($eq['image_path'])): ?>
            <img src="<?php echo $eq['image_path']; ?>" style="width: 100%; height: 250px; object-fit: cover;" alt="Equipment">
        <?php endif; ?>
    
        <div class="p-4">
            <div class="text-center mb-3">
                <h3>Rent Machinery</h3>
                <p>Checking out <strong><?php echo $eq['name']; ?></strong></p>
                <span class="badge badge-loc"><i class="fa-solid fa-location-dot"></i> <?php echo $location; ?></span>
            </div>

            <div class="flex justify-between align-center p-3 mb-4" style="background: rgba(255,255,255,0.9); border-radius: 8px;">
                <strong>Rate Per Day:</strong>
                <span class="text-primary" style="font-size: 1.2rem; font-weight: bold;">₹<span id="ratePerDay"><?php echo $eq['rent_per_day']; ?></span></span>
            </div>

            <form method="post">
                <div class="form-group">
                    <label>Number of Days</label>
                    <input class="form-control" type="number" id="daysInput" name="days" placeholder="Enter days" min="1" required>
                </div>
                
                <div class="flex justify-between align-center p-3 mb-4" style="border: 2px dashed var(--primary); border-radius: 8px; background: rgba(255,255,255,0.8);">
                    <strong class="text-primary">Total Estimated Cost:</strong>
                    <span class="text-primary" style="font-size: 1.5rem; font-weight: bold;">₹<span id="totalDisplay">0</span></span>
                </div>

                <button class="btn btn-primary w-100" name="rent">Proceed to Payment <i class="fa-solid fa-arrow-right"></i></button>
            </form>

<?php
if(isset($_POST['rent'])){
    $days = intval($_POST['days']);
    $user = $_SESSION['user_id'];
    $total = $eq['rent_per_day'] * $days;

    $stmt = $conn->prepare("INSERT INTO rental(user_id, equipment_id, days, total_amount) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $user, $equipment_id, $days, $total);
    
    if($stmt->execute()) {
        $rental_id = $stmt->insert_id;
        echo "<script>window.location.href='payment.php?id=$rental_id';</script>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Failed to initiate rental.</div>";
    }
    $stmt->close();
}
?>
        </div>
    </div>
</div>

<script>
    document.getElementById('daysInput').addEventListener('input', function() {
        let days = parseInt(this.value) || 0;
        let rate = parseInt(document.getElementById('ratePerDay').innerText);
        let total = days * rate;
        document.getElementById('totalDisplay').innerText = total;
    });
</script>
<br><br>
</body>
</html>
