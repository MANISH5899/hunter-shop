<?php
include "./db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

echo "<h1>Admin Dashboard</h1>";
echo "<a href='add-product.php'>Add Product</a><br><br>";
echo "<a href='products.php'>Manage Products</a><br><br>";
echo "<a href='orders.php'>View Orders</a><br><br>";
echo "<a href='logout.php'>Logout</a>";
?>
