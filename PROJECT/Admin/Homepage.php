<?php
include("../Assets/Connection/Connection.php");
session_start();


$adminid = $_SESSION["adminid"];


$hotel_count = mysql_num_rows(mysql_query("SELECT * FROM tbl_hotel"));
$user_count = mysql_num_rows(mysql_query("SELECT * FROM tbl_user"));
$booking_count = mysql_num_rows(mysql_query("SELECT * FROM tbl_booking"));
$pending_hotels = mysql_num_rows(mysql_query("SELECT * FROM tbl_hotel WHERE hotel_status = 'pending'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .card { border: 1px solid #ccc; padding: 20px; margin: 10px; display: inline-block; width: 200px; text-align: center; background-color: #f9f9f9; }
        .card h3 { margin: 0; font-size: 24px; }
        .card p { margin: 5px 0; }
        .nav { margin-top: 30px; }
        .nav a { display: block; margin: 10px 0; text-decoration: none; color: #007BFF; }
    </style>
</head>
<body>

    <div class="card">
        <h3><?php echo $hotel_count; ?></h3>
        <p>Total Hotels</p>
    </div>
    <div class="card">
        <h3><?php echo $user_count; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="card">
        <h3><?php echo $booking_count; ?></h3>
        <p>Total Bookings</p>
    </div>
    <div class="card">
        <h3><?php echo $pending_hotels; ?></h3>
        <p>Pending Approvals</p>
    </div>

    <div class="nav">
        <a href="AdminRegistration.php"> AdminRegistration</a>
        <a href="Editprofile.php">Editprofile</a>
        <a href="HotelReg.php">Hotel Registrartion</a>
        <a href="Place.php">Add place</a>
        <a href="UserList.php">USer LIst</a>
        <a href="Country.php">Add District</a>
        

    </div>
</body>
</html>