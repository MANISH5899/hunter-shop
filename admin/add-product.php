<?php
include "./db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = $_POST["name"];
    $price = $_POST["price"];

    // image upload
    $file = $_FILES["img"]["name"];
    $tmp  = $_FILES["img"]["tmp_name"];

    $folder = "../images/" . $file;

    if (move_uploaded_file($tmp, $folder)) {
        $sql = "INSERT INTO products(name, price, image)
                VALUES('$name', '$price', '$file')";
        $conn->query($sql);

        $message = "✅ Product Added Successfully!";
    } else {
        $message = "❌ Image Upload Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="add_product.css">
</head>
<body>

<div class="container">
    <h2>Add New Product</h2>

    <?php if ($message != ""): ?>
        <div class="msg-box"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="product-form">

        <label>Product Name</label>
        <input type="text" name="name" placeholder="Enter product name" required>

        <label>Price (₹)</label>
        <input type="number" name="price" placeholder="Enter price" required>

        <label>Upload Image</label>
        <input type="file" name="img" accept="image/*" required>

        <button type="submit">Add Product</button>
    </form>
</div>

</body>
</html>
