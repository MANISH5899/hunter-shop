<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Please login first";
    exit;
}

$user = $_SESSION['user_id'];
$product_id = $_POST['product_id']; // FIXED

// Validate product
$prod = $conn->query("SELECT * FROM products WHERE id='$product_id'");
if ($prod->num_rows == 0) {
    echo "Invalid product!";
    exit;
}

// Check if item exists in cart
$check = $conn->query("SELECT * FROM cart WHERE user_id='$user' AND product_id='$product_id'");

if ($check->num_rows > 0) {
    $conn->query("UPDATE cart SET qty = qty + 1 
                  WHERE user_id='$user' AND product_id='$product_id'");
    echo "Quantity updated";
} else {
    $conn->query("INSERT INTO cart(user_id,product_id,qty)
                  VALUES('$user','$product_id',1)");
    echo "Added to cart";
}
?>
