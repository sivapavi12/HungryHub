<?php
include 'db.php';

$search = $_GET['search'] ?? '';

if($search != ''){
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
<title>Search Food - HungryHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8f9fa;
    font-family: Cambria;
    font-weight: bold;
}

.card {
    border-radius: 15px;
    transition: 0.2s;
}
.card:hover {
    transform: scale(1.03);
}
.card-img-top {
    height: 180px;
    object-fit: cover;
}
.price {
    color: #e63946;
    font-weight: bold;
}
</style>

</head>

<body>

<!-- 🔝 Navbar -->
<nav class="navbar navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand text-danger fw-bold" href="index.php">🍽️ HungryHub</a>

    <form class="d-flex" method="GET" action="search.php">
      <input class="form-control me-2" type="search" name="search" placeholder="Search food..." value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-outline-success">Search</button>
    </form>

    <a href="cart.php" class="btn btn-warning btn-sm">Cart</a>
  </div>
</nav>

<div class="container mt-4">

<h2 class="text-center">🔍 Search Results</h2>

<div class="row mt-4">

<?php if($result && $result->num_rows > 0): ?>

    <?php while ($row = $result->fetch_assoc()): ?>

    <div class="col-md-4 mb-4">

        <div class="card shadow-sm">

            <img src="<?= htmlspecialchars($row['image']) ?>" class="card-img-top">

            <div class="card-body">

                <h5><?= htmlspecialchars($row['name']) ?></h5>

                <p class="price">₹<?= $row['price'] ?></p>

                <form action="cart.php" method="POST">
                    <input type="hidden" name="food_id" value="<?= $row['id'] ?>">
                    <button class="btn btn-warning w-100">Add to Cart</button>
                </form>

            </div>

        </div>

    </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="alert alert-warning text-center w-100">
        😢 No food found. Try another search!
    </div>

<?php endif; ?>

</div>

</div>

</body>
</html>