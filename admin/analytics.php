<?php
include "./db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Analytics</title>
<link rel="stylesheet" href="analytics.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="container">
    <h2>📊 Admin Analytics (Last 30 Days)</h2>

    <div class="chart-box">
        <h3>Total Orders Trend</h3>
        <canvas id="ordersChart"></canvas>
    </div>

    <div class="chart-box">
        <h3>Revenue Overview (₹)</h3>
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<script>
fetch("orders_summary.php")
  .then(res => res.json())
  .then(data => {
    const labels = data.labels;
    const counts = data.counts;
    const revenue = data.revenue;

    // ORDERS LINE CHART
    new Chart(document.getElementById("ordersChart"), {
      type: "line",
      data: {
        labels: labels,
        datasets: [{
          label: "Orders",
          data: counts,
          borderColor: "blue",
          fill: false,
          tension: 0.2,
          borderWidth: 2
        }]
      }
    });

    // REVENUE BAR CHART
    new Chart(document.getElementById("revenueChart"), {
      type: "bar",
      data: {
        labels: labels,
        datasets: [{
          label: "Revenue (₹)",
          data: revenue,
          backgroundColor: "green"
        }]
      }
    });
  });
</script>

</body>
</html>
