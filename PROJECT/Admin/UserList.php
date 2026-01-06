<?php
ob_start();
include("../Assets/Connection/Connection.php");


if (isset($_GET["did"])) {
  $did = $_GET["did"];
  $delqry = "DELETE FROM tbl_user WHERE user_id='$did'";
  mysql_query($delqry);
  header("Location: UserList.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User List</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9; }
    h2 { margin-bottom: 20px; }
    .home-link { display: inline-block; margin-bottom: 20px; }
    table {
      width: 100%; border-collapse: collapse; margin-top: 20px;
    }
    th, td {
      border: 1px solid #ccc; padding: 10px; text-align: center;
    }
    th { background-color: #f0f0f0; }
    img { border-radius: 5px; }
    .delete-link { color: red; text-decoration: none; }
    .delete-link:hover { text-decoration: underline; }
  </style>
  <script>
    function confirmDelete() {
      return confirm("Are you sure you want to delete this user?");
    }
  </script>
</head>
<body>

<h2>👥 User List</h2>
<a href="Homepage.php" class="home-link">🏠 Back to Dashboard</a>

<table>
  <tr>
    <th>Sl NO</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Gender</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Place Name</th>
    <th>Country</th>
    <th>Action</th>
  </tr>

  <?php
  $i = 0;
  $selqry = "SELECT * FROM tbl_user u
             INNER JOIN tbl_place p ON u.place_id = p.place_id
             INNER JOIN tbl_district c ON p.district_id = c.district_id";
  $data = mysql_query($selqry);

  if (mysql_num_rows($data) == 0) {
    echo "<tr><td colspan='9'>No users found.</td></tr>";
  } else {
    while ($row = mysql_fetch_array($data)) {
      $i++;
      $photoPath = "../Assets/File/UserDocs/" . $row["user_photo"];
      echo "<tr>
              <td>$i</td>
              <td><img src='$photoPath' width='75' height='75' alt='User Photo' /></td>
              <td>{$row["user_name"]}</td>
              <td>{$row["user_gender"]}</td>
              <td>{$row["user_contact"]}</td>
              <td>{$row["user_email"]}</td>
              <td>{$row["place_name"]}</td>
              <td>{$row["country_name"]}</td>
              <td>
                <a href='UserList.php?did={$row["user_id"]}' class='delete-link' onclick='return confirmDelete();'>🗑️ Delete</a>
              </td>
            </tr>";
    }
  }
  ?>
</table>

</body>
</html>