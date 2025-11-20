<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Login required";
    exit;
}

$cart_id = $_POST['cart_id'];
$action  = $_POST['action'];

// Get current quantity
$item = $conn->query("SELECT qty FROM cart WHERE id='$cart_id'")->fetch_assoc();
$qty = $item['qty'];

if ($action === "inc") {
    $qty++;
} elseif ($action === "dec" && $qty > 1) {
    $qty--;
} else {
    // If qty = 1 and user decreases → delete item
    $conn->query("DELETE FROM cart WHERE id='$cart_id'");
    header("Location: cart.php");
    exit;
}

$conn->query("UPDATE cart SET qty='$qty' WHERE id='$cart_id'");
header("Location: cart.php");
exit;
?>
