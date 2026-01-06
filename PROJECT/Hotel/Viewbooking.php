<?php
include("../Assets/Connection/Connection.php");
session_start();

$con = mysql_connect("localhost", "root", "") or die("Connection failed");
mysql_select_db("your_database_name", $con); // Replace with your DB name

$hotel_id = $_SESSION["hotel_id"];


if (isset($_GET["updateid"]) && isset($_GET["status"])) {
    $bid = $_GET["updateid"];
    $status = $_GET["status"];
    mysql_query("UPDATE tbl_booking SET booking_status = '$status' WHERE booking_id = '$bid'");
    echo "<script>window.location.href='ViewBooking.php';</script>";
}


$query = "SELECT b.booking_id, b.booking_date, b.booking_status,
                 r.room_type, r.room_price,
                 u.user_name, u.user_email
          FROM tbl_booking b
          JOIN tbl_room r ON b.room_id = r.room_id
          JOIN tbl_user u ON b.user_id = u.user_id
          WHERE r.hotel_id = '$hotel_id'
          ORDER BY b.booking_date DESC";

$result = mysql_query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Bookings</title>
</head>
<body>
<h2>Room Bookings</h2>
<table border="1" cellpadding="10" cellspacing="0" style="margin: auto;">
    <tr>
        <th>User Name</th>
        <th>Email</th>
        <th>Room Type</th>
        <th>Price</th>
        <th>Booking Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php
    while ($row = mysql_fetch_array($result)) {
        echo "<tr>";
        echo "<td>{$row['user_name']}</td>";
        echo "<td>{$row['user_email']}</td>";
        echo "<td>{$row['room_type']}</td>";
        echo "<td>₹{$row['room_price']}</td>";
        echo "<td>{$row['booking_date']}</td>";
        echo "<td>{$row['booking_status']}</td>";
        echo "<td>
                <a href='ViewBooking.php?updateid={$row['booking_id']}&status=confirmed'>Confirm</a> |
                <a href='ViewBooking.php?updateid={$row['booking_id']}&status=cancelled'>Cancel</a>
              </td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>