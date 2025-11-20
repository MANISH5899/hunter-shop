<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$items = $conn->query("
    SELECT cart.qty, cart.product_id, products.price, products.name, products.image
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$uid'
");

$total = 0;
?>
<!doctype html>
<html>
<head>
<title>Checkout - Foodie Hunter</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="checkout.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container py-4">
    <h3 class="mb-3">🛒 Checkout</h3>

    <table class="table table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price (₹)</th>
                <th>Subtotal (₹)</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($i = $items->fetch_assoc()):
            $sub = $i['price'] * $i['qty'];
            $total += $sub;
        ?>
        <tr>
            <td><?= htmlspecialchars($i['name']) ?></td>
            <td><?= $i['qty'] ?></td>
            <td>₹<?= $i['price'] ?></td>
            <td>₹<?= $sub ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <h4 class="text-end">Grand Total: <b>₹<?= $total ?></b></h4>

    <form action="place_order.php" method="POST">
        <input type="hidden" name="total" value="<?= $total ?>">

        <button class="btn btn-success btn-lg mt-3 w-100">
            ✔ Confirm Order
        </button>
    </form>

    <a href="cart.php" class="btn btn-outline-secondary mt-3 w-100">
        ← Back to Cart
    </a>
</div>

</body>
</html>
<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$items = $conn->query("
    SELECT cart.qty, cart.product_id, products.price, products.name, products.image
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$uid'
");

$total = 0;
?>