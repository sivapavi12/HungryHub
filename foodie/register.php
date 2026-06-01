<?php
include 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $pincode = trim($_POST['pincode']);
    $plain_password = trim($_POST['password']);

    $password = password_hash($plain_password, PASSWORD_DEFAULT);

    // check duplicate
    $check = $conn->prepare("SELECT id FROM users WHERE email=? OR phone=?");
    $check->bind_param("ss", $email, $phone);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Email or Phone already exists!";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO users 
            (name, email, phone, address, city, state, pincode, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssss",
            $name,
            $email,
            $phone,
            $address,
            $city,
            $state,
            $pincode,
            $password
        );

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}
?>

<!doctype html>
<html>
<head>
<title>Register - HungryHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #011534, #021a42);
    font-family: Cambria;
    font-weight: bold;
}

.form-box{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5 form-box">

<form method="POST" autocomplete="off">

<h3 class="text-center mb-3">📝 Create Account</h3>

<input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="text" name="phone" class="form-control mb-2" placeholder="Phone Number" required>

<textarea name="address" class="form-control mb-2" placeholder="Full Address" required></textarea>

<div class="row">
    <div class="col-md-6">
        <input type="text" name="city" class="form-control mb-2" placeholder="City" required>
    </div>
    <div class="col-md-6">
        <input type="text" name="state" class="form-control mb-2" placeholder="State" required>
    </div>
</div>

<input type="text" name="pincode" class="form-control mb-2" placeholder="Pincode" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Create Password" required>

<button class="btn btn-primary w-100">Register</button>

<?php if($error != "") { ?>
<p class="text-danger text-center mt-3"><?= $error ?></p>
<?php } ?>

<div class="text-center mt-3">
<a href="login.php">Already have an account?</a>
</div>

</form>

</div>
</div>
</div>

</body>
</html>