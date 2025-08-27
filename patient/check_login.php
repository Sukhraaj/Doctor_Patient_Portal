<?php 
    session_start();
    $p_email = $_POST["email"];
    $password = $_POST["password"];
    include("connection.php");
    $q = "select * from patient where email='$p_email' and password='$password'";
    $res = mysqli_query($conn,$q);
    if($row=mysqli_fetch_array($res))
    {
        $_SESSION["p_email"] = $p_email;
        $_SESSION["password"] = $password;
        echo "<script>window.location.assign('view_specialization.php')</script>";
    }
    else{   
        echo "<script>window.location.assign('index.php?msg=Invalid Credentials')</script>";
    }

?>