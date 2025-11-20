<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user_id'];

$items = $conn->query("
    SELECT cart.id AS cart_id, cart.qty, products.id AS pid, products.name, products.price, products.image 
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user'
");

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Cart - Foodie Hunter</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="cart.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container py-4">
    <h3 class="mb-4">🛒 Your Cart</h3>

    <?php if ($items->num_rows == 0): ?>
        <div class="alert alert-warning">Your cart is empty.</div>
        <a href="index.html" class="btn btn-primary">Continue Shopping</a>
    <?php else: ?>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Qty</th>
                <th>Price (₹)</th>
                <th>Total (₹)</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php 
        $grand = 0;
        while ($row = $items->fetch_assoc()):
            $sub = $row['price'] * $row['qty'];
            $grand += $sub;
        ?>
            <tr>
                <td><img src="images/<?= $row['image'] ?>" class="cart-img"></td>
                <td><?= $row['name'] ?></td>

                <td>
                    <form method="POST" action="update_qty.php" class="qtyForm">
                        <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">

                        <button class="btn btn-sm btn-outline-secondary" name="action" value="dec">-</button>
                        <span class="mx-2"><?= $row['qty'] ?></span>
                        <button class="btn btn-sm btn-outline-secondary" name="action" value="inc">+</button>
                    </form>
                </td>

                <td>₹<?= $row['price'] ?></td>
                <td>₹<?= $sub ?></td>

                <td>
                    <a href="delete_cart.php?id=<?= $row['cart_id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Remove this item?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="text-end">
        <h4>Grand Total: <strong>₹<?= $grand ?></strong></h4>
        <a href="checkout.php" class="btn btn-success btn-lg mt-2">Proceed to Checkout</a>
    </div>

    <?php endif; ?>
</div>

</body>
</html>
