<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

/* ORDERS */
$result = $conn->query("
    SELECT 
        orders.*,
        users.name,
        users.email,
        users.phone,
        user_addresses.address
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    LEFT JOIN user_addresses ON orders.address_id = user_addresses.id
    ORDER BY orders.id DESC
");
/* =========================
   COUNTS
========================= */

$totalOrders = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];

$pending = $conn->query("
    SELECT COUNT(*) c 
    FROM orders 
    WHERE LOWER(TRIM(status)) IN ('order placed','preparing food')
")->fetch_assoc()['c'];

$delivered = $conn->query("
    SELECT COUNT(*) c 
    FROM orders 
    WHERE LOWER(TRIM(status)) = 'delivered'
")->fetch_assoc()['c'];

/* =========================
   SALES (7 DAYS)
========================= */

$salesData = $conn->query("
    SELECT DATE(created_at) d, SUM(total) t
    FROM orders
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at)
    ORDER BY d ASC
");

$salesMap = [];

while ($r = $salesData->fetch_assoc()) {
    $salesMap[$r['d']] = $r['t'];
}

$salesLabels = [];
$salesValues = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $salesLabels[] = $date;
    $salesValues[] = $salesMap[$date] ?? 0;
}
?>

<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>HungryHub Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    margin:0;
    padding-top:90px;
    font-family:'Inter',sans-serif;
    background:linear-gradient(135deg,#071a3a,#0b2a5f,#0a1f3d);
    color:white;
}

.navbar{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
}

.stat-card{
    background:white;
    color:#111;
    padding:26px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.25);
    font-size:16px;
    font-weight:600;
}

.stat-card b{
    font-size:32px;
    display:block;
    margin-top:8px;
}

.box{
    background:white;
    color:#111;
    border-radius:18px;
    padding:24px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

table td, table th{
    font-size:15px;
    padding:12px;
    vertical-align:middle;
}

.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    color:white;
    font-weight:500;
}

.action-btns{
    display:flex;
    gap:8px;
    justify-content:center;
    flex-wrap:wrap;
}

.chart-box{
    height:340px;
}

.big-emoji{
    font-size:34px;
    vertical-align:middle;
    margin-right:8px;
    line-height:1;
}

.btn-sm{
    font-size:13px;
    font-weight:500;
}

</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top px-3">
<div class="container-fluid">

<a class="navbar-brand text-white fw-bold">🍽️ HungryHub Admin</a>

<div class="ms-auto d-flex gap-2">

<a href="index.php" class="btn btn-light btn-sm">🏠 HungryHub</a>
<a href="http://localhost/phpmyadmin" class="btn btn-info btn-sm">🗄️ MySQL</a>
<a href="admin_food.php" class="btn btn-warning btn-sm">🛒 Food & Stock</a>
<a href="admin_logout.php" class="btn btn-danger btn-sm">➡️ Logout</a>

</div>

</div>
</nav>

<div class="container">

<!-- STATUS CARDS -->
<div class="row g-4 mb-4">

<div class="col-md-4">
<div class="stat-card">
<span class="big-emoji">📦</span> TOTAL ORDERS
<b><?= $totalOrders ?></b>
</div>
</div>

<div class="col-md-4">
<div class="stat-card">
<span class="big-emoji">⏳</span> PENDING
<b><?= $pending ?></b>
</div>
</div>

<div class="col-md-4">
<div class="stat-card">
<span class="big-emoji">✅</span> DELIVERED
<b><?= $delivered ?></b>
</div>
</div>

</div>

<!-- FILTER -->
<div class="box d-flex gap-2">

<input type="date" id="dateFilter" class="form-control form-control-sm">

<select id="statusFilter" class="form-select form-select-sm">
<option value="">All Status</option>
<option value="order placed">Order Placed</option>
<option value="preparing food">Preparing food</option>
<option value="out for delivery">Out for Delivery</option>
<option value="delivered">Delivered</option>
</select>

</div>

<!-- ORDERS -->
<div class="box">

<h5 class="mb-3">
<span class="big-emoji">📦</span> Recent Orders
</h5>

<table class="table text-center align-middle">

