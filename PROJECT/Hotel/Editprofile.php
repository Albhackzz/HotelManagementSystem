<?php
ob_start();
include("../Assets/Connection/Connection.php");
session_start();


$adminid = $_SESSION["adminid"];


if (isset($_POST["btnupdate"])) {
    $name = trim($_POST["txtname"]);
    $contact = trim($_POST["txtcontact"]);
    $email = trim($_POST["txtemail"]);

    $up = "UPDATE tbl_admin SET admin_name='$name', admin_contact='$contact', admin_email='$email' WHERE admin_id='$adminid'";
    if (mysql_query($up)) {
        echo "<script>alert('✅ Profile updated successfully'); window.location='Editprofile.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to update profile');</script>";
    }
}


$selUser = "SELECT * FROM tbl_admin WHERE admin_id='$adminid'";
$dataUser = mysql_query($selUser);
$rowUser = mysql_fetch_array($dataUser);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <link href="../Assets/css/Adminep.css" rel="stylesheet">
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9; }
    .profile-card {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 { text-align: center; margin-bottom: 20px; }
    .profile-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input[type="text"], input[type="email"] {
      width: 100%; padding: 8px; box-sizing: border-box;
    }
    .profile-actions {
      display: flex; justify-content: space-between; align-items: center;
      margin-top: 20px;
    }
    .change-password-link {
      text-decoration: none; color: #007BFF;
    }
    .change-password-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="profile-card">
  <h2>👤 Admin Profile</h2>
  <form method="post" action="">
    <div class="profile-group">
      <label for="txtname">Name</label>
      <input type="text" name="txtname" id="txtname" required
        value="<?php echo $rowUser["admin_name"]; ?>"
        pattern="^[A-Z]+[a-zA-Z ]*$"
        title="First letter uppercase. Only letters and spaces allowed." />
    </div>
    <div class="profile-group">
      <label for="txtcontact">Contact</label>
      <input type="text" name="txtcontact" id="txtcontact" required
        value="<?php echo $rowUser["admin_contact"]; ?>"
        pattern="[7-9]{1}[0-9]{9}"
        title="Phone number must be 10 digits starting with 7-9." />
    </div>
    <div class="profile-group">
      <label for="txtemail">Email</label>
      <input type="email" name="txtemail" id="txtemail" required
        value="<?php echo $rowUser["admin_email"]; ?>" />
    </div>
    <div class="profile-actions">
      <input type="submit" name="btnupdate" id="btnupdate" value="Update" />
      <input type="reset" name="btncancel" id="btncancel" value="Cancel" />
      <a href="Changepassword.php" class="change-password-link">🔐 Change Password</a>
    </div>
  </form>
</div>

</body>
</html>