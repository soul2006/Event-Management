<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <img src="images/Logo.png" alt="EventAyojana Logo">
        </a>

        <div class="menu-toggle" id="menu-toggle">
            ☰
        </div>

        <ul class="nav-links" id="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="venue.php">Venue</a></li>
            <li><a href="registration.php">Registration</a></li>

            <?php if (isset($_SESSION['user'])): ?>
                <li><a href="logout.php" class="btn danger">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php" class="btn">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<script>
    const menuToggle = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');

    </script>menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
</script>