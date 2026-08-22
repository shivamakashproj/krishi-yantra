<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | Krishi Yantra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body>

<nav class="navbar">
  <div class="container flex justify-between align-center">
    <a href="dashboard.php" class="brand-logo"><i class="fa-solid fa-wheat-awn text-accent"></i> Krishi Yantra</a>
  </div>
</nav>

<div class="container flex justify-center mt-5">
<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT total_amount FROM rental WHERE rental_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if(!$row) {
    die("<div class='glass-card p-4 text-center mt-5'><h3>Invalid Rental ID</h3></div>");
}
?>

    <div class="glass-card p-4 text-center" style="max-width: 450px; width: 100%;">
        <?php if(!isset($_POST['pay'])): ?>
            <i class="fa-solid fa-wallet text-accent mb-2" style="font-size: 3rem;"></i>
            <h3>Payment Checkout</h3>
            <p class="mb-4">Complete your payment to finalize the rental.</p>
            
            <div class="p-4 mb-4" style="background: rgba(255,255,255,0.9); border-radius: 8px;">
                <span class="d-block text-dark">Amount to Pay</span>
                <span style="font-size: 2.5rem; font-weight: bold; color: var(--text-dark);">₹<?php echo $row['total_amount']; ?></span>
            </div>

            <form method="post">
                <button class="btn btn-accent w-100" style="padding: 15px; font-size: 1.1rem;" name="pay">Pay Securely Now <i class="fa-solid fa-lock"></i></button>
                <a href="dashboard.php" style="display:block; margin-top:15px; color:#555; text-decoration:none;">Cancel</a>
            </form>
        <?php else: ?>
            <div class="py-4">
                <i class="fa-solid fa-circle-check text-primary mb-3" style="font-size: 4rem;"></i>
                <h2 class="text-primary">Payment Successful!</h2>
                <p class="mt-2">Your transaction of ₹<?php echo $row['total_amount']; ?> was securely processed.</p>
                <a href="dashboard.php" class="btn btn-primary mt-4">Return to Dashboard</a>
                <?php
                if (!isset($payment_processed)) {
                    $conn->begin_transaction();
                    try {
                        $pay_stmt = $conn->prepare("INSERT INTO payment(rental_id, amount, status) VALUES (?, ?, 'Paid')");
                        $pay_stmt->bind_param("id", $id, $row['total_amount']);
                        $pay_stmt->execute();
                        $pay_stmt->close();
                        
                        $conn->commit();
                        $payment_processed = true;
                    } catch (Exception $e) {
                        $conn->rollback();
                        echo "<div class='alert alert-danger mt-3'>Transaction Failed: " . $e->getMessage() . "</div>";
                    }
                }
                ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
