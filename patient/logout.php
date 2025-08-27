<?php 
session_start();
unset($_SESSION["p_email"]);
echo "<script>window.location.assign('index.php')</script>";
?>