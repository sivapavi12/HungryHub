<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* SAFE INPUT HANDLING */
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

/* VALIDATION */
if ($name === '' || $email === '') {
    die("❌ Name and Email are required");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("❌ Invalid email format");
}

/* UPDATE QUERY */
$stmt = $conn->prepare("
    UPDATE users 
    SET name = ?, email = ?, phone = ?, address = ?
    WHERE id = ?
");

$stmt->bind_param("ssssi", $name, $email, $phone, $address, $user_id);

if ($stmt->execute()) {

    // optional: update session
    $_SESSION['user_name'] = $name;

    header("Location: profile.php?updated=1");
    exit();

} else {
    echo "❌ Update failed. Please try again.";
}
?>