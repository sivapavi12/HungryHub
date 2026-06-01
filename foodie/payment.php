<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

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

$total = $order['total'];
$discount = $order['discount_amount'];
$final_total = $order['final_total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>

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

        .pay-box{
            background:#fff;
            padding:30px;
            border-radius:18px;
            width:360px;
            text-align:center;
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
        }

        .amount{
            font-size:18px;
            font-weight:bold;
            margin:8px 0;
        }

        .discount{
            color:green;
            font-weight:bold;
        }

        .qr{
            width:200px;
            margin:10px 0;
            border:2px solid #eee;
            padding:8px;
            border-radius:12px;
            background:#fafafa;
        }

        .btn-pay{
            margin-top:15px;
            width:100%;
            padding:12px;
            border:none;
            border-radius:25px;
            background:linear-gradient(45deg,#00c853,#64dd17);
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }

        .upi{
            font-size:14px;
            font-weight:bold;
            margin-top:10px;
        }
    </style>
</head>

<body>

<div class="pay-box">

    <h3>💳 Scan & Pay</h3>

    <div class="amount">
        Total: ₹<?= number_format($total,2) ?>
    </div>

    <div class="discount">
        Discount: - ₹<?= number_format($discount,2) ?>
    </div>

    <div class="amount">
        Payable: ₹<?= number_format($final_total,2) ?>
    </div>

    <img src="images/qrcode_7894561230.png" class="qr">

    <div class="upi">
        UPI ID: yourupi@bank
    </div>

    <form action="payment_success.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order_id ?>">
        <button type="submit" class="btn-pay">
            I Have Paid
        </button>
    </form>

</div>

</body>
</html>