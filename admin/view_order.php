<?php
session_start();
include "./db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$order_id = $_GET['id'];

$order = $conn->query("SELECT * FROM orders WHERE id='$order_id'")->fetch_assoc();

$items = $conn->query("
    SELECT O.qty, O.price, P.name 
    FROM order_items O
    JOIN products P ON O.product_id=P.id
    WHERE O.order_id='$order_id'
");
?>
<!doctype html>
<html>
<head>
<title>Order #<?= $order_id ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h3>Order #<?= $order_id ?></h3>
    <p><strong>Total:</strong> ₹<?= $order['total'] ?></p>
    <p><strong>Status:</strong> <?= $order['status'] ?></p>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price (₹)</th>
            </tr>
        </thead>

        <tbody>
        <?php while($i = $items->fetch_assoc()): ?>
        <tr>
            <td><?= $i['name'] ?></td>
            <td><?= $i['qty'] ?></td>
            <td><?= $i['price'] ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a href="admin_orders.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
