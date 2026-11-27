<?php 
session_start();

// Example venue names
$venues = [
    "Royal party palace",
    "Hetauda party palace",
    "Bakumari party palace",
    "Jay Ganesh party palace",
    "Galaxy Banquet Hall",
    "Sunrise Palace"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration | Event Ayojana</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
        <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .form-container { max-width:500px; margin:50px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px #ccc;}
        .form-container input, .form-container select, .form-container textarea { width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
        .submit-btn { width:100%; padding:10px; border:none; border-radius:5px; background:#28a745; color:#fff; cursor:pointer;}
        .submit-btn:hover { background:#218838; }
    
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo"><img src="assets/images/Logo.png" alt="Event Ayojana"></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="venue.php">Venue</a></li>
        <li><a href="registration.php" class="active">Registration</a></li>
        <?php if(isset($_SESSION['user'])): ?>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php" class="signup-btn">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- FORM -->
<div class="form-container">
    <form method="POST" action="registration_process.php" id="registrationForm">
        <h2>Welcome to Event Ayojana</h2>

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="text" name="event_name" placeholder="Event Name" required>

        <!-- Venue as editable dropdown -->
        <label for="venue_name">Venue Name</label>
        <input list="venue_list" name="venue_name" placeholder="Type or select venue" required>
        <datalist id="venue_list">
            <?php foreach($venues as $venue): ?>
                <option value="<?= htmlspecialchars($venue) ?>"></option>
            <?php endforeach; ?>
        </datalist>

        <div class="row">
            <input type="number" name="participants" placeholder="Participants" required>
            <input type="text" name="budget" placeholder="Estimated Budget" required>
        </div>

        <select name="payment_method" required>
            <option value="">Payment Method</option>
            <option value="cash">Cash</option>
            <option value="online">Online</option>
        </select>

        <textarea name="special_req" placeholder="Special Requirement (optional)"></textarea>

        <div class="terms">
            <input type="checkbox" id="terms" required>
            <label for="terms">I agree to the terms & conditions</label>
        </div>

        <button type="submit" class="submit-btn">Register Now</button>
    </form>
</div>

<!-- JS Validation -->
<script>
document.getElementById("registrationForm").addEventListener("submit", function(e) {
    const phone = document.querySelector("input[name='phone']").value.trim();
    const participants = parseInt(document.querySelector("input[name='participants']").value, 10);

    if(phone.length < 10){
        alert("Phone number must be at least 10 digits.");
        e.preventDefault();
    }

    if(isNaN(participants) || participants <= 0){
        alert("Participants must be greater than zero.");
        e.preventDefault();
    }
});
</script>

</body>
</html>
