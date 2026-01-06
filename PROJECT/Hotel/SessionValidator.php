<?php
session_start();
if($_SESSION['hotelid']==""){
	header('locaion:../Guest/Login.php');
}
?>
