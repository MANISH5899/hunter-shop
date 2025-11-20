<?php
session_start();
include "./db.php";

if (!isset($_SESSION['user_id'])) { echo "Login required"; exit; }

$id = $_GET['id'];

$conn->query("DELETE FROM cart WHERE id='$id'");
header("Location: cart.php");
exit;
?>
