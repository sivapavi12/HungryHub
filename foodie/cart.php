<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH CART */
$stmt = $conn->prepare("
    SELECT c.id, c.food_id, c.quantity, f.name, f.price
    FROM cart c
    JOIN food_items f ON c.food_id = f.id
    WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

/* FETCH ADDRESSES */
$addrStmt = $conn->prepare("
    SELECT id, label, address 
    FROM user_addresses 
    WHERE user_id = ?
");
$addrStmt->bind_param("i", $user_id);
$addrStmt->execute();
$addresses = $addrStmt->get_result();

$hasAddress = ($addresses->num_rows > 0);

/* CALCULATIONS */
$total = 0;
$cartItems = [];

while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $cartItems[] = $row;
}

/* DISCOUNT */
$discount = 0;

if ($total >= 1000) {
    $discount = $total * 0.15;
} elseif ($total >= 500) {
    $discount = $total * 0.10;
}

$final_total = $total - $discount;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f6fb;font-family:'Segoe UI',sans-serif;}
.cart-box{background:white;padding:25px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.08);}
.total-box{text-align:right;font-weight:600;font-size:18px;}
.discount-box{text-align:right;color:green;font-size:16px;}
.final-box{text-align:right;font-weight:bold;font-size:22px;}
</style>
</head>

<body>

<div class="container mt-5">

<h3 class="text-center mb-4">🛒 Your Cart</h3>

<div class="cart-box">

<?php if (count($cartItems) == 0): ?>

    <div class="alert alert-warning text-center">
        Your cart is empty 🍽️
    </div>

<?php else: ?>

<table class="table table-hover text-center align-middle">
<thead class="table-dark">
<tr>
    <th>Item</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach ($cartItems as $row): ?>
<?php $subtotal = $row['price'] * $row['quantity']; ?>

<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= $row['quantity'] ?></td>
    <td>₹<?= $row['price'] ?></td>
    <td>₹<?= $subtotal ?></td>
    <td>
        <a href="remove.php?id=<?= $row['id'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Remove item?')">
           Remove
        </a>
    </td>
</tr>

<?php endforeach; ?>
</tbody>
</table>

<!-- TOTAL -->
<div class="total-box">Total: ₹<?= number_format($total,2) ?></div>
<div class="discount-box">Discount: - ₹<?= number_format($discount,2) ?></div>
<div class="final-box">Payable: ₹<?= number_format($final_total,2) ?></div>

<!-- CHECKOUT -->
<form action="order.php" method="POST" class="mt-4">

<input type="hidden" name="total" value="<?= $total ?>">
<input type="hidden" name="discount" value="<?= $discount ?>">
<input type="hidden" name="final_total" value="<?= $final_total ?>">

<div class="mb-3">
    <label class="form-label fw-bold">Payment Method</label>
    <select name="payment_method" class="form-select" required>
        <option value="">Select</option>
        <option value="ONLINE">Online Payment</option>
        <option value="COD">Cash on Delivery</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Delivery Address</label>

    <?php if (!$hasAddress): ?>
        <div class="alert alert-danger">
            Kindly go to Profile and add address
        </div>
    <?php else: ?>
        <select name="address_id" class="form-select" required>
            <option value="">Select Address</option>

            <?php while ($a = $addresses->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>">
                    <?= $a['label'] ?> - <?= $a['address'] ?>
                </option>
            <?php endwhile; ?>

        </select>
    <?php endif; ?>
</div>

<div class="text-end">
    <button class="btn btn-success btn-lg" <?= !$hasAddress ? 'disabled' : '' ?>>
        🛍️ Place Order
    </button>
</div>

</form>

<?php endif; ?>

<div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">⬅ Back to Menu</a>
</div>

</div>
</div>

</body>
</html>