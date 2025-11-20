<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo 0;
    exit;
}

$uid = $_SESSION['user_id'];

$q = $conn->query("SELECT SUM(qty) AS c FROM cart WHERE user_id='$uid'");
$r = $q->fetch_assoc();

echo $r['c'] ?? 0;
?>
