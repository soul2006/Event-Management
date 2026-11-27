
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "config/db.php";


// Connect to database (optional if included in db.php)
$conn = mysqli_connect("localhost", "root", "", "eventayojana");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Use the same names as in form
    $full_name          = $_POST['name'];
    $email              = $_POST['email'];
    $phone              = $_POST['phone'];
    $event_name         = $_POST['event_name'];
    $venue_name         = $_POST['venue_name'];
    $participants       = $_POST['participants'];
    $estimated_budget   = $_POST['budget'];
    $payment_method     = $_POST['payment_method'];
    $special_requirement= $_POST['special_req'];

    // Insert into database
    $sql = "INSERT INTO event_registration
            (full_name, email, phone, event_name, venue_name, participants, estimated_budget, payment_method, special_requirement) 
            VALUES 
            ('$full_name', '$email', '$phone', '$event_name', '$venue_name', '$participants', '$estimated_budget', '$payment_method', '$special_requirement')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful!'); window.location='registration.php';</script>";
    } else {
        echo "<script>alert('Error occurred: ". mysqli_error($conn) ."'); window.location='registration.php';</script>";
    }
}

mysqli_close($conn);
