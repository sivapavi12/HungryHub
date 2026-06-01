<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH ORDERS */
$stmt = $conn->prepare("
    SELECT * FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!doctype html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8f9fa;
    font-family:Cambria;
}

.card{
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.12);
    margin-bottom:20px;
    padding:15px;
}

.item-box{
    background:#f1f3f5;
    padding:8px;
    border-radius:8px;
    margin-bottom:6px;
}

.badge{
    font-size:13px;
}

.btn-small{
    width:100%;
    margin-top:5px;
}
</style>
</head>

<body>

<div class="container mt-4">

<h2 class="text-center mb-4">📦 My Orders</h2>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success text-center">
    ✅ Order placed successfully!
</div>
<?php endif; ?>

<?php if($result->num_rows == 0): ?>

<div class="alert alert-warning text-center">
    No orders yet 😢
</div>

<?php else: ?>

<div class="row">

<?php while($row = $result->fetch_assoc()): ?>

<?php
$status = strtolower(trim($row['status']));

$color = match($status) {
    "order placed" => "secondary",
    "preparing food" => "warning",
    "out for delivery" => "primary",
    "delivered" => "success",
    default => "secondary"
};

$total = $row['total'] ?? 0;
$discount = $row['discount'] ?? 0;
$final_total = $row['final_total'] ?? ($total - $discount);

/* PAYMENT STATUS */
$pay_status = strtolower($row['payment_status'] ?? 'pending');
$method = strtoupper($row['payment_method'] ?? '');
?>

<div class="col-md-4">

<div class="card">

<h5>Order #<?= $row['id'] ?></h5>

<p>💰 Total: <b>₹<?= number_format($total, 2) ?></b></p>

<p>🎁 Discount: <b>- ₹<?= number_format($discount, 2) ?></b></p>

<p>💳 Payable: <b>₹<?= number_format($final_total, 2) ?></b></p>

<p>
📌 Status:
<span class="badge bg-<?= $color ?>">
    <?= ucfirst($status) ?>
</span>
</p>

<p>
💳 Payment:
<b><?= strtoupper($row['payment_method']) ?></b>
<?php if($pay_status == 'paid'): ?>
    <span class="badge bg-success">PAID</span>
<?php else: ?>
    <span class="badge bg-warning text-dark">PENDING</span>
<?php endif; ?>
</p>

<hr>

<h6>🍔 Ordered Items</h6>

<?php
$order_id = $row['id'];

$stmt2 = $conn->prepare("
    SELECT food_name, price, quantity
    FROM order_items
    WHERE order_id = ?
");

$stmt2->bind_param("i", $order_id);
$stmt2->execute();
$items = $stmt2->get_result();

while($item = $items->fetch_assoc()):
?>
<div class="item-box">
    <?= htmlspecialchars($item['food_name']) ?>
    <br>
    <small><?= $item['quantity'] ?> × ₹<?= $item['price'] ?></small>
</div>
<?php endwhile; ?>

<!-- ACTION BUTTONS -->
<div class="mt-3">

<?php if($pay_status != 'paid' && $method == 'ONLINE'): ?>
    <a href="payment.php"
       class="btn btn-success btn-sm btn-small">
        💳 Pay Now
    </a>
<?php endif; ?>

<?php if($status != 'delivered'): ?>
    <a href="tracking.php?id=<?= $row['id'] ?>"
       class="btn btn-primary btn-sm btn-small">
        🚚 Track Order
    </a>
<?php else: ?>
    <button class="btn btn-success btn-sm btn-small" disabled>
        ✅ Delivered
    </button>
<?php endif; ?>

</div>

</div>

</div>

<?php endwhile; ?>

</div>

<?php endif; ?>

<div class="text-center mt-4 mb-4">
<a href="index.php" class="btn btn-secondary">⬅ Back to Menu</a>
</div>

</div>

</body>
</html>