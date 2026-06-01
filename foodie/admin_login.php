<?php
session_start();
include 'db.php';

$error = "";

/* =========================
   REDIRECT IF ALREADY LOGGED IN
   ========================= */
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit();
}

/* =========================
   LOGIN CHECK
   ========================= */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    /* SIMPLE LOGIN (you can upgrade to DB later) */
    if ($username === "admin" && $password === "admin123") {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $username;

        header("Location: admin.php");
        exit();

    } else {
        $error = "Invalid admin credentials!";
    }
}
?>

<!doctype html>
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    overflow:hidden;
}

/* background glow */
body::before, body::after{
    content:"";
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.06);
    filter:blur(40px);
}

body::before{
    width:400px;
    height:400px;
    top:-100px;
    left:-100px;
}

body::after{
    width:500px;
    height:500px;
    bottom:-150px;
    right:-150px;
}

/* LOGIN BOX */
.login-box{
    width:100%;
    max-width:380px;
    background: rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius:18px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    color:white;
}

/* TITLE */
.login-box h3{
    text-align:center;
    font-weight:700;
}

.login-box p{
    text-align:center;
    opacity:0.7;
    font-size:14px;
    margin-bottom:20px;
}

/* INPUT */
.form-control{
    background: rgba(255,255,255,0.1);
    border:1px solid rgba(255,255,255,0.2);
    color:white;
    border-radius:12px;
    padding:12px;
}

.form-control::placeholder{
    color: rgba(255,255,255,0.6);
}

.form-control:focus{
    background: rgba(255,255,255,0.15);
    border-color:#60a5fa;
    box-shadow:none;
    color:white;
}

/* ICON INPUT */
.input-group-text{
    background: rgba(255,255,255,0.1);
    border:1px solid rgba(255,255,255,0.2);
    color:white;
}

/* BUTTON */
.btn-login{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:none;
    font-weight:600;
    background: linear-gradient(90deg,#3b82f6,#2563eb);
    transition:0.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.3);
}

/* ERROR */
.error{
    text-align:center;
    margin-top:15px;
    color:#fca5a5;
    font-size:14px;
}

/* FOOTER */
.footer-text{
    text-align:center;
    margin-top:20px;
    font-size:12px;
    opacity:0.6;
}

</style>
</head>

<body>

<div class="login-box">

    <h3><i class="fa fa-utensils"></i> HungryHub Admin</h3>
    <p>Sign in to access dashboard</p>

    <form method="POST">

        <div class="mb-3 input-group">
            <span class="input-group-text">
                <i class="fa fa-user"></i>
            </span>
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>

        <div class="mb-3 input-group">
            <span class="input-group-text">
                <i class="fa fa-lock"></i>
            </span>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button class="btn-login">
            Login <i class="fa fa-arrow-right"></i>
        </button>

    </form>

    <?php if($error != ""): ?>
        <div class="error">
            <i class="fa fa-exclamation-circle"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="footer-text">
        Secure Admin Access Panel
    </div>

</div>

</body>
</html>