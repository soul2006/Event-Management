<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EventAyojana</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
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

<!-- ================= HERO SECTION ================= -->
<section class="hero">
    <div class="hero-content">
        <h1>We don’t just plan events,<br>we create memories.</h1>
        <p>Plan, book, and manage your events effortlessly</p>
        <a href="registration.php" class="btn hero-btn">Get Started</a>
    </div>
</section>

<!-- ================= FEATURES ================= -->
<section class="cards">

    <div class="card">
        <h3>📍 Venue Booking</h3>
        <p>
            Discover the perfect venue for your event.
            Browse options, compare spaces, and book seamlessly.
        </p>
    </div>

    <div class="card">
        <h3>🎉 Event Planning</h3>
        <p>
            From start to finish, manage every detail easily.
            Stress-free planning made simple.
        </p>
    </div>

    <div class="card">
        <h3>ℹ️ About Us</h3>
        <p>
            We help turn your ideas into unforgettable moments,
            whether it’s a small gathering or a grand celebration.
        </p>
    </div>

</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div>
        © 2025 <strong>EventAyojana</strong>. All rights reserved.
    </div>

    <div>
        <strong>Contact Info</strong><br>
        📧 eventayojana@gmail.com<br>
        📞 +977-9864739827<br>
        📍 Hetauda-05, Palpa
    </div>
</footer>

</body>
</html>

