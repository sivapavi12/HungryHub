<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH USER DATA */
$stmt = $conn->prepare("
    SELECT name, email, phone 
    FROM users 
    WHERE id=?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* FETCH ADDRESSES */
$addrStmt = $conn->prepare("
    SELECT id, label, address 
    FROM user_addresses 
    WHERE user_id = ?
    ORDER BY id DESC
");
$addrStmt->bind_param("i", $user_id);
$addrStmt->execute();
$addresses = $addrStmt->get_result();
?>

<!doctype html>
<html>
<head>
<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0b1b3a,#102a5f);
    color:white;
    font-family: Inter, sans-serif;
}

.card-box{
    background:white;
    color:black;
    max-width:600px;
    margin:60px auto;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.addr-box{
    border:1px solid #ddd;
    padding:10px;
    border-radius:10px;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="card-box">

<h3 class="text-center mb-3">👤 My Profile</h3>

<!-- ================= PROFILE UPDATE ================= -->
<form method="POST" action="update_profile.php">

    <label>Name</label>
    <input type="text" name="name" class="form-control mb-2"
           value="<?= htmlspecialchars($user['name']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" class="form-control mb-2"
           value="<?= htmlspecialchars($user['email']) ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" class="form-control mb-3"
           value="<?= htmlspecialchars($user['phone']) ?>">

    <button class="btn btn-primary w-100">💾 Update Profile</button>
</form>

<!-- ================= SUCCESS MESSAGE ================= -->
<?php if (isset($_GET['updated'])): ?>

    <div class="alert alert-success text-center mt-3">
        Profile updated successfully!
    </div>

    <div class="d-flex gap-2 mb-3">
        <a href="index.php" class="btn btn-dark w-50">🍽️ Menu</a>
        <a href="cart.php" class="btn btn-warning w-50">🛒 Cart</a>
    </div>

<?php endif; ?>

<hr>

<!-- ================= ADD ADDRESS ================= -->
<h5>📍 Add New Address</h5>

<form method="POST" action="add_address.php">

    <select name="label" class="form-control mb-2" required>
        <option value="">Select Type</option>
        <option value="Home">🏠 Home</option>
        <option value="Work">🏢 Work</option>
        <option value="Office">🏬 Office</option>
        <option value="Other">📍 Other</option>
    </select>

    <textarea name="address" class="form-control mb-2" placeholder="Full Address" required></textarea>

    <button class="btn btn-success w-100">➕ Add Address</button>
</form>

<hr>

<!-- ================= SAVED ADDRESSES ================= -->
<h5>📍 My Saved Addresses</h5>

<?php if ($addresses->num_rows == 0): ?>

    <p class="text-muted">No addresses added yet.</p>

<?php else: ?>

    <?php while($a = $addresses->fetch_assoc()): ?>

        <div class="addr-box d-flex justify-content-between align-items-center">

            <div>
                <b><?= htmlspecialchars($a['label']) ?></b><br>
                <small><?= htmlspecialchars($a['address']) ?></small>
            </div>

            <form method="POST" action="delete_address.php"
                  onsubmit="return confirm('Delete this address?')">

                <input type="hidden" name="id" value="<?= $a['id'] ?>">

                <button class="btn btn-danger btn-sm">Delete</button>

            </form>

        </div>

    <?php endwhile; ?>

<?php endif; ?>

</div>

</body>
</html>