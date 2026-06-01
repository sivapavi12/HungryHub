<?php
session_start();
include 'db.php';

/* 🔒 ADMIN CHECK */
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

/* 🔍 SEARCH */
$search = $_GET['search'] ?? '';

if ($search != '') {
    $stmt = $conn->prepare("SELECT * FROM food_items WHERE name LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM food_items ORDER BY id DESC");
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Food Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#0f172a,#1e293b);
    font-family: 'Segoe UI', sans-serif;
    padding-top:90px;
    color:white;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card-box{
    background:white;
    color:black;
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.food-img{
    width:65px;
    height:65px;
    object-fit:cover;
    border-radius:10px;
}

.stock-box{
    font-weight:700;
    font-size:14px;
}

.stock-low{
    color:#dc3545;
}

.stock-ok{
    color:#198754;
}

.btn{
    border-radius:10px;
    font-size:12px;
    font-weight:600;
}

.action-group{
    display:flex;
    gap:8px;
    justify-content:center;
    flex-wrap:wrap;
}

.stock-controls{
    display:flex;
    gap:5px;
    justify-content:center;
    margin-top:5px;
}

</style>
</head>

<body>

<div class="container">

<!-- TOP BAR -->
<div class="top-bar">

    <h3>📋 Food & Stock Management 🗃️</h3>

    <div class="d-flex gap-2">

        <!-- SEARCH -->
        <form method="GET"
              class="d-flex gap-2 align-items-center p-2 rounded shadow-sm"
              style="background:#ffffff;">

            <input type="text"
                   name="search"
                   class="form-control form-control-sm"
                   placeholder="🔍 Search food..."
                   value="<?= htmlspecialchars($search) ?>">

            <button type="submit" class="btn btn-primary btn-sm">
                Search
            </button>

            <?php if (!empty($search)): ?>
                <a href="admin_food.php" class="btn btn-outline-secondary btn-sm">
                    Clear
                </a>
            <?php endif; ?>

        </form>

        <!-- ADD FOOD -->
        <a href="add_food.php" class="btn btn-success">
            ➕ Add Food Item
        </a>

        <a href="admin.php" class="btn btn-light">
            ⬅ Back to Dashboard
        </a>

    </div>

</div>

<!-- TABLE -->
<div class="card-box">

<table class="table table-hover text-center align-middle">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>

<?php
$lowStock = $row['stock'] <= 5;
$outStock = $row['stock'] <= 0;
?>

<tr style="<?= $outStock ? 'opacity:0.6' : '' ?>">

    <td>#<?= $row['id'] ?></td>

    <td>
        <img src="<?= $row['image'] ?>" class="food-img">
    </td>

    <td><b><?= htmlspecialchars($row['name']) ?></b></td>

    <td>₹<?= number_format($row['price'],2) ?></td>

    <td>
        <div class="stock-box <?= $lowStock ? 'stock-low' : 'stock-ok' ?>">
            Stock: <?= $row['stock'] ?>
            <?php if ($lowStock): ?>
                ⚠ Low
            <?php endif; ?>
            <?php if ($outStock): ?>
                ❌ Out
            <?php endif; ?>
        </div>

        <div class="stock-controls">

            <a href="stock_update.php?id=<?= $row['id'] ?>&type=add"
               class="btn btn-success btn-sm <?= $outStock ? 'disabled' : '' ?>">
               ➕
            </a>

            <a href="stock_update.php?id=<?= $row['id'] ?>&type=minus"
               class="btn btn-warning btn-sm <?= $outStock ? 'disabled' : '' ?>">
               ➖
            </a>

        </div>

    </td>

    <td>

        <div class="action-group">

            <a href="edit_food.php?id=<?= $row['id'] ?>"
               class="btn btn-primary btn-sm">
               ✏️ Edit
            </a>

            <a href="delete_food.php?id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Delete this item?')">
               🗑 Delete
            </a>

        </div>

    </td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>

</div>

</body>
</html>