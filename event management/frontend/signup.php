<?php
session_start();
include "config/db.php"; // Your database connection

if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered";
        } else {
            // Insert new user
            $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['user'] = [
                    'name' => $name,
                    'email' => $email,
                    'phone' => '' // empty for now
                ];
                header("Location: profile.php");
                exit();
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up | Event Ayojana</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        // Toggle password visibility
        function togglePassword(id, toggleId) {
            const input = document.getElementById(id);
            const toggle = document.getElementById(toggleId);
            if (input.type === "password") {
                input.type = "text";
                toggle.textContent = "🙈"; // Eye closed
            } else {
                input.type = "password";
                toggle.textContent = "👁️"; // Eye open
            }
        }
    </script>
</head>
<body>

<nav class="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="assets/images/Logo.png" alt="EventAyojana Logo">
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

<!-- Background wrapper -->
<div class="auth-bg">

    <form class="auth-form" method="POST">
        <h2>Create Account</h2>

        <?php if (isset($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <label>Full Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password</label><br>
        <div style="position: relative;">
            <input type="password" name="password" id="password" required>
            <span style="cursor:pointer; position:absolute; right:5px; top:5px;" id="togglePassword" onclick="togglePassword('password','togglePassword')">👁️</span>
        </div>
        <br>

        <label>Confirm Password</label><br>
        <div style="position: relative;">
            <input type="password" name="confirm_password" id="confirm_password" required>
            <span style="cursor:pointer; position:absolute; right:5px; top:5px;" id="toggleConfirm" onclick="togglePassword('confirm_password','toggleConfirm')">👁️</span>
        </div>
        <br>

        <button type="submit" name="signup">Sign Up</button>

        <p>
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </form>

</div>

</body>
</html>
