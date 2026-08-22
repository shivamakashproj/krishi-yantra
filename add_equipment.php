<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Equipment | Krishi Yantra</title>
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

<div class="container flex justify-center mt-5">
    <div class="glass-card p-4" style="max-width: 600px; width: 100%;">
        <div class="text-center mb-4">
            <i class="fa-solid fa-tractor text-accent" style="font-size: 3rem;"></i>
            <h2>Add Equipment</h2>
            <p>List your machinery for others to rent.</p>
        </div>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Equipment Name</label>
                <input class="form-control" type="text" name="name" placeholder="E.g., Mahindra Tractor" required>
            </div>
            
            <div class="form-group">
                <label>Equipment Type</label>
                <input class="form-control" type="text" name="type" placeholder="E.g., Tractor, Harvester" required>
            </div>

            <div class="form-group">
                <label>Location / Village</label>
                <input class="form-control" type="text" name="location" placeholder="E.g., Rural District" required>
            </div>

            <div class="form-group">
                <label>Contact Phone</label>
                <input class="form-control" type="text" name="phone" placeholder="+91 9876543210" required>
            </div>

            <div class="form-group">
                <label>Rent Per Day (₹)</label>
                <input class="form-control" type="number" name="rent" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label>Equipment Photo (Optional)</label>
                <input type="file" class="form-control" name="equipment_image" accept="image/*">
            </div>

            <button class="btn btn-primary w-100 mt-2" name="submit"><i class="fa-solid fa-plus"></i> Add Equipment</button>
        </form>

        <?php
        if(isset($_POST['submit'])){
            $name = $_POST['name'];
            $type = $_POST['type'];
            $rent = $_POST['rent'];
            $location = $_POST['location'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $owner_id = $_SESSION['user_id'];
            
            $image_path = NULL;
            if(isset($_FILES['equipment_image']) && $_FILES['equipment_image']['error'] == 0){
                if (!file_exists('uploads')) {
                    mkdir('uploads', 0777, true);
                }
                $target_dir = "uploads/";
                $filename = time() . "_" . basename($_FILES["equipment_image"]["name"]);
                $target_file = $target_dir . $filename;
                if(move_uploaded_file($_FILES["equipment_image"]["tmp_name"], $target_file)){
                    $image_path = $target_file;
                }
            }

            $stmt = $conn->prepare("INSERT INTO equipment(name,type,rent_per_day,owner_id,image_path,location,phone) VALUES(?,?,?,?,?,?,?)");
            $stmt->bind_param("ssdisss", $name, $type, $rent, $owner_id, $image_path, $location, $phone);
            
            if ($stmt->execute()) {
                echo "<div class='alert alert-success mt-4'><i class='fa-solid fa-check'></i> Added Successfully!</div>";
            } else {
                echo "<div class='alert alert-danger mt-4'>Error adding equipment.</div>";
            }
            $stmt->close();
        }
        ?>
    </div>
</div>
<br><br>
</body>
</html>
