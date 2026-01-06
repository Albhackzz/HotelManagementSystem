<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['ajax']) && $_GET['ajax'] === 'place' && isset($_GET['did'])) {
    header('Content-Type: text/html; charset=UTF-8');
    $did = $_GET['did'];
    $query = "SELECT place_id, place_name FROM tbl_place WHERE district_id = '$did'";
    $result = mysql_query($query);
    echo "<option value=''>-- Select Place --</option>";
    while ($row = mysql_fetch_array($result)) {
        echo "<option value='{$row['place_id']}'>{$row['place_name']}</option>";
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel_name = $_POST["hotel_name"];
    $hotel_email = $_POST["hotel_email"];
    $hotel_contact = $_POST["hotel_contact"];
    $hotel_address = $_POST["hotel_address"];
    $place_id = $_POST["place_id"];
    $hotel_password = password_hash($_POST["hotel_password"], PASSWORD_DEFAULT);

    $photo_name = $_FILES["hotel_photo"]["name"];
    $photo_tmp = $_FILES["hotel_photo"]["tmp_name"];
    move_uploaded_file($photo_tmp, "../Assets/File/HotelPhoto/" . $photo_name);

    $proof_name = $_FILES["hotel_proof"]["name"];
    $proof_tmp = $_FILES["hotel_proof"]["tmp_name"];
    move_uploaded_file($proof_tmp, "../Assets/File/HotelProof/" . $proof_name);

    $ins = "INSERT INTO tbl_hotel (hotel_name, hotel_email, hotel_contact, hotel_address, place_id, hotel_photo, hotel_proof, hotel_password, hotel_status)
            VALUES ('$hotel_name', '$hotel_email', '$hotel_contact', '$hotel_address', '$place_id', '$photo_name', '$proof_name', '$hotel_password', 'pending')";
    if (mysql_query($ins)) {
        echo "<script>alert('Hotel registered successfully! Await admin approval.'); window.location.href='HotelLogin.php';</script>";
    } else {
        echo "<script>alert('Database error.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hotel Registration</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <table border="0" cellpadding="10" cellspacing="0" style="margin: auto;">
        <tr><th colspan="2"><h2>Register Your Hotel</h2></th></tr>
        <tr>
            <td>Hotel Name:</td>
            <td><input type="text" name="hotel_name" required></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" name="hotel_email" required></td>
        </tr>
        <tr>
            <td>Contact Number:</td>
            <td><input type="text" name="hotel_contact" required></td>
        </tr>
        <tr>
            <td>Address:</td>
            <td><textarea name="hotel_address" rows="3" required></textarea></td>
        </tr>
        <tr>
            <td>District:</td>
            <td>
                <select name="district_id" id="district_id" required>
                    <option value="">-- Select District --</option>
                    <?php
                    $districts = mysql_query("SELECT * FROM tbl_district");
                    while ($row = mysql_fetch_array($districts)) {
                        echo "<option value='{$row['district_id']}'>{$row['district_name']}</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
    <tr>
      <td>Place</td>
      <td>
        <select name="selpla" id="selpla" required>
          <option value="">-- Select Place --</option>
        </select>
      </td>
    </tr>
        <tr>
            <td>Hotel Photo:</td>
            <td><input type="file" name="hotel_photo" accept="image/*" required></td>
        </tr>
        <tr>
            <td>Proof Document:</td>
            <td><input type="file" name="hotel_proof" accept=".pdf,.jpg,.png" required></td>
        </tr>
        <tr>
            <td>Password:</td>
            <td><input type="password" name="hotel_password" required></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Register Hotel">
            </td>
        </tr>
    </table>
</form>

<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function(html) {
        $("#selpla").html(html);
      }
    });
  }

  document.getElementById("form1").addEventListener("submit", function(e) {
    const p1 = document.getElementById("txtpass").value;
    const p2 = document.getElementById("txtcpass").value;
    if (p1 !== p2) {
      alert("Passwords do not match!");
      e.preventDefault();
    }
  });
</script>
</body>
</html>