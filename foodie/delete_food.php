<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM food_items WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_food.php");
exit();
?>