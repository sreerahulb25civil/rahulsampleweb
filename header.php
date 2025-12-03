<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Commerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">MyShop</div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="#">Products</a>

        <?php if(isset($_SESSION['email'])): ?>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="signup.php" class="btn">Signup</a>
        <?php endif; ?>
    </div>
</div>
