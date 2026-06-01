<?php
session_start();
include 'db.php';

/* 🔒 LOGIN CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* 🔥 INPUT SAFETY */
$label = isset($_POST['label']) ? trim($_POST['label']) : '';
$address = isset($_POST['address']) ? trim($_POST['address']) : '';

/* ❌ VALIDATION */
if ($label == '' || $address == '') {
    header("Location: profile.php?address_added=empty");
    exit();
}

/* 🔒 ALLOWED LABELS */
$allowedLabels = ["Home", "Work", "Office", "Other"];

if (!in_array($label, $allowedLabels)) {
    header("Location: profile.php?address_added=invalid");
    exit();
}

/* 💾 INSERT ADDRESS */
$stmt = $conn->prepare("
    INSERT INTO user_addresses (user_id, label, address)
    VALUES (?, ?, ?)
");

$stmt->bind_param("iss", $user_id, $label, $address);

if ($stmt->execute()) {
    header("Location: profile.php?address_added=1");
    exit();
} else {
    header("Location: profile.php?address_added=0");
    exit();
}
?>