<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;

if ($order_id <= 0) {
    die("❌ Invalid order.");
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("❌ Order not found.");
}

/* update payment */
$update = $conn->prepare("
    UPDATE orders 
    SET payment_status = 'Paid'
    WHERE id = ?
");

$update->bind_param("i", $order_id);
$update->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            font-family:Cambria, serif;
            background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .box{
            background:#fff;
            padding:30px;
            border-radius:18px;
            width:350px;
            text-align:center;
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
        }

        .check{
            font-size:60px;
            color:green;
        }

        .btn-success-custom{
            margin-top:15px;
            width:100%;
            padding:12px;
            border:none;
            border-radius:25px;
            background:linear-gradient(45deg,#00c853,#64dd17);
            color:white;
            font-weight:bold;
            text-decoration:none;
            display:inline-block;
        }
    </style>
</head>

<body>

<div class="box">

    <div class="check">✔</div>

    <h3>Payment Successful</h3>

    <p><b>Order ID:</b> #<?= $order['id'] ?></p>

    <p><b>Paid Amount:</b> ₹<?= number_format($order['final_total'],2) ?></p>

    <p><b>Status:</b> Paid</p>

    <a href="orders.php" class="btn-success-custom">
        View Orders
    </a>

</div>

</body>
</html>