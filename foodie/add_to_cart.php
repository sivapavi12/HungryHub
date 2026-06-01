<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$food_id = intval($_POST['food_id']);
$qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($qty <= 0) $qty = 1;

/* CHECK IF ITEM ALREADY EXISTS */
$stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND food_id=?");
$stmt->bind_param("ii", $user_id, $food_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    // UPDATE QUANTITY
    $new_qty = $row['quantity'] + $qty;

    $update = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
    $update->bind_param("ii", $new_qty, $row['id']);
    $update->execute();

} else {

    // INSERT NEW ITEM
    $insert = $conn->prepare("INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $user_id, $food_id, $qty);
    $insert->execute();
}

echo "success";
?>