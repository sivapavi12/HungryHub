<?php
session_start();
include 'db.php';

/* =========================
   DEBUG ERRORS
========================= */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   ADMIN CHECK
========================= */
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

/* =========================
   GET ID
========================= */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("Invalid food ID");
}

/* =========================
   FETCH FOOD DATA
========================= */
$stmt = $conn->prepare("SELECT * FROM food_items WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Food item not found");
}

$food = $result->fetch_assoc();

/* =========================
   UPDATE FOOD
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    $image = $food['image']; // default old image

    /* NEW IMAGE UPLOAD */
    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . basename($_FILES['image']['name']);

        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "uploads/" . $image);
    }

    /* UPDATE QUERY */
    $update = $conn->prepare("
        UPDATE food_items
        SET name=?, price=?, stock=?, image=?
        WHERE id=?
    ");

    $update->bind_param("sdisi", $name, $price, $stock, $image, $id);

    if ($update->execute()) {

        header("Location: admin_food.php?updated=1");
        exit();

    } else {
        echo "❌ Failed to update food item";
    }
}
?>

<!doctype html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Food Item</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* PAGE BACKGROUND */
body{
    background: linear-gradient(135deg, #e9f0ff, #f7f9fc);
    font-family: 'Segoe UI', sans-serif;
    padding-top: 40px;
}

/* CARD */
.card-box{
    max-width: 650px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card-box:hover{
    transform: translateY(-3px);
}

/* TITLE */
h3{
    font-weight: 700;
    color: #2c3e50;
}

/* INPUT */
.form-control{
    border-radius: 12px;
    padding: 10px;
}

.form-control:focus{
    border-color: #4a90e2;
    box-shadow: 0 0 8px rgba(74,144,226,0.3);
}

/* IMAGE */
.food-img{
    width: 130px;
    height: 130px;
    object-fit: cover;
    border-radius: 15px;
    border: 3px solid #eee;
    box-shadow: 0 5px 12px rgba(0,0,0,0.1);
}

/* IMAGE BOX */
.image-box{
    text-align: center;
    padding: 15px;
    background: #f8fafc;
    border-radius: 12px;
    margin-bottom: 15px;
}

/* BUTTONS */
.btn{
    border-radius: 25px;
    padding: 10px 18px;
    font-weight: 600;
}

.btn-primary{
    background: linear-gradient(135deg, #4a90e2, #2563eb);
    border: none;
}

.btn-primary:hover{
    transform: scale(1.05);
}

.btn-secondary:hover{
    transform: scale(1.05);
}

</style>

</head>

<body>

<div class="container">

    <div class="card-box">

        <h3 class="text-center mb-4">✏️ Edit Food Item</h3>

        <form method="POST" enctype="multipart/form-data">

            <!-- NAME -->
            <div class="mb-3">
                <label class="form-label">Food Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($food['name']) ?>" required>
            </div>

            <!-- PRICE -->
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control"
                       value="<?= $food['price'] ?>" required>
            </div>

            <!-- STOCK -->
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control"
                       value="<?= $food['stock'] ?>" required>
            </div>

            <!-- CURRENT IMAGE -->
            <div class="image-box">

                <p class="fw-bold">Current Image</p>

                <img src="uploads/<?= htmlspecialchars($food['image']) ?>"
                     class="food-img"
                     onerror="this.src='no-image.png'">

            </div>

            <!-- NEW IMAGE -->
            <div class="mb-3">
                <label class="form-label">Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <!-- BUTTONS -->
            <div class="d-flex justify-content-between">

                <a href="admin_food.php" class="btn btn-secondary">
                    ⬅ Back
                </a>

                <button class="btn btn-primary">
                    💾 Update Food
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>