<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit();
}

/* =========================
   INPUTS
========================= */
$payment_method = $_POST['payment_method'] ?? '';
$address_id = $_POST['address_id'] ?? '';

if ($payment_method == '') {
    die("❌ Payment method required");
}

if ($address_id == '') {
    die("❌ Please select delivery address");
}

/* =========================
   FETCH CART ITEMS
========================= */
$stmt = $conn->prepare("
    SELECT c.food_id, c.quantity, f.name, f.price, f.stock
    FROM cart c
    JOIN food_items f ON c.food_id = f.id
    WHERE c.user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Cart is empty");
}

$items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {

    if ($row['quantity'] > $row['stock']) {
        die("❌ Not enough stock for: " . $row['name']);
    }

    $items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

/* =========================
   DISCOUNT
========================= */
$discount_percent = 0;

if ($total >= 1000) {
    $discount_percent = 15;
} elseif ($total >= 500) {
    $discount_percent = 10;
}

$discount_amount = ($total * $discount_percent) / 100;
$final_total = $total - $discount_amount;

/* =========================
   ORDER STATUS
========================= */
$status = "Order Placed";
$payment_status = "Pending";

/* =========================
   TRANSACTION START
========================= */
$conn->begin_transaction();

try {

    /* INSERT ORDER (IMPORTANT FIX: address_id stored) */
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (user_id, total, status, payment_method, payment_status,
         discount_percent, discount_amount, discount, final_total, address_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "idsssiddii",
        $user_id,
        $total,
        $status,
        $payment_method,
        $payment_status,
        $discount_percent,
        $discount_amount,
        $discount_amount,
        $final_total,
        $address_id
    );

    $stmt->execute();

    $order_id = $conn->insert_id;

    if (!$order_id) {
        throw new Exception("Order insert failed");
    }

    /* INSERT ORDER ITEMS */
    $itemStmt = $conn->prepare("
        INSERT INTO order_items (order_id, food_id, food_name, price, quantity)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($items as $i) {
        $itemStmt->bind_param(
            "iisdi",
            $order_id,
            $i['food_id'],
            $i['name'],
            $i['price'],
            $i['quantity']
        );
        $itemStmt->execute();
    }

        /* =========================
       STOCK REDUCTION (FIX ONLY)
    ========================= */
    $stockStmt = $conn->prepare("
        UPDATE food_items 
        SET stock = stock - ? 
        WHERE id = ? AND stock >= ?
    ");

    foreach ($items as $i) {

        $qty = $i['quantity'];
        $food_id = $i['food_id'];

        $stockStmt->bind_param("iii", $qty, $food_id, $qty);
        $stockStmt->execute();

        if ($stockStmt->affected_rows == 0) {
            throw new Exception("Stock update failed for: " . $i['name']);
        }
    }

    /* CLEAR CART */
    $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clear->bind_param("i", $user_id);
    $clear->execute();

    $conn->commit();

} catch (Exception $e) {
    $conn->rollback();
    die("❌ Order failed: " . $e->getMessage());
}

/* =========================
   REDIRECT
========================= */
if ($payment_method === "ONLINE") {
    header("Location: payment.php?order_id=" . $order_id);
    exit();
}

header("Location: orders.php?success=1");
exit();
?>