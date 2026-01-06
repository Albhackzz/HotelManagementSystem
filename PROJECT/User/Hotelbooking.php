<?php
include("../Assets/Connection/Connection.php");
session_start();


$user_id = $_SESSION["userid"];
$hotel_id = isset($_GET["hid"]) ? $_GET["hid"] : 0;


if (isset($_GET["bookid"])) {
    $room_id = $_GET["bookid"];
    $date = date("Y-m-d");
    $ins = "INSERT INTO tbl_booking (user_id, room_id, booking_date, booking_status)
            VALUES ('$user_id', '$room_id', '$date', 'pending')";
    if (mysql_query($ins)) {
        echo "<script>alert('Room booked successfully!'); window.location.href='HotelBooking.php?hid=$hotel_id';</script>";
    } else {
        echo "<script>alert('Booking failed.');</script>";
    }
}


$rooms = mysql_query("SELECT * FROM tbl_room WHERE hotel_id = '$hotel_id' AND room_status = 'available'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book a Room</title>
</head>
<body>
<h2>Available Rooms</h2>
<table border="1" cellpadding="10" cellspacing="0" style="margin: auto;">
    <tr>
        <th>Photo</th>
        <th>Type</th>
        <th>Price</th>
        <th>Capacity</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php
    while ($row = mysql_fetch_array($rooms)) {
        echo "<tr>";
        echo "<td><img src='../Assets/File/RoomPhoto/{$row['room_photo']}' width='100'></td>";
        echo "<td>{$row['room_type']}</td>";
        echo "<td>₹{$row['room_price']}</td>";
        echo "<td>{$row['room_capacity']}</td>";
        echo "<td>{$row['room_description']}</td>";
        echo "<td><a href='HotelBooking.php?hid=$hotel_id&bookid={$row['room_id']}'>Book Now</a></td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>