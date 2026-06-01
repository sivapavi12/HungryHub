<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    die("❌ Invalid Order ID");
}

/* FETCH ORDER */
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("❌ Order not found");
}

$status = strtolower(trim($order['status'] ?? 'order placed'));

$statusMap = [
    "order placed" => 25,
    "preparing food" => 50,
    "out for delivery" => 75,
    "delivered" => 100
];

$progress = $statusMap[$status] ?? 0;
?>

<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Track Order</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0b1b3a,#102a5f);
    font-family: Cambria, serif;
    color: white;
}

.container{
    max-width: 650px;
    margin-top: 40px;
}

.card{
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    background: white;
    color: black;
}

.progress{
    height: 25px;
    border-radius: 20px;
    overflow: hidden;
}

.progress-bar{
    font-weight: bold;
}

.step{
    padding: 12px;
    margin-bottom: 10px;
    background: #f1f1f1;
    border-radius: 10px;
    opacity: 0.5;
    transition: 0.3s;
    font-weight: bold;
}

.step span{
    margin-right: 8px;
}

.active{
    background: #d1e7dd;
    opacity: 1;
    border-left: 5px solid #198754;
}

.status{
    text-align: center;
    font-weight: bold;
    margin-top: 15px;
}
</style>

</head>

<script>
function updateStatus() {
    fetch("auto_status.php")
        .then(res => res.text())
        .then(data => {
            console.log(data); // shows "Auto status updated successfully"
        });
}

/* run every 5 seconds */
setInterval(updateStatus, 5000);

/* also run immediately */
updateStatus();

/* keep your page refresh (optional) */
setTimeout(() => {
    location.reload();
}, 8000);
</script>
<script>
function runAutoStatus() {
    fetch("auto_status.php");
}

setInterval(runAutoStatus, 5000); // run every 5 sec
</script>
<body>

<div class="container">
<div class="card">

<h3 class="text-center mb-3">🚚 Live Order Tracking</h3>

<p class="text-center">
    <b>Order ID:</b> #<?= $order_id ?><br>
    <b>Total:</b> ₹<?= $order['total'] ?>
</p>

<!-- PROGRESS BAR -->
<div class="progress mb-3">
    <div class="progress-bar bg-success" style="width: <?= $progress ?>%;">
        <?= $progress ?>%
    </div>
</div>

<!-- STEPS -->
<div class="step <?= ($progress >= 25) ? 'active' : '' ?>">
    🛒 Order Placed
</div>

<div class="step <?= ($progress >= 50) ? 'active' : '' ?>">
    👨‍🍳 Preparing Food
</div>

<div class="step <?= ($progress >= 75) ? 'active' : '' ?>">
    🛵 Out for Delivery
</div>

<div class="step <?= ($progress >= 100) ? 'active' : '' ?>">
    🎉 Delivered
</div>

<div class="status">
    Current Status: <?= htmlspecialchars($status) ?>
</div>

<a href="orders.php" class="btn btn-secondary w-100 mt-3">
    ⬅ Back
</a>

</div>
</div>

<script>
setTimeout(() => {
    location.reload();
}, 8000);
</script>

</body>
</html>