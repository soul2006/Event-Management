<?php
session_start();
include "../frontend/config/db.php"; // Adjust the path to your db.php

// Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// Handle Add Venue
if(isset($_POST['add_venue'])){
    $venue_name = mysqli_real_escape_string($conn, $_POST['venue_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $hall = (int)$_POST['hall'];

    mysqli_query($conn, "INSERT INTO venues (venue_name,address,price,hall) VALUES ('$venue_name','$address','$price','$hall')");
}

// Fetch registrations & venues
$registrations = mysqli_query($conn, "SELECT * FROM event_registration ORDER BY id DESC");
$venues = mysqli_query($conn, "SELECT * FROM venues ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Event Ayojana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Event Ayojana Admin</a>
        <div class="d-flex">
            <a class="btn btn-light me-2" href="../index.php">Go to Homepage</a>
            <span class="navbar-text text-white me-3">Hello, <?php echo $_SESSION['admin']['name']; ?></span>
            <a class="btn btn-danger" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <!-- Event Registrations -->
    <h3>Event Registrations</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-success">
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Event</th>
                    <th>Venue</th><th>Participants</th><th>Budget</th><th>Payment</th>
                    <th>Special Req</th><th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($registrations)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['event_name']; ?></td>
                        <td><?php echo $row['venue_name']; ?></td>
                        <td><?php echo $row['participants']; ?></td>
                        <td><?php echo $row['estimated_budget']; ?></td>
                        <td><?php echo $row['payment_method']; ?></td>
                        <td><?php echo $row['special_requirement']; ?></td>
                        <td><?php echo $row['registered_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Venue Management -->
    <h3 class="mt-5">Venues</h3>
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#addVenueForm">Add New Venue</button>
    
    <div class="collapse mb-3" id="addVenueForm">
        <div class="card card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Venue Name</label>
                    <input type="text" name="venue_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Price</label>
                    <input type="text" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Number of Halls</label>
                    <input type="number" name="hall" class="form-control" required>
                </div>
                <button type="submit" name="add_venue" class="btn btn-success">Add Venue</button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>ID</th><th>Venue Name</th><th>Address</th><th>Price</th><th>Halls</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($venues)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['venue_name']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['price']; ?></td>
                        <td><?php echo $row['hall']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
