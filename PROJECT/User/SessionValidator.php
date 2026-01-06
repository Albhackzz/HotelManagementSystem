<?php
session_start();
if($_SESSION['userid']==""){
	header('locaion:../Guest/Login.php');
}
?>
