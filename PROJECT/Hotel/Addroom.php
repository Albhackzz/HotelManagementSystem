<?php
include("../Assets/Connection/Connection.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel_id = $_SESSION["hotel_id"];
    $room_type = $_POST["room_type"];
    $room_price = $_POST["room_price"];
    $room_capacity = $_POST["room_capacity"];
    $room_description = $_POST["room_description"];

    $photo_name = $_FILES["room_photo"]["name"];
    $photo_tmp = $_FILES["room_photo"]["tmp_name"];
    move_uploaded_file($photo_tmp, "../Assets/File/RoomPhoto/" . $photo_name);

    $ins = "INSERT INTO tbl_room (hotel_id, room_type, room_price, room_capacity, room_description, room_photo, room_status)
            VALUES ('$hotel_id', '$room_type', '$room_price', '$room_capacity', '$room_description', '$photo_name', 'available')";
    if (mysql_query($ins)) {
        echo "<script>alert('Room added successfully'); window.location.href='AddRoom.php';</script>";
    } else {
        echo "<script>alert('Database error');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Room</title>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <table border="0" cellpadding="10" cellspacing="0" style="margin: auto;">
        <tr><th colspan="2"><h2>Add New Room</h2></th></tr>
        <tr>
            <td>Room Type:</td>
            <td><input type="text" name="room_type" required></td>
        </tr>
        <tr>
            <td>Price (per night):</td>
            <td><input type="number" name="room_price" required></td>
        </tr>
        <tr>
            <td>Capacity:</td>
            <td><input type="number" name="room_capacity" required></td>
        </tr>
        <tr>
            <td>Description:</td>
            <td><textarea name="room_description" rows="3" required></textarea></td>
        </tr>
        <tr>
            <td>Room Photo:</td>
            <td><input type="file" name="room_photo" accept="image/*" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Add Room">
            </td>
        </tr>
    </table>
</form>
</body>
</html>