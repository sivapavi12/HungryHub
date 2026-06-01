<?php
session_start();
include 'db.php';

/* =========================
   SHOW ERRORS
========================= */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   ADMIN CHECK
========================= */
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

/* =========================
   GET DATA
========================= */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$type = isset($_GET['type']) ? trim($_GET['type']) : '';

/* =========================
   VALIDATE
========================= */
if ($id <= 0) {
    die("Invalid food ID");
}

/* =========================
   INCREASE STOCK
========================= */
if ($type === "add") {

    $stmt = $conn->prepare("
        UPDATE food_items
        SET stock = stock + 1
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);

    $stmt->execute();
}

/* =========================
   DECREASE STOCK
========================= */
elseif ($type === "minus") {

    $stmt = $conn->prepare("
        UPDATE food_items
        SET stock =
            CASE
                WHEN stock > 0 THEN stock - 1
                ELSE 0
            END
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);

    $stmt->execute();
}

/* =========================
   REDIRECT BACK
========================= */
header("Location: admin_food.php");

exit();
?>