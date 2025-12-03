<?php
session_start();
include "../server.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $sql = "INSERT INTO products (name, price, description) VALUES ('$name', '$price', '$description')";
    mysqli_query($con, $sql);

    echo "<p>Product added successfully!</p>";
}
?>

<h2>Add Product</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Product Name"><br><br>
    <input type="text" name="price" placeholder="Price"><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <button type="submit">Add Product</button>
</form>
