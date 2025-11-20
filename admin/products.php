<?php
include "./db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$data = $conn->query("SELECT * FROM products");

echo "<h2>All Products</h2>";

while($p = $data->fetch_assoc()){
    echo $p['name']." - ₹".$p['price']." 
    <a href='delete.php?id=".$p['id']."'>Delete</a>
    <br>";
}
?>
