<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<h1>Admin Dashboard</h1>

<ul>
    <li><a href="add_product.php">Add Product</a></li>
    <li><a href="view_products.php">View Products</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
