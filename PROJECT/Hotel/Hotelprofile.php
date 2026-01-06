<?php
include("../Assets/Connection/Connection.php");
session_start();
$hotel_id = $_SESSION["hotel_id"];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel_name = $_POST["hotel_name"];
    $hotel_contact = $_POST["hotel_contact"];
    $hotel_address = $_POST["hotel_address"];

    if ($_FILES["hotel_photo"]["name"] != "") {
        $photo_name = $_FILES["hotel_photo"]["name"];
        $photo_tmp = $_FILES["hotel_photo"]["tmp_name"];
        move_uploaded_file($photo_tmp, "../Assets/File/HotelPhoto/" . $photo_name);
        mysql_query("UPDATE tbl_hotel SET hotel_photo = '$photo_name' WHERE hotel_id = '$hotel_id'");
    }


    if ($_FILES["hotel_proof"]["name"] != "") {
        $proof_name = $_FILES["hotel_proof"]["name"];
        $proof_tmp = $_FILES["hotel_proof"]["tmp_name"];
        move_uploaded_file($proof_tmp, "../Assets/File/HotelProof/" . $proof_name);
        mysql_query("UPDATE tbl_hotel SET hotel_proof = '$proof_name' WHERE hotel_id = '$hotel_id'");
    }


    if ($_POST["hotel_password"] != "") {
        $hashed = password_hash($_POST["hotel_password"], PASSWORD_DEFAULT);
        mysql_query("UPDATE tbl_hotel SET hotel_password = '$hashed' WHERE hotel_id = '$hotel_id'");
    }


    mysql_query("UPDATE tbl_hotel SET hotel_name = '$hotel_name', hotel_contact = '$hotel_contact', hotel_address = '$hotel_address' WHERE hotel_id = '$hotel_id'");
    echo "<script>alert('Profile updated successfully'); window.location.href='HotelProfile.php';</script>";
}


$query = mysql_query("SELECT * FROM tbl_hotel WHERE hotel_id = '$hotel_id'");
$row = mysql_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hotel Profile</title>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <table border="0" cellpadding="10" cellspacing="0" style="margin: auto;">
        <tr><th colspan="2"><h2>Update Hotel Profile</h2></th></tr>
        <tr>
            <td>Name:</td>
            <td><input type="text" name="hotel_name" value="<?php echo $row['hotel_name']; ?>" required></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" value="<?php echo $row['hotel_email']; ?>" disabled></td>
        </tr>
        <tr>
            <td>Contact:</td>
            <td><input type="text" name="hotel_contact" value="<?php echo $row['hotel_contact']; ?>" required></td>
        </tr>
        <tr>
            <td>Address:</td>
            <td><textarea name="hotel_address" rows="3" required><?php echo $row['hotel_address']; ?></textarea></td>
        </tr>
        <tr>
            <td>Current Photo:</td>
            <td><img src="../Assets/File/HotelPhoto/<?php echo $row['hotel_photo']; ?>" width="100"><br>
                <input type="file" name="hotel_photo" accept="image/*">
            </td>
        </tr>
        <tr>
            <td>Current Proof:</td>
            <td><a href="../Assets/File/HotelProof/<?php echo $row['hotel_proof']; ?>" target="_blank">View Proof</a><br>
                <input type="file" name="hotel_proof" accept=".pdf,.jpg,.png">
            </td>
        </tr>
        <tr>
            <td>New Password:</td>
            <td><input type="password" name="hotel_password" placeholder="Leave blank to keep current"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Update Profile">
            </td>
        </tr>
    </table>
</form>
</body>
</html>