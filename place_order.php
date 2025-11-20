<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid   = $_SESSION['user_id'];
$total = $_POST['total'];

// Save main order
$conn->query("INSERT INTO orders (user_id, total, status) VALUES ('$uid', '$total', 'Pending')");
$order_id = $conn->insert_id;

// Insert all cart items into order_items
$cart = $conn->query("
    SELECT cart.qty, cart.product_id, products.price, products.name
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$uid'
");

while ($row = $cart->fetch_assoc()) {
    $pid = $row['product_id'];
    $qty = $row['qty'];
    $price = $row['price'];

    $conn->query("
       INSERT INTO order_items(order_id, product_id, qty, price)
       VALUES('$order_id', '$pid', '$qty', '$price')
    ");
}

// Clear cart after placing order
$conn->query("DELETE FROM cart WHERE user_id='$uid'");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Order Success - Foodie Hunter</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="order_success.css">
</head>

<body>

<div class="success-container">
    <div class="card success-card shadow-lg">
        <div class="card-body text-center">
            <h1 class="text-success">✔ Order Placed!</h1>
            <p class="lead">Your order has been placed successfully.</p>

            <div class="details-box">
                <p><strong>Order ID:</strong> #<?= $order_id ?></p>
                <p><strong>Total Paid:</strong> ₹<?= $total ?></p>
            </div>

            <a href="orders.php" class="btn btn-primary mt-3 w-100">
                View My Orders
            </a>

            <a href="index.html" class="btn btn-outline-secondary mt-2 w-100">
                Continue Shopping
            </a>
        </div>
    </div>
</div>

</body>
</html>
