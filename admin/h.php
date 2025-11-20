<?php
include "./db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $q = $conn->query("SELECT * FROM admin WHERE username='$username'");

    if($q->num_rows==1){
        $a = $q->fetch_assoc();

        if(password_verify($password, $a['password'])){
            $_SESSION['admin'] = $a['username'];
            header("Location: dashboard.php");
        } else {
            echo "Wrong Password!";
        }
    } else {
        echo "Admin not found!";
    }
}
?>

<form method="POST">
    <h2>Admin Login</h2>
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button>Login</button>
</form>
