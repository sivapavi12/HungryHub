<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   START TRANSACTION (IMPORTANT)
   ========================= */
$conn->begin_transaction();

try {

    /* =========================
       GET CART ITEMS + STOCK CHECK
       ========================= */
    $stmt = $conn->prepare("
        SELECT c.food_id, c.quantity, f.price, f.stock
        FROM cart c
        JOIN food_items f ON c.food_id = f.id
        WHERE c.user_id=?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total = 0;
    $items = [];

    while ($row = $result->fetch_assoc()) {

        // ❌ OUT OF STOCK CHECK
        if ($row['stock'] <= 0) {
            throw new Exception("Item out of stock (Food ID: {$row['food_id']})");
        }

        // ❌ NOT ENOUGH STOCK CHECK
        if ($row['quantity'] > $row['stock']) {
            throw new Exception("Not enough stock for Food ID: {$row['food_id']}");
        }

        $total += $row['price'] * $row['quantity'];
        $items[] = $row;
    }

    if (empty($items)) {
        throw new Exception("Cart is empty");
    }

    /* =========================
       DISCOUNT LOGIC (same as cart)
       ========================= */
    $discount = 0;

    if ($total >= 1000) {
        $discount = $total * 0.15;
    } elseif ($total >= 500) {
        $discount = $total * 0.10;
    }

    $final_total = $total - $discount;

    /* =========================
       CREATE ORDER
       ========================= */
    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, total, status)
        VALUES (?, ?, 'Placed')
    ");
    $stmt->bind_param("id", $user_id, $final_total);
    $stmt->execute();

    $order_id = $conn->insert_id;

    /* =========================
       INSERT ORDER ITEMS + REDUCE STOCK
       ========================= */
    foreach ($items as $item) {

        // insert order items
        $stmt = $conn->prepare("
            INSERT INTO order_items (order_id, food_id, price, quantity)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iidi",
            $order_id,
            $item['food_id'],
            $item['price'],
            $item['quantity']
        );
        $stmt->execute();

        // 🔥 REDUCE STOCK
        $stmt = $conn->prepare("
            UPDATE food_items
            SET stock = stock - ?
            WHERE id = ?
        ");
        $stmt->bind_param("ii", $item['quantity'], $item['food_id']);
        $stmt->execute();
    }

    /* =========================
       CLEAR CART
       ========================= */
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    /* =========================
       COMMIT TRANSACTION
       ========================= */
    $conn->commit();

    header("Location: orders.php");
    exit();

} catch (Exception $e) {

    /* rollback if error */
    $conn->rollback();

    die("❌ Order Failed: " . $e->getMessage());
}
?>