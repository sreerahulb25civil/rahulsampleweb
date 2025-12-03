<?php
session_start();
include "includes/db.php";

if (isset($_POST['signup'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $sql = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$pass')";
    mysqli_query($con, $sql);

    $_SESSION['email'] = $email;
    header("Location: index.php");
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) > 0) {
        $_SESSION['email'] = $email;
        header("Location: index.php");
    } else {
        echo "<script>alert('Invalid Login');window.location.href='login.php';</script>";
    }
}
?>

