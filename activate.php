<?php
include "./db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query("UPDATE users SET is_active=1 WHERE id='$id'");
    echo "Your account is activated. <a href='login.php'>Login</a>";
} else {
    echo "Invalid activation link!";
}
?>
