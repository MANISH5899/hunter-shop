<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$orders = $conn->query("
    SELECT * FROM orders 
    WHERE user_id='$uid'
    ORDER BY id DESC
");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>My Orders - Foodie Hunter</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="orders.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container py-4">

    <h3 class="mb-3">📦 My Orders</h3>

    <?php if ($orders->num_rows === 0): ?>
        <div class="alert alert-info">No orders found.</div>
    <?php else: ?>

        <?php while($o = $orders->fetch_assoc()): ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <h5 class="order-title">Order #<?= $o['id'] ?></h5>

                <p><strong>Total:</strong> ₹<?= $o['total'] ?></p>
                <p><strong>Date:</strong> <?= $o['created_at'] ?></p>

                <!-- ⭐ ORDER STATUS ADDED HERE ⭐ -->
                <p><strong>Status:</strong> 
                    <span class="badge bg-info text-dark"><?= $o['status'] ?></span>
                </p>

                <h6 class="mt-3">Items Purchased:</h6>

                <ul class="list-group list-group-flush">
                <?php
                $items = $conn->query("
                    SELECT O.qty, O.price, P.name 
                    FROM order_items O
                    JOIN products P ON O.product_id = P.id
                    WHERE O.order_id='{$o['id']}'
                ");
                while($i = $items->fetch_assoc()):
                ?>
                    <li class="list-group-item">
                        <?= $i['name'] ?>  
                        — Qty: <b><?= $i['qty'] ?></b>  
                        — ₹<?= $i['price'] ?>
                    </li>
                <?php endwhile; ?>
                </ul>

            </div>
        </div>
        <?php endwhile; ?>

    <?php endif; ?>

</div>

</body>
</html>
