<?php
session_start();

// Example array of venues (replace with DB query if needed)
$venue_list = [
    ["name"=>"Royal party palace","address"=>"Nadasan, Hetauda","price"=>"40000","hall"=>"2","image"=>"royal.jpg"],
    ["name"=>"Hetauda party palace","address"=>"Hetauda-4","price"=>"25000","hall"=>"2","image"=>"hetauda.jpg"],
    ["name"=>"Bakumari party palace","address"=>"Gatthaghar, Hetauda","price"=>"30000","hall"=>"2","image"=>"bakumari.jpg"],
    ["name"=>"Jay Ganesh party palace","address"=>"Sankatapur, Hetauda","price"=>"25000","hall"=>"3","image"=>"jayganesh.jpg"],
    ["name"=>"Galaxy Banquet Hall","address"=>"Hetauda-2","price"=>"35000","hall"=>"2","image"=>"galaxy.jpg"],
    ["name"=>"Sunrise Palace","address"=>"Hetauda-5","price"=>"28000","hall"=>"2","image"=>"sunrise.jpg"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Venue | Event Ayojana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Venue card styling */
        .venue-card img {
            height: 150px;
            object-fit: cover;
        }

        #venueContainer::-webkit-scrollbar { display: none; }
        #venueContainer { -ms-overflow-style: none; scrollbar-width: none; }

        /* Footer styling */
        footer {
            background: #343a40;
            color: #fff;
            padding: 40px 0;
            text-align: center;
        }
        footer h4 { font-weight: bold; margin-bottom: 15px; }
        footer p { font-style: italic; font-size: 1.2rem; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/images/Logo.png" alt="Logo" height="50">
        </a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="venue.php">Venue</a></li>
            <li class="nav-item"><a class="nav-link" href="registration.php">Registration</a></li>
            <?php if(isset($_SESSION['user'])): ?>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="signup.php">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Intro paragraph -->
<div class="container my-5">
    <h2 class="mb-3 text-center">Our Venues</h2>
    <p class="text-center lead">
        Discover the perfect venue for your next event! From elegant banquet halls to cozy outdoor gardens,
        we offer a variety of spaces to suit weddings, birthdays, corporate events, and more.
        Browse through our listed venues, view photos, and book the space that matches your style and budget.
    </p>
</div>

<!-- Venue Cards with horizontal scroll -->
<div class="container my-5">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-primary me-2" id="scrollLeft">&larr;</button>

        <div class="overflow-auto d-flex" id="venueContainer" style="scroll-behavior:smooth; white-space: nowrap;">
            <?php foreach($venue_list as $venue): ?>
                <div class="card me-3" style="min-width:250px;">
                    <img src="assets/images/<?php echo $venue['image']; ?>" class="card-img-top" alt="<?php echo $venue['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $venue['name']; ?></h5>
                        <p class="card-text">
                            Address: <?php echo $venue['address']; ?><br>
                            Price: NRS <?php echo $venue['price']; ?><br>
                            Hall: <?php echo $venue['hall']; ?>
                        </p>
                        <form action="registration.php" method="GET">
                            <input type="hidden" name="venue" value="<?php echo $venue['name']; ?>">
                            <button type="submit" class="btn btn-success btn-sm">Book Now</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="btn btn-outline-primary ms-2" id="scrollRight">&rarr;</button>
    </div>
</div>

<!-- Footer with slogan -->
<footer>
    <div class="container">
        <h4>Event Ayojana</h4>
        <p>"Turning your dreams into unforgettable memories!"</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Scroll Buttons JS -->
<script>
const container = document.getElementById("venueContainer");
const scrollAmount = 300;

document.getElementById("scrollLeft").addEventListener("click", () => {
    container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
});

document.getElementById("scrollRight").addEventListener("click", () => {
    container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
});
</script>

</body>
</html>
