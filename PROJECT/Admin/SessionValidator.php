<?php
session_start();
if($_SESSION['adminid']==""){
	header('locaion:../Guest/Login.php');
}
?>

