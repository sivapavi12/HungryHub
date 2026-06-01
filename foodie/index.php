<?php
include 'db.php';
session_start();

$search = $_GET['search'] ?? '';

if ($search != '') {
    $stmt = $conn->prepare("SELECT * FROM food_items WHERE name LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM food_items");
}
?>

<!doctype html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>HungryHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
  margin:0;
  font-family:Segoe UI;
  background:url("https://img.freepik.com/premium-photo/overhead-indian-traditional-dishes-appetizers-chicken-curry-pilaf-naan-bread-samosas-paneer-chutney-rustic-background-table-with-choice-food-indian-cuisine-space-text_92134-1245.jpg") no-repeat center/cover fixed;
}

body::before{
  content:"";
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.55);
  z-index:-1;
}

/* NAV */
.navbar{
  backdrop-filter:blur(10px);
}

/* CARDS */
.card{
  border-radius:18px;
  transition:0.3s;
  overflow:hidden;
}

.card:hover{
  transform:translateY(-5px);
}

.card-img-top{
  height:220px;
  object-fit:cover;
}

.price{
  color:#ff3b30;
  font-weight:700;
  font-size:18px;
}

/* FLOAT CART */
.floating-cart{
  position:fixed;
  bottom:20px;
  right:20px;
  border-radius:50px;
  font-size:20px;
  padding:12px 16px;
  z-index:999;
}

/* FOOTER */
.footer{
  background:#111;
  color:#ddd;
}

.footer h4{
  color:#ffc107;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm sticky-top">
<div class="container d-flex justify-content-between align-items-center">

<a class="navbar-brand fw-bold text-danger">🍽️ HungryHub</a>

<form class="d-flex" method="GET">
<input class="form-control me-2" name="search"
value="<?= htmlspecialchars($search) ?>"
placeholder="Search food">
<button class="btn btn-outline-success">Search</button>
</form>

<div class="d-flex gap-2">

<a href="index.php" class="btn btn-outline-dark btn-sm">Menu</a>
<a href="cart.php" class="btn btn-warning btn-sm">Cart</a>
<a href="orders.php" class="btn btn-dark btn-sm">Orders</a>

<?php if(isset($_SESSION['user_id'])): ?>
    <a href="profile.php" class="btn btn-info btn-sm">👤 Profile</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
<?php else: ?>
    <a href="login.php" class="btn btn-success btn-sm">Login</a>
<?php endif; ?>

</div>

</div>
</nav>

<h2 class="text-center text-white mt-3">🍽️ HungryHub Menu</h2>

<!-- CAROUSEL -->
<div class="container mt-3">
<div id="foodCarousel" class="carousel slide" data-bs-ride="carousel">

  <div class="carousel-indicators">
    <button data-bs-target="#foodCarousel" data-bs-slide-to="0" class="active"></button>
    <button data-bs-target="#foodCarousel" data-bs-slide-to="1"></button>
    <button data-bs-target="#foodCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner shadow rounded">

    <div class="carousel-item active">
      <img src="https://content.jdmagicbox.com/comp/lucknow/e9/0522px522.x522.190524190652.d7e9/catalogue/idli-ka-dosa-indira-nagar-lucknow-lucknow-south-indian-restaurants-eagjjzfi89.jpg"
      class="d-block w-100">
    </div>

    <div class="carousel-item">
      <img src="https://content.jdmagicbox.com/comp/def_content_category/salem-rr-briyani-unvagam/280392723-329508785955787-9018981914430929451-n-salem-rr-briyani-unvagam-5-jxzm4.jpg"
      class="d-block w-100">
    </div>

    <div class="carousel-item">
      <img src="https://img.freepik.com/free-photo/delicious-food-table_23-2150857814.jpg"
      class="d-block w-100">
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#foodCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#foodCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>
</div>


<!-- FOOD LIST -->
<div class="container mt-5">
<div class="row g-4">

<?php while($row = $result->fetch_assoc()): ?>

<div class="col-md-4">

<div class="card shadow">

<img src="<?= htmlspecialchars($row['image']) ?>" class="card-img-top">

<div class="card-body">

<h5><?= htmlspecialchars($row['name']) ?></h5>

<div>⭐ 4.3</div>
<small class="text-muted">⏱ 20-30 min</small>

<p class="price">₹<?= $row['price'] ?></p>

<?php if(isset($_SESSION['user_id'])): ?>

<div class="d-flex gap-2">
<input type="number"
id="qty<?= $row['id'] ?>"
value="1"
min="1"
class="form-control"
style="width:70px;">

<button class="btn btn-success btn-sm"
onclick="addToCart(<?= $row['id'] ?>)">
➕ Add
</button>
</div>

<?php else: ?>
<a href="login.php" class="btn btn-warning btn-sm">Login to Order</a>
<?php endif; ?>

</div>

</div>

</div>

<?php endwhile; ?>

</div>
</div>

<!-- FLOAT CART -->
<a href="cart.php" class="btn btn-danger floating-cart">🛒</a>

<!-- FOOTER -->
<footer class="footer text-white mt-5">

  <div class="container py-4">

    <div class="row g-4">

      <!-- BRAND -->
      <div class="col-md-4">
         <div class="col-md-4">
      <div class="col-12 text-center">

        <h6 class="mb-3">📍Our Location</h6>

        <!-- CLICKABLE MAP IMAGE -->
        <a href="https://www.google.com/maps/place/E+Galleria/@17.4479802,78.381664,17z/data=!3m1!4b1!4m6!3m5!1s0x3bcb91602b8d2091:0x918f1f744a9c9984!8m2!3d17.4479751!4d78.3842389!16s%2Fg%2F11gfxnbsrv?entry=ttu&g_ep=EgoyMDI2MDUyMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">

          <img 
            src="images/Screenshot 2026-05-25 113719.png"
            alt="Restaurant Location"
            class="img-fluid"
            style="
              max-width: 380px;
              border-radius: 12px;
              box-shadow: 0 6px 18px rgba(0,0,0,0.4);
              transition: 0.3s;
              cursor: pointer;
            "
            onmouseover="this.style.transform='scale(1.03)'"
            onmouseout="this.style.transform='scale(1)'"
          >

        </a>

      </div>
    </div>

      </div>

      <!-- CONTACT -->
      <div class="col-md-4">
        
        <h4>🍽️ HungryHub</h4>
        <p>Delicious food delivered fresh to your doorstep.</p>
<br><br>
        <h5>📍 Contact</h5>
        <p>📞 +91 98765 43210</p>
        <p>📧 support@hungryhub.com</p>
        <p>📍 E-Galleria mall, HITEC city, Hyderabad, Telangana</p>
      </div>

      <!-- FEEDBACK -->
      <div class="col-md-4">
        <h5>💬 Feedback</h5>

        <form method="POST" action="feedback.php">
          <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
          <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
          <textarea name="message" class="form-control mb-2" rows="3" placeholder="Message" required></textarea>
          <button class="btn btn-warning w-100">Send</button>
        </form>

      </div>

    </div>

    <!-- LOCATION (same row style, centered but compact) -->
   
    <hr class="bg-light mt-4 mb-3">

    <p class="text-center mb-0">© 2026 HungryHub | All Rights Reserved</p>

  </div>

</footer>

<!-- SCRIPT (IMPORTANT FOR CAROUSEL) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function addToCart(id){
let qty = document.getElementById("qty"+id).value;

fetch("add_to_cart.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:"food_id="+id+"&quantity="+qty
})
.then(()=>alert("Added to cart!"));
}
</script>

</body>
</html>