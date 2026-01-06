<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST["btnlogin"])) {
  $name = $_POST["txtName"];
  $gender = $_POST["radio"];
  $contact = $_POST["txtContact"];
  $email = $_POST["txtEmail"];
  $password = $_POST["txtpass"];
  $place = $_POST["selpla"];
  $add = $_POST["txtadd"];

  $selUser = "SELECT * FROM tbl_user WHERE user_email='$email'";
  $selAdmin = "SELECT * FROM tbl_admin WHERE admin_email='$email'";
  $selShip = "SELECT * FROM tbl_hotel WHERE hotel_email='$email'";
  $selRUs = mysql_query($selUser);
  $selAd = mysql_query($selAdmin);
  $selph = mysql_query($selShip);

  if (mysql_num_rows($selRUs) > 0 || mysql_num_rows($selAd) > 0 || mysql_num_rows($selph) > 0) {
    echo "<p style='color:red; text-align:center;'>Email Already Registered</p>";
  } else {
    $photoName = $_FILES["filephoto"]["name"];
    $photoTmp = $_FILES["filephoto"]["tmp_name"];
    move_uploaded_file($photoTmp, "../Assets/File/UserDocs/" . $photoName);

    $proofName = $_FILES["fileproof"]["name"];
    $proofTmp = $_FILES["fileproof"]["tmp_name"];
    move_uploaded_file($proofTmp, "../Assets/File/UserDocs/" . $proofName);

    $ins = "INSERT INTO tbl_user(user_name, user_gender, user_contact, user_email, user_password, port_id, user_photo, user_proof, user_address)
            VALUES('$name','$gender','$contact','$email','$password','$place','$photoName','$proofName','$add')";
    mysql_query($ins);

    echo "<p style='color:green; text-align:center;'>Registration Successful</p>";
    header("refresh:2;url=Login.php");
    exit;
  }
}

if (isset($_GET["did"])) {
  $did = $_GET["did"];
  $delqry = "DELETE FROM tbl_user WHERE user_id='$did'";
  mysql_query($delqry);
  header("Location: NewUser.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>New User Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    form {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 10px;
      vertical-align: top;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    select {
      width: 100%;
      padding: 8px;
      box-sizing: border-box;
    }

    input[type="file"] {
      padding: 5px;
    }

    input[type="submit"],
    input[type="reset"] {
      padding: 10px 20px;
      background-color: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
    }

    input[type="submit"]:hover,
    input[type="reset"]:hover {
      background-color: #45a049;
    }

    .gender-options input {
      margin-right: 5px;
    }
  </style>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>New User Registration</h2>

<form method="post" enctype="multipart/form-data" id="form1">
  <table>
    <tr>
      <td>District</td>
      <td>
        <select name="seldis" required onchange="getPlace(this.value)">
          <option value="">-- Select District --</option>
          <?php
          $data = mysql_query("SELECT * FROM tbl_district");
          while ($row = mysql_fetch_array($data)) {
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
      <td>Name</td>
      <td><input type="text" name="txtName" required /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td class="gender-options">
        <input type="radio" name="radio" value="Male" required /> Male
        <input type="radio" name="radio" value="Female" /> Female
      </td>
    </tr>
    <tr>
      <td>Address</td>
      <td><input type="text" name="txtadd" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txtContact" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txtEmail" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txtpass" id="txtpass" required /></td>
    </tr>
    <tr>
      <td>Confirm Password</td>
      <td><input type="password" name="txtcpass" id="txtcpass" required /></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="filephoto" required /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><input type="file" name="fileproof" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btnlogin" value="Submit" />
        <input type="reset" value="Cancel" />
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