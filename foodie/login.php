<?php
session_start();
include 'db.php';

$error = "";

// Auto login with cookie
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_user'])) {

    $_SESSION['user_id'] = $_COOKIE['remember_user'];

    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    // Validation
    if (empty($login) || empty($password)) {

        $error = "Please fill all fields!";

    } else {

        // Find user using email or phone
        $stmt = $conn->prepare("
            SELECT *
            FROM users
            WHERE email=? OR phone=?
            LIMIT 1
        ");

        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {

                // Secure session
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Remember me
                if (isset($_POST['remember'])) {

                    setcookie(
                        "remember_user",
                        $user['id'],
                        time() + (86400 * 30),
                        "/"
                    );
                }

                header("Location: index.php");
                exit();

            } else {

                sleep(1);
                $error = "Wrong password!";
            }

        } else {

            sleep(1);
            $error = "User not found!";
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - HungryHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(to right, #b6cecf, #057895);
    font-family: Cambria;
}

.login-box{
    background:white;
    border-radius:15px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}

.logo{
    font-size:55px;
    text-align:center;
}

.form-control{
    height:45px;
}

.btn-success{
    height:45px;
    font-weight:bold;
}

a{
    text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-md-4">

<div class="login-box">

<div class="logo">
🍽️
</div>

<h3 class="text-center mb-4">
HungryHub Login
</h3>

<form method="POST" autocomplete="off">

<input type="text"
name="login"
class="form-control mb-3"
placeholder="Email or Phone Number"
required>

<div class="input-group mb-3">

<input type="password"
name="password"
id="password"
class="form-control"
placeholder="Password"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="togglePassword()">

👁

</button>

</div>

<div class="form-check mb-3">

<input
class="form-check-input"
type="checkbox"
name="remember"
id="remember">

<label class="form-check-label" for="remember">

Remember Me

</label>

</div>

<button class="btn btn-success w-100">

🔐 Login

</button>

<?php if($error): ?>

<div class="alert alert-danger mt-3 text-center">

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>

<div class="text-center mt-3">

<a href="register.php">

Create New Account

</a>

</div>

</form>

</div>

</div>

</div>

</div>

<script>

function togglePassword(){

    var x = document.getElementById("password");

    if(x.type === "password"){

        x.type = "text";

    }else{

        x.type = "password";
    }
}

</script>

</body>
</html>