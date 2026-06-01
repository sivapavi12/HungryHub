<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Validate order ID
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    die("Invalid Order ID");
}

// Fetch order details
$stmt = $conn->prepare("
    SELECT *
    FROM orders
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die("Order not found");
}

/* =========================
   FIXED STATUS LOGIC
   ========================= */

$status = strtolower(trim($order['status']));

$steps = [
    "order placed" => 1,
    "preparing food" => 2,
    "out for delivery" => 3,
    "delivered" => 4
];

$currentStep = $steps[$status] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Order</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family: Cambria, serif;
}

.track-box{
    max-width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.step{
    padding:14px;
    margin:12px 0;
    border-left:5px solid #ccc;
    background:#f8f8f8;
    border-radius:8px;
    transition:0.3s;
    font-size:17px;
}

.active{
    border-left:5px solid #28a745;
    background:#eaffea;
    font-weight:bold;
    color:#155724;
}

.completed{
    border-left:5px solid #198754;
    background:#d4edda;
}

.order-info{
    margin-bottom:20px;
}

.delivery-box{
    background:#f8f9fa;
    padding:15px;
    border-radius:10px;
    margin-top:20px;
    border:1px solid #ddd;
}
</style>
</head>

<body>

<div class="container">

<div class="track-box">

<h3 class="text-center mb-4">
🚚 Track Your Order
</h3>

<div class="order-info">

<p><strong>Order ID:</strong> #<?= htmlspecialchars($order_id) ?></p>

<p><strong>Total Amount:</strong> ₹<?= number_format($order['total'], 2) ?></p>

<p><strong>Payment Status:</strong> <?= htmlspecialchars($order['payment_status']) ?></p>

</div>

<!-- STEP TRACKING -->

<div class="step <?= ($currentStep >= 1) ? 'active completed' : '' ?>">
📦 Order Placed
</div>

<div class="step <?= ($currentStep >= 2) ? 'active completed' : '' ?>">
👨‍🍳 Preparing Food
</div>

<div class="step <?= ($currentStep >= 3) ? 'active completed' : '' ?>">
🚚 Out for Delivery
</div>

<div class="step <?= ($currentStep >= 4) ? 'active completed' : '' ?>">
🏁 Delivered
</div>

<!-- DELIVERY PARTNER -->
<?php if (!empty($order['delivery_boy_name']) && !empty($order['delivery_boy_phone'])): ?>

<div class="delivery-box">

<h5>🚴 Delivery Partner</h5>

<p>
<strong>Name:</strong>
<?= htmlspecialchars($order['delivery_boy_name']) ?>
</p>

<p>
<strong>Phone:</strong>
<a href="tel:<?= htmlspecialchars($order['delivery_boy_phone']) ?>">
<?= htmlspecialchars($order['delivery_boy_phone']) ?>
</a>
</p>

</div>

<?php endif; ?>

<!-- BACK BUTTON -->
<a href="orders.php" class="btn btn-secondary w-100 mt-3">
⬅ Back to My Orders
</a>

</div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>