<?php
session_start();
unset($_SESSION["d_email"]);
echo "<script>window.location.assign('doctor_login.php')</script>";
?>