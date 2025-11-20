<?php
session_start();
include "./db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$orders = $conn->query("
    SELECT O.*, U.name AS username 
    FROM orders O 
    JOIN users U ON O.user_id = U.id
    ORDER BY O.id DESC
");
?>
<!doctype html>
<html>
<head>
<title>Admin - Manage Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="admin_orders.css">
</head>
<body>

<div class="container py-4">
    <h3>📦 Manage Orders</h3>

    <table class="table table-bordered shadow-sm mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Total (₹)</th>
                <th>Status</th>
                <th>Date</th>
                <th>Items</th>
                <th>Update</th>
            </tr>
        </thead>

        <tbody>
        <?php while($o = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= $o['username'] ?></td>
            <td><?= $o['total'] ?></td>
            <td>
                <form action="update_order_status.php" method="POST">
                    <input type="hidden" name="id" value="<?= $o['id'] ?>">

                    <select name="status" class="form-select form-select-sm">
                        <option <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                        <option <?= $o['status']=='Confirmed'?'selected':'' ?>>Confirmed</option>
                        <option <?= $o['status']=='Preparing'?'selected':'' ?>>Preparing</option>
                        <option <?= $o['status']=='Out for Delivery'?'selected':'' ?>>Out for Delivery</option>
                        <option <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                        <option <?= $o['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                    </select>
            </td>

            <td><?= $o['created_at'] ?></td>
            <td>
                <a class="btn btn-secondary btn-sm" href="view_order.php?id=<?= $o['id'] ?>">View</a>
            </td>

            <td>
                <button class="btn btn-primary btn-sm">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
