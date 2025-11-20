<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if ($row['is_active'] == 0) {
            echo "Your account is not activated!";
            exit;
        }

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            header("Location: index.html");
            exit;
        } else {
            echo "Wrong password!";
        }
    } else {
        echo "Email not registered!";
    }
}
?>
