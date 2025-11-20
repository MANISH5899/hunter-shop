<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$user = $conn->query("SELECT * FROM users WHERE id='$uid'")->fetch_assoc();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Account - Foodie Hunter</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="account.css">
</head>

<body>
  <?php include 'navbar.php'; ?>

  <div class="container py-4">

    <h2 class="mb-4">My Account</h2>

    <div class="row">

      <!-- LEFT PANEL -->
      <div class="col-md-8">
        <div class="card mb-3 shadow-sm">
          <div class="card-body">
            <h4>Welcome, <?= htmlspecialchars($user['name']) ?></h4>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Member Since:</strong> <?= htmlspecialchars($user['created_at']) ?></p>

            <a class="btn btn-primary" href="cart.php">My Cart</a>
            <a class="btn btn-danger" href="logout.php">Logout</a>
          </div>
        </div>

        <!-- Orders Section -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h5>Your Orders</h5>

            <?php
            $orders = $conn->query("SELECT * FROM orders WHERE user_id='$uid' ORDER BY id DESC");

            if ($orders->num_rows === 0) {
                echo "<p>No orders yet.</p>";
            } else {
                echo "<ul class='list-group'>";
                while($o = $orders->fetch_assoc()) {
                    echo "<li class='list-group-item'>
                            Order #{$o['id']} — ₹{$o['total']} — {$o['created_at']}
                          </li>";
                }
                echo "</ul>";
            }
            ?>
          </div>
        </div>
      </div>

      <!-- RIGHT PANEL -->
      <div class="col-md-4">
        <div class="card p-3 shadow-sm">
          <h5>Quick Links</h5>
          <a href="index.html" class="d-block mb-2">🏠 Home</a>
          <a href="cart.php" class="d-block mb-2">🛒 My Cart</a>
          <a href="orders.php" class="d-block">📦 My Orders</a>
        </div>
      </div>

    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
