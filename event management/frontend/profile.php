<?php
session_start();

/* Protect page */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="images/Logo.png" alt="EventAyojana Logo">
        </a>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="venue.php">Venue</a></li>
        <li><a href="registration.php">Registration</a></li>

        <?php if (isset($_SESSION['user'])): ?>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php" class="btn danger">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php" class="btn">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>


<div class="form-wrapper">
    <div class="registration-form">

        <h2>My Profile</h2>

        <label>Full Name</label>
        <input type="text" value="<?php echo $_SESSION['user']['name']; ?>" readonly>

        <label>Email</label>
        <input type="email" value="<?php echo $_SESSION['user']['email']; ?>" readonly>

        

        <br>
        <a href="logout.php">
            <button class="submit-btn">Logout</button>
        </a>

    </div>
</div>

</body>
</html>
