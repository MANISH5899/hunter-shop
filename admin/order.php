<?php
include "./db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$data = $conn->query("
SELECT o.id, o.total, o.created_at, u.name 
FROM orders o
JOIN users u ON o.user_id = u.id
ORDER BY o.id DESC
");

echo "<h2>All Orders</h2>";

while($o = $data->fetch_assoc()){
    echo "Order #" . $o['id'] . " | User: " . $o['name'] . " | ₹" . $o['total'] . " | " . $o['created_at'] . "<br>";
}
?>
