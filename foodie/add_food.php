<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

/* =========================
   ADD FOOD ITEM
   ========================= */
if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = trim($_POST['image']);

    if ($name == "" || $price <= 0 || $stock < 0 || $image == "") {
        $message = "❌ Please fill all fields correctly!";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO food_items (name, price, stock, image)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("sdis", $name, $price, $stock, $image);

        if ($stmt->execute()) {
            $message = "✅ Food item added successfully!";
        } else {
            $message = "❌ Failed to add food item!";
        }
    }
}
?>

<!doctype html>
<html>

<head>
<meta charset="UTF-8">
<title>Add Food Item</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    font-family: Arial, sans-serif;
}

.card{
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    border: none;
}

.preview{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:12px;
    margin-top:10px;
    display:none;
}

.form-control{
    border-radius:10px;
}

.btn{
    border-radius:10px;
}
</style>
</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card p-4 bg-white text-dark">

<h3 class="text-center mb-3">🍕 Add Food Item</h3>

<?php if($message != ""): ?>
<div class="alert alert-info text-center">
    <?= $message ?>
</div>
<?php endif; ?>

<form method="POST">

<label>Food Name</label>
<input name="name" class="form-control mb-2" placeholder="e.g. Burger" required>

<label>Price (₹)</label>
<input name="price" type="number" step="0.01" class="form-control mb-2" placeholder="e.g. 120" required>

<label>Stock</label>
<input name="stock" type="number" class="form-control mb-2" placeholder="e.g. 10" required>

<label>Image URL</label>
<input name="image" id="imageInput" class="form-control mb-2" placeholder="https://..." required>

<!-- IMAGE PREVIEW -->
<img id="preview" class="preview">

<button name="submit" class="btn btn-success w-100 mt-3">
    ➕ Add Food
</button>

<a href="admin_food.php" class="btn btn-secondary w-100 mt-2">
    ⬅ Back
</a>

</form>

</div>

</div>

</div>

</div>

<script>
/* IMAGE PREVIEW */
document.getElementById("imageInput").addEventListener("input", function () {
    const img = document.getElementById("preview");
    img.src = this.value;
    img.style.display = this.value ? "block" : "none";
});
</script>

</body>
</html>