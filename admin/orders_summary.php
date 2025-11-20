<?php
include "./db.php";

// last 30 days
$sql = "
SELECT 
   DATE(created_at) AS day,
   COUNT(*) AS total_orders,
   SUM(total) AS revenue
FROM orders
WHERE created_at >= DATE(NOW()) - INTERVAL 30 DAY
GROUP BY DATE(created_at)
ORDER BY day ASC
";

$result = $conn->query($sql);

$labels = [];
$counts = [];
$revenue = [];

while($row = $result->fetch_assoc()){
    $labels[] = $row['day'];
    $counts[] = $row['total_orders'];
    $revenue[] = $row['revenue'] ? $row['revenue'] : 0;
}

echo json_encode([
    "labels" => $labels,
    "counts" => $counts,
    "revenue" => $revenue
]);
?>
