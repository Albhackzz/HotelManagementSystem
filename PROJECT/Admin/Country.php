<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST["btnsave"])) {
  $countryName = trim($_POST["txtcountry"]);
  if (!empty($countryName)) {
    $ins = "INSERT INTO tbl_district(district_name) VALUES('$countryName')";
    mysql_query($ins);
  }
}

if (isset($_GET["did"])) {
  $did = $_GET["did"];
  $delqry = "DELETE FROM tbl_district WHERE district_id='$did'";
  mysql_query($delqry);
  header("Location: Country.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Country Management</title>
<style>
  body { font-family: Arial, sans-serif; padding: 20px; }
  .form-table, .display-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
  .form-table td, .display-table th, .display-table td {
    border: 1px solid #ccc; padding: 10px; text-align: left;
  }
  .display-table th { background-color: #f0f0f0; }
  .home-link { display: inline-block; margin-bottom: 20px; }
</style>
<script>
  function confirmDelete() {
    return confirm("Are you sure you want to delete this country?");
  }
</script>
</head>

<body>
<h2>🌍 Manage Country</h2>
<a href="" class="home-link">🏠 Back to Dashboard</a>

<form method="post" action="">
  <table class="form-table">
    <tr>
      <td>Country Name</td>
      <td>
        <input type="text" name="txtcountry" id="txtcountry"
          pattern="^[A-Z][a-zA-Z ]*$"
          title="Must start with a capital letter; only alphabets and spaces allowed"
          required />
      </td>
    </tr>
    <tr>
      <td></td>
      <td>
        <input type="submit" name="btnsave" id="btnsave" value="Save" />
        <input type="reset" name="btncancel" id="btncancel" value="Cancel" />
      </td>
    </tr>
  </table>
</form>

<table class="display-table">
  <tr>
    <th>SL.NO</th>
    <th>Country</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selqry = "SELECT * FROM tbl_district ORDER BY district_name ASC";
  $data = mysql_query($selqry);
  if (mysql_num_rows($data) == 0) {
    echo "<tr><td colspan='3'>No countries added yet.</td></tr>";
  } else {
    while ($row = mysql_fetch_array($data)) {
      $i++;
      echo "<tr>
              <td>$i</td>
              <td>{$row['district_name']}</td>
              <td>
                <a href='Country.php?did={$row['district_id']}' onclick='return confirmDelete();'>🗑️ Delete</a>
              </td>
            </tr>";
    }
  }
  ?>
</table>
</body>
</html>