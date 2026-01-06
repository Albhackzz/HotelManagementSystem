<?php
include("../Assets/Connection/Connection.php");
session_start();

$filter = "";
if (isset($_POST["district_id"]) && $_POST["district_id"] != "") {
    $did = $_POST["district_id"];
    $filter .= " AND p.district_id = '$did'";
}
if (isset($_POST["place_id"]) && $_POST["place_id"] != "") {
    $pid = $_POST["place_id"];
    $filter .= " AND h.place_id = '$pid'";
}

$query = "SELECT h.*, p.place_name, d.district_name
          FROM tbl_hotel h
          JOIN tbl_place p ON h.place_id = p.place_id
          JOIN tbl_district d ON p.district_id = d.district_id
          WHERE h.hotel_status = 'approved' $filter";
$result = mysql_query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Hotels</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Find Hotels</h2>

<form method="POST">
    <label>District:</label>
    <select name="district_id" id="district_id">
        <option value="">-- Select District --</option>
        <?php
        $districts = mysql_query("SELECT * FROM tbl_district");
        while ($row = mysql_fetch_array($districts)) {
            echo "<option value='{$row['district_id']}'>{$row['district_name']}</option>";
        }
        ?>
    </select>

    <label>Place:</label>
    <select name="place_id" id="place_id">
        <option value="">-- Select Place --</option>
    </select>

    <input type="submit" value="Search">
</form>

<hr>

<table border="1" cellpadding="10" cellspacing="0" style="margin: auto;">
    <tr>
        <th>Photo</th>
        <th>Hotel Name</th>
        <th>Location</th>
        <th>Contact</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php
    while ($row = mysql_fetch_array($result)) {
        echo "<tr>";
        echo "<td><img src='../Assets/File/HotelPhoto/{$row['hotel_photo']}' width='100'></td>";
        echo "<td>{$row['hotel_name']}</td>";
        echo "<td>{$row['place_name']}, {$row['district_name']}</td>";
        echo "<td>{$row['hotel_contact']}</td>";
        echo "<td>{$row['hotel_address']}</td>";
        echo "<td><a href='HotelBooking.php?hid={$row['hotel_id']}'>View Rooms</a></td>";
        echo "</tr>";
    }
    ?>
</table>

<script>
    $("#district_id").change(function () {
        const did = $(this).val();
        $.get("BrowseHotels.php", { ajax: "place", did: did }, function (data) {
            $("#place_id").html(data);
        });
    });
</script>

<?php

if (isset($_GET['ajax']) && $_GET['ajax'] === 'place' && isset($_GET['did'])) {
    $did = $_GET['did'];
    $places = mysql_query("SELECT * FROM tbl_place WHERE district_id = '$did'");
    echo "<option value=''>-- Select Place --</option>";
    while ($row = mysql_fetch_array($places)) {
        echo "<option value='{$row['place_id']}'>{$row['place_name']}</option>";
    }
    exit;
}
?>
</body>
</html>