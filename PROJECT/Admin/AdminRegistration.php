<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET["did"])) {
    $did = $_GET["did"];
    $delqry = "DELETE FROM tbl_admin WHERE admin_id ='$did'";
    mysql_query($delqry);
    header("Location: AdminRegistration.php");
    exit;
}

if (isset($_POST["btnSubmit"])) {
    $name = $_POST["txtName"];
    $contact = $_POST["txtContact"];
    $email = $_POST["txtEmail"];
    $password = $_POST["txtpass"];

    $selUser = "SELECT * FROM tbl_user WHERE user_email='$email'";
    $selAdmin = "SELECT * FROM tbl_admin WHERE admin_email='$email'";
    $selShip = "SELECT * FROM tbl_ship WHERE ship_email='$email'";
    $selRUs = mysql_query($selUser);
    $selAd = mysql_query($selAdmin);
    $selsh = mysql_query($selShip);

    if (mysql_num_rows($selRUs) > 0 || mysql_num_rows($selAd) > 0 || mysql_num_rows($selsh) > 0) {
        echo "<script>alert('Email Already Registered')</script>";
    } else {
        $ins = "INSERT INTO tbl_admin (admin_name, admin_contact, admin_email, admin_password)
                VALUES ('$name','$contact','$email','$password')";
        mysql_query($ins);
        header("Location: AdminRegistration.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete this admin?");
        }
    </script>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Name</td>
                <td>
                    <input type="text" name="txtName" id="txtName"
                        pattern="^[A-Z][a-zA-Z ]*$"
                        title="Name must start with a capital letter and contain only alphabets and spaces"
                        required />
                </td>
            </tr>
            <tr>
                <td>Contact</td>
                <td>
                    <input type="text" name="txtContact" id="txtContact"
                        pattern="[7-9]{1}[0-9]{9}"
                        title="Mobile number must start with 7-9 and be 10 digits long"
                        required />
                </td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="txtEmail" id="txtEmail" required /></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>
                    <input type="password" name="txtpass" id="txtpass"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                        title="Must include at least one number, uppercase and lowercase letter, and 8+ characters"
                        required />
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" name="btnSubmit" value="Submit" />
                    <input type="reset" name="btnCancel" value="Cancel" />
                </td>
            </tr>
        </table>
    </form>

    <table>
        <tr>
            <th>SL.NO</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        <?php
        $i = 0;
        $selqry = "SELECT * FROM tbl_admin";
        $data = mysql_query($selqry);
        while ($row = mysql_fetch_array($data)) {
            $i++;
            echo "<tr>
                    <td>$i</td>
                    <td>{$row['admin_name']}</td>
                    <td>{$row['admin_contact']}</td>
                    <td>{$row['admin_email']}</td>
                    <td>{$row['admin_password']}</td>
                    <td><a href='AdminRegistration.php?did={$row['admin_id']}' onclick='return confirmDelete()'>🗑 Delete</a></td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>