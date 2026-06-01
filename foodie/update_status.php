<?php
session_start();
include 'db.php';

/* 🔒 ADMIN CHECK */
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

/* =========================
   INPUT
========================= */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : '';

if (!$id || $status === '') {
    header("Location: admin.php?msg=invalid");
    exit();
}

/* =========================
   NORMALIZE STATUS (IMPORTANT FIX)
========================= */
$map = [
    "order placed" => "Order Placed",
    "preparing food" => "Preparing Food",
    "out for delivery" => "Out for Delivery",
    "delivered" => "Delivered"
];

if (!isset($map[$status])) {
    header("Location: admin.php?msg=invalid_status");
    exit();
}

$finalStatus = $map[$status];

/* =========================
   GET CURRENT STATUS
========================= */
$stmt = $conn->prepare("SELECT status FROM orders WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header("Location: admin.php?msg=not_found");
    exit();
}

$current = $order['status'];

/* =========================
   FLOW CONTROL
========================= */
$orderFlow = [
    "Order Placed" => 1,
    "Preparing Food" => 2,
    "Out for Delivery" => 3,
    "Delivered" => 4
];

if (
    isset($orderFlow[$finalStatus], $orderFlow[$current]) &&
    $orderFlow[$finalStatus] < $orderFlow[$current]
) {
    header("Location: admin.php?msg=cannot_revert");
    exit();
}

/* =========================
   UPDATE STATUS
========================= */
$update = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
$update->bind_param("si", $finalStatus, $id);
$update->execute();

/* =========================
   TIMESTAMPS
========================= */
if ($finalStatus === "Preparing Food") {

    $stmt = $conn->prepare("UPDATE orders SET preparing_at = NOW() WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

} elseif ($finalStatus === "Out for Delivery") {

    $stmt = $conn->prepare("UPDATE orders SET out_for_delivery_at = NOW() WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

} elseif ($finalStatus === "Delivered") {

    $stmt = $conn->prepare("UPDATE orders SET delivered_at = NOW() WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    /* OPTIONAL */
    $stmt = $conn->prepare("UPDATE orders SET payment_status='Paid' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

/* =========================
   DONE
========================= */
header("Location: admin.php?msg=updated");
exit();
?>