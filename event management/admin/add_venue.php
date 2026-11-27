<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD']=="POST"){
    $venue_name = mysqli_real_escape_string($conn,$_POST['venue_name']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $price = mysqli_real_escape_string($conn,$_POST['price']);
    $hall = (int)$_POST['hall'];

    $sql = "INSERT INTO venues (venue_name,address,price,hall) VALUES ('$venue_name','$address','$price','$hall')";
    if(mysqli_query($conn,$sql)){
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
?>