<thead>
<tr>
<th>#</th>
<th>Date</th>
<th>User</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody id="tableBody">

<?php
$i = $result->num_rows;
while($row = $result->fetch_assoc()):
?>

<?php
$status = trim($row['status']);
$norm = strtolower($status);

$color = [
"order placed"=>"#6b7280",
"preparing food"=>"#f59e0b",
"out for delivery"=>"#2563eb",
"delivered"=>"#16a34a"
][$norm] ?? "#6b7280";
?>

<tr
data-date="<?= date('Y-m-d',strtotime($row['created_at'])) ?>"
data-status="<?= $norm ?>"
>

<td><?= $i-- ?></td>

<td><?= $row['created_at'] ?></td>

<td>
<div>#<?= $row['user_id'] ?></div>

<button class="btn btn-primary btn-sm mt-2"
onclick="toggleDetails(<?= $row['id'] ?>)">
View Customer
</button>
</td>

<td>₹<?= number_format($row['total'],2) ?></td>

<td>
<span class="status" style="background:<?= $color ?>">
<?= $status ?>
</span>
</td>

<td>
<div class="action-btns">

<a href="invoice.php?id=<?= $row['id'] ?>" class="btn btn-dark btn-sm">🧾</a>

<a href="update_status.php?id=<?= $row['id'] ?>&status=Preparing food"
class="btn btn-warning btn-sm">👨‍🍳</a>

<a href="update_status.php?id=<?= $row['id'] ?>&status=Out for Delivery"
class="btn btn-primary btn-sm">🚚</a>

<a href="update_status.php?id=<?= $row['id'] ?>&status=Delivered"
class="btn btn-success btn-sm">✔</a>

</div>
</td>

</tr>

<tr id="details-<?= $row['id'] ?>" style="display:none;">

<td colspan="6">

<div style="
background:#f8f9fa;
padding:18px;
border-radius:12px;
color:#111;
text-align:left;
">

<h6 class="mb-3">👤 Customer Details</h6>

<p><b>Name:</b> <?= $row['name'] ?? 'N/A' ?></p>
<p><b>Email:</b> <?= $row['email'] ?? 'N/A' ?></p>
<p><b>Phone:</b> <?= $row['phone'] ?? 'N/A' ?></p>
<p><b>Address:</b><br><?= nl2br($row['address'] ?? 'N/A') ?></p>
<p><b>User ID:</b> <?= $row['user_id'] ?></p>

</div>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>

<!-- GRAPH -->
<div class="box">

<h5>
<span class="big-emoji">📊</span> Sales (7 Days)
</h5>

<div class="chart-box">
<canvas id="chart"></canvas>
</div>

</div>

</div>

<script>

/* TOGGLE */
function toggleDetails(id) {
    const row = document.getElementById("details-" + id);
    row.style.display = (row.style.display === "table-row") ? "none" : "table-row";
}

/* FIXED FILTER (IMPORTANT) */
const rows = document.querySelectorAll("#tableBody tr");

document.getElementById("dateFilter").addEventListener("change", filterTable);
document.getElementById("statusFilter").addEventListener("change", filterTable);

function filterTable() {
    const d = document.getElementById("dateFilter").value;
    const v = document.getElementById("statusFilter").value;

    rows.forEach(r => {

        if (!r.dataset.date) return;

        const okDate = !d || r.dataset.date === d;
        const okStatus = !v || r.dataset.status === v;

        r.style.display = (okDate && okStatus) ? "" : "none";
    });
}

/* CHART */ 
new Chart(document.getElementById("chart"),{
type:"line",
data:{ labels: <?= json_encode($salesLabels) ?>, 
datasets:[{ label:"Sales", 
data: <?= json_encode($salesValues) ?>, 
borderColor:"#60a5fa", 
backgroundColor:"rgba(96,165,250,0.2)", 
fill:true, 
tension:0.4, 
pointRadius:4 }] }, 
options:{ responsive:true, maintainAspectRatio:false } });

/* AUTO STATUS */
setInterval(()=>{
    fetch("auto_status.php");
},30000);

</script>

</body>
</html>