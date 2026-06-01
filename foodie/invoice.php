<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("❌ Invalid Order ID");
}

/* =========================
   ORDER HEADER (FIXED JOIN)
========================= */
$stmt = $conn->prepare("
    SELECT 
        orders.*,
        users.name,
        users.phone,
        user_addresses.address
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    LEFT JOIN user_addresses ON orders.address_id = user_addresses.id
    WHERE orders.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("❌ Order not found");
}

/* =========================
   ORDER ITEMS
========================= */
$stmt2 = $conn->prepare("
    SELECT food_name, price, quantity,
           (price * quantity) AS total
    FROM order_items
    WHERE order_id = ?
");

$stmt2->bind_param("i", $id);
$stmt2->execute();
$res = $stmt2->get_result();

/* SAFE ARRAY INIT */
$rows = [];
$subtotal = 0;

while ($r = $res->fetch_assoc()) {
    $rows[] = $r;
    $subtotal += $r['total'];
}

/* =========================
   DISCOUNT LOGIC
========================= */
$discountPercent = 0;

if ($subtotal >= 1000) {
    $discountPercent = 15;
} elseif ($subtotal >= 500) {
    $discountPercent = 10;
}

$discountAmount = ($subtotal * $discountPercent) / 100;
$grandTotal = $subtotal - $discountAmount;
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2ff,#dbeafe);
    font-family: "Segoe UI", sans-serif;
}

.invoice{
    max-width:850px;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.header{
    text-align:center;
    margin-bottom:15px;
}

.header h2{
    margin:0;
}

.badge-box{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
    font-size:14px;
}

.table thead{
    background:#111827;
    color:white;
}

.summary{
    text-align:right;
    margin-top:15px;
}

.grand{
    font-size:20px;
    font-weight:700;
    color:#16a34a;
}
</style>
</head>

<body>

<div class="invoice">

<!-- HEADER -->
<div class="header">
    <h2>🍽️ HungryHub Invoice</h2>
    <small>Thank you for your order</small>
</div>

<!-- ORDER INFO -->
<div class="badge-box">
    <div><b>Order ID:</b> #<?= $order['id'] ?></div>
    <div><b>Date:</b> <?= $order['created_at'] ?? '' ?></div>
</div>

<hr>

<!-- CUSTOMER DETAILS -->
<p><b>👤 Name:</b> <?= htmlspecialchars($order['name']) ?></p>
<p><b>📞 Phone:</b> <?= htmlspecialchars($order['phone']) ?></p>
<p><b>📍 Address:</b> <?= htmlspecialchars($order['address'] ?? 'No Address Selected') ?></p>

<hr>

<!-- ITEMS TABLE -->
<table class="table table-bordered text-center align-middle">
<thead>
<tr>
    <th>Food Item</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Total</th>
</tr>
</thead>

<tbody>
<?php foreach ($rows as $row): ?>
<tr>
    <td><?= htmlspecialchars($row['food_name']) ?></td>
    <td>₹<?= number_format($row['price'],2) ?></td>
    <td><?= $row['quantity'] ?></td>
    <td>₹<?= number_format($row['total'],2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<hr>

<!-- SUMMARY -->
<div class="summary">

<p><b>Subtotal:</b> ₹<?= number_format($subtotal,2) ?></p>

<p>
<b>Discount:</b> <?= $discountPercent ?>%
( -₹<?= number_format($discountAmount,2) ?> )
</p>

<p class="grand">
Grand Total: ₹<?= number_format($grandTotal,2) ?>
</p>

</div>

<!-- PRINT BUTTON -->
<button onclick="window.print()" class="btn btn-dark w-100 mt-3">
🖨️ Print Invoice
</button>

</div>

</body>
</html>