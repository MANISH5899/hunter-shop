<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check email exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "Email already exists!";
        exit;
    }

    $sql = "INSERT INTO users(name,email,password,is_active) 
            VALUES('$name','$email','$password',0)";

    if ($conn->query($sql)) {
        $id = $conn->insert_id;
        echo "Registration successful. Please activate your account <a href='activate.php?id=$id'>Click Here</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
