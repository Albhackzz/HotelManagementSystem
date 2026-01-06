<?php
include("../Assets/Connection/Connection.php");
session_start();

$user_id = $_SESSION["userid"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST["user_name"];
    $user_contact = $_POST["user_contact"];
    $user_address = $_POST["user_address"];
    $user_gender = $_POST["user_gender"];
    $place_id = $_POST["place_id"];


    if ($_FILES["user_photo"]["name"] != "") {
        $photo_name = $_FILES["user_photo"]["name"];
        $photo_tmp = $_FILES["user_photo"]["tmp_name"];
        move_uploaded_file($photo_tmp, "../Assets/File/UserPhoto/" . $photo_name);
        mysql_query("UPDATE tbl_user SET user_photo = '$photo_name' WHERE user_id = '$user_id'");
    }


    if ($_FILES["user_proof"]["name"] != "") {
        $proof_name = $_FILES["user_proof"]["name"];
        $proof_tmp = $_FILES["user_proof"]["tmp_name"];
        move_uploaded_file($proof_tmp, "../Assets/File/UserProof/" . $proof_name);
        mysql_query("UPDATE tbl_user SET user_proof = '$proof_name' WHERE user_id = '$user_id'");
    }

    if ($_POST["user_password"] != "") {
        $hashed = password_hash($_POST["user_password"], PASSWORD_DEFAULT);
        mysql_query("UPDATE tbl_user SET user_password = '$hashed' WHERE user_id = '$user_id'");
    }


    mysql_query("UPDATE tbl_user SET user_name = '$user_name', user_contact = '$user_contact', user_address = '$user_address', user_gender = '$user_gender', place_id = '$place_id' WHERE user_id = '$user_id'");
    echo "<script>alert('Profile updated successfully'); window.location.href='UserProfile.php';</script>";
}


$query = mysql_query("SELECT * FROM tbl_user WHERE user_id = '$user_id'");
$row = mysql_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <table border="0" cellpadding="10" cellspacing="0" style="margin: auto;">
        <tr><th colspan="2"><h2>Update Your Profile</h2></th></tr>
        <tr>
            <td>Name:</td>
            <td><input type="text" name="user_name" value="<?php echo $row['user_name']; ?>" required></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><input type="email" value="<?php echo $row['user_email']; ?>" disabled></td>
        </tr>
        <tr>
            <td>Contact:</td>
            <td><input type="text" name="user_contact" value="<?php echo $row['user_contact']; ?>" required></td>
        </tr>
        <tr>
            <td>Address:</td>
            <td><textarea name="user_address" rows="3" required><?php echo $row['user_address']; ?></textarea></td>
        </tr>
        <tr>
            <td>Gender:</td>
            <td>
                <select name="user_gender" required>
                    <option value="Male" <?php if ($row['user_gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if ($row['user_gender'] == 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if ($row['user_gender'] == 'Other') echo 'selected'; ?>>Other</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Place:</td>
            <td>
                <select name="place_id" required>
                    <option value="">-- Select Place --</option>
                    <?php
                    $places = mysql_query("SELECT * FROM tbl_place");
                    while ($p = mysql_fetch_array($places)) {
                        $selected = ($p['place_id'] == $row['place_id']) ? 'selected' : '';
                        echo "<option value='{$p['place_id']}' $selected>{$p['place_name']}</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Current Photo:</td>
            <td><img src="../Assets/File/UserPhoto/<?php echo $row['user_photo']; ?>" width="100"><br>
                <input type="file" name="user_photo" accept="image/*">
            </td>
        </tr>
        <tr>
            <td>Current Proof:</td>
            <td><a href="../Assets/File/UserProof/<?php echo $row['user_proof']; ?>" target="_blank">View Proof</a><br>
                <input type="file" name="user_proof" accept=".pdf,.jpg,.png">
            </td>
        </tr>
        <tr>
            <td>New Password:</td>
            <td><input type="password" name="user_password" placeholder="Leave blank to keep current"></td>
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