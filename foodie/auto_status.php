<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

/* =========================
   CHECK DB CONNECTION
========================= */
if (!$conn) {
    die("❌ Database connection failed");
}

/* =========================
   FETCH ORDERS
========================= */
$result = $conn->query("
    SELECT id, status, created_at, is_manual
    FROM orders
");

if (!$result) {
    die("❌ Query failed: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {

    /* Skip manually controlled orders */
    if ($row['is_manual'] == 1) continue;

    if (!$row['created_at']) continue;

    $id = $row['id'];
    $status = strtolower(trim($row['status']));
    $created = strtotime($row['created_at']);

    if (!$created) continue;

    $diff = time() - $created; // seconds

    /* =========================
       0 - 10 MIN → PREPARING
    ========================= */
    if ($diff >= 600 && $diff < 900 && $status == "order placed") {

        $conn->query("
            UPDATE orders 
            SET status = 'Preparing food',
                preparing_at = NOW()
            WHERE id = $id
        ");
    }

    /* =========================
       10 - 15 MIN → OUT FOR DELIVERY
    ========================= */
    if ($diff >= 900 && $diff < 1200 && $status == "preparing food") {

        $conn->query("
            UPDATE orders 
            SET status = 'Out for Delivery',
                out_for_delivery_at = NOW()
            WHERE id = $id
        ");
    }

    /* =========================
       AFTER 20 MIN → DELIVERED
    ========================= */
    if ($diff >= 1200 && $status == "out for delivery") {

        $conn->query("
            UPDATE orders 
            SET status = 'Delivered',
                payment_status = 'Paid',
                delivered_at = NOW()
            WHERE id = $id
        ");
    }
}

/* =========================
   OUTPUT (IMPORTANT)
========================= */
echo "✅ Auto status update completed successfully";
?>