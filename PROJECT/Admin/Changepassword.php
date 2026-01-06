<?php
ob_start();
include("../Assets/Connection/Connection.php");
session_start();

$current = $new = $confirm = "";

$adminid = $_SESSION["adminid"];

if (isset($_POST["btnupdate"])) {
    $current = $_POST["txtcurrent"];
    $new = $_POST["txtnew"];
    $confirm = $_POST["txtconfirm"];

    $selUser = "SELECT admin_password FROM tbl_admin WHERE admin_id='$adminid'";
    $datapass = mysql_query($selUser);

    if ($datapass && mysql_num_rows($datapass) > 0) {
        $rowpass = mysql_fetch_array($datapass);

        if ($rowpass["admin_password"] === $current) {
            if ($new === $confirm) {
                $up = "UPDATE tbl_admin SET admin_password='$confirm' WHERE admin_id='$adminid'";
                if (mysql_query($up)) {
                    echo "<script>alert('✅ Password Updated Successfully');</script>";
                } else {
                    echo "<script>alert('⚠️ Failed to update password.');</script>";
                }
            } else {
                echo "<script>alert('❌ Confirm Password Mismatch');</script>";
            }
        } else {
            echo "<script>alert('❌ Current Password Incorrect');</script>";
        }
    } else {
        echo "<script>alert('❌ Admin not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Change Password</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .form-container { max-width: 400px; margin: auto; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; }
    input[type="password"], input[type="submit"], input[type="reset"] {
      width: 100%; padding: 8px; box-sizing: border-box;
    }
    .form-actions { display: flex; justify-content: space-between; }
  </style>
</head>
<body>

<div class="form-container">
  <h2>🔐 Change Password</h2>
  <form method="post" onsubmit="return validateForm();">
    <div class="form-group">
      <label for="txtcurrent">Current Password</label>
      <input type="password" name="txtcurrent" id="txtcurrent" required
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
        title="Must contain at least one number, one uppercase and lowercase letter, and 8+ characters" />
    </div>
    <div class="form-group">
      <label for="txtnew">New Password</label>
      <input type="password" name="txtnew" id="txtnew" required
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
        title="Must contain at least one number, one uppercase and lowercase letter, and 8+ characters" />
    </div>
    <div class="form-group">
      <label for="txtconfirm">Confirm Password</label>
      <input type="password" name="txtconfirm" id="txtconfirm" required
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
        title="Must contain at least one number, one uppercase and lowercase letter, and 8+ characters" />
    </div>
    <div class="form-actions">
      <input type="submit" name="btnupdate" id="btnupdate" value="Submit" />
      <input type="reset" name="btncancel" id="btncancel" value="Reset" />
    </div>
  </form>
</div>

<script>
function validateForm() {
  const newPassword = document.getElementById("txtnew").value;
  const confirmPassword = document.getElementById("txtconfirm").value;

  if (newPassword !== confirmPassword) {
    alert("⚠️ New and Confirm passwords do not match.");
    return false;
  }
  return true;
}
</script>

</body>
</html>