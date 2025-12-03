<?php include "includes/header.php"; ?>
<?php include "includes/db.php"; ?>

<div class="form-container">
    <h2>Create Account</h2>

    <form action="server.php" method="POST">
        <input type="hidden" name="signup">

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>

        <button type="submit" class="btn-primary">Signup</button>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>

<?php include "includes/footer.php"; ?>
