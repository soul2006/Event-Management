<?php
session_start();
include "config/db.php";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) {

            $_SESSION['user'] = [
                'name'  => $row['name'],
                'email' => $row['email'],
                'phone' => $row['phone']
            ];

            header("Location: profile.php");
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="assets/images/Logo.png" alt="EventAyojana Logo">
            <link rel="stylesheet" href="assets/css/style.css">
</head>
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

<hr>

<!-- Login Form -->
<h2>Login</h2>

<?php if (isset($error)): ?>
    <p><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

</body>
</html>
