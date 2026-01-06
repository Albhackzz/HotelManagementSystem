<?php
include("../Assets/Connection/Connection.php");


if (isset($_POST["btnsave"])) {
  $placeName = trim($_POST["txtplace"]);
  $districtId = $_POST["district_id"];

  if (!empty($placeName) && !empty($districtId)) {
    $ins = "INSERT INTO tbl_place(place_name, district_id) VALUES('$placeName', '$districtId')";
    mysql_query($ins);
    header("Location: Place.php");
    exit;
  }
}


if (isset($_GET["did"])) {
  $did = $_GET["did"];
  $delqry = "DELETE FROM tbl_place WHERE place_id='$did'";
  mysql_query($delqry);
  header("Location: Place.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Place Management</title>
<style>
  body { font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9; }
  h2 { margin-bottom: 20px; }
  .home-link { display: inline-block; margin-bottom: 20px; }
  .form-table, .display-table {
    width: 100%; border-collapse: collapse; margin-top: 20px;
  }
  .form-table td, .display-table th, .display-table td {
    border: 1px solid #ccc; padding: 10px; text-align: left;
  }
  .display-table th { background-color: #f0f0f0; }
</style>
<script>
  function confirmDelete() {
    return confirm("Are you sure you want to delete this place?");
  }
</script>
</head>
<body>

<h2> Place Management</h2>
<a href="Homepage.php" class="home-link">🏠 Back to Dashboard</a>

<form method="post" action="Place.php">
  <table class="form-table">
    <tr>
      <td>District</td>
      <td>
        <select name="district_id" required>
          <option value="">-- Select District --</option>
          <?php
          $districtData = mysql_query("SELECT * FROM tbl_district ORDER BY district_name ASC");
          while ($row = mysql_fetch_array($districtData)) {
            echo "<option value='{$row["district_id"]}'>{$row["district_name"]}</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place Name</td>
      <td>
        <input type="text" name="txtplace" required
          pattern="^[A-Z][a-zA-Z ]*$"
          title="Must start with a capital letter; only alphabets and spaces allowed" />
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btnsave" id="btnsave" value="Save" />
        <input type="reset" name="btncancel" id="btncancel" value="Cancel" />
      </td>
    </tr>
  </table>
</form>

<table class="display-table">
  <tr>
    <th>SL.NO</th>
    <th>Place</th>
    <th>District</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $selqry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id ORDER BY place_name ASC";
  $data = mysql_query($selqry);
  if (mysql_num_rows($data) == 0) {
    echo "<tr><td colspan='4'>No places added yet.</td></tr>";
  } else {
    while ($row = mysql_fetch_array($data)) {
      $i++;
      echo "<tr>
              <td>$i</td>
              <td>{$row["place_name"]}</td>
              <td>{$row["district_name"]}</td>
              <td><a href='Place.php?did={$row["place_id"]}' onclick='return confirmDelete();'>🗑️ Delete</a></td>
            </tr>";
    }
  }
  ?>
</table>
</body>
</html>