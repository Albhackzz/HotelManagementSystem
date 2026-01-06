<?php
include("../Assets/Connection/Connection.php");
session_start();
$user_id = $_SESSION["userid"];


$query = "SELECT b.booking_id, b.booking_date, b.booking_status,
                 r.room_type, r.room_price,
                 h.hotel_name
          FROM tbl_booking b
          JOIN tbl_room r ON b.room_id = r.room_id
          JOIN tbl_hotel h ON r.hotel_id = h.hotel_id
          WHERE b.user_id = '$user_id'
          ORDER BY b.booking_date DESC";

$result = mysql_query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
</head>
<body>
<h2>Your Bookings</h2>
<table border="1" cellpadding="10" cellspacing="0" style="margin: auto;">
    <tr>
        <th>Hotel</th>
        <th>Room Type</th>
        <th>Price</th>
        <th>Date</th>
        <th>Status</th>
    </tr>
    <?php
    while ($row = mysql_fetch_array($result)) {
        echo "<tr>";
        echo "<td>{$row['hotel_name']}</td>";
        echo "<td>{$row['room_type']}</td>";
        echo "<td>₹{$row['room_price']}</td>";
        echo "<td>{$row['booking_date']}</td>";
        echo "<td>{$row['booking_status']}</td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>