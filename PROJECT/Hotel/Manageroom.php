<?php
include("../Assets/Connection/Connection.php");
session_start();

$hotel_id = $_SESSION["hotel_id"];

if (isset($_GET["delid"])) {
    $delid = $_GET["delid"];
    mysql_query("DELETE FROM tbl_room WHERE room_id = '$delid' AND hotel_id = '$hotel_id'");
    echo "<script>alert('Room deleted'); window.location.href='ManageRoom.php';</script>";
}


if (isset($_GET["toggleid"])) {
    $toggleid = $_GET["toggleid"];
    $get = mysql_query("SELECT room_status FROM tbl_room WHERE room_id = '$toggleid' AND hotel_id = '$hotel_id'");
    if ($row = mysql_fetch_array($get)) {
        $new_status = ($row["room_status"] === "available") ? "inactive" : "available";
        mysql_query("UPDATE tbl_room SET room_status = '$new_status' WHERE room_id = '$toggleid'");
        echo "<script>window.location.href='ManageRoom.php';</script>";
    }
}


$rooms = mysql_query("SELECT * FROM tbl_room WHERE hotel_id = '$hotel_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Rooms</title>
</head>
<body>
<h2>Your Rooms</h2>
<table border="1" cellpadding="10" cellspacing="0" style="margin: auto;">
    <tr>
        <th>Photo</th>
        <th>Type</th>
        <th>Price</th>
        <th>Capacity</th>
        <th>Description</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php
    while ($row = mysql_fetch_array($rooms)) {
        echo "<tr>";
        echo "<td><img src='../Assets/File/RoomPhoto/{$row['room_photo']}' width='100'></td>";
        echo "<td>{$row['room_type']}</td>";
        echo "<td>₹{$row['room_price']}</td>";
        echo "<td>{$row['room_capacity']}</td>";
        echo "<td>{$row['room_description']}</td>";
        echo "<td>{$row['room_status']}</td>";
        echo "<td>
                <a href='ManageRoom.php?toggleid={$row['room_id']}'>Toggle Status</a> |
                <a href='ManageRoom.php?delid={$row['room_id']}' onclick=\"return confirm('Delete this room?')\">Delete</a>
              </td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>