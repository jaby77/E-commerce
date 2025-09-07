<?php 
include "connect.php";

if(!isset($_SESSION['logout'])){
	session_destroy();

	echo "<script>location.href='index.html' </scipt>";
}
else{
	echo "<script>location.href='index.html' </script>";
}

	
?>