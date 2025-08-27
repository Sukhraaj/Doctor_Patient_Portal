<?php
session_start();
unset($_SESSION["email"]); //destroy session
unset($_SESSION["password"]); //destroy session
echo "<script>window.location.assign('login.php?msg=Logout Successfully')</script>";
?>