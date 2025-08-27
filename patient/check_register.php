<?php 
    session_start();
    include("connection.php");
    $name = $_REQUEST["name"];
    $email = $_REQUEST["email"];
    $password = $_REQUEST["password"];
    $contact = $_REQUEST["contact"];
    $dob = $_REQUEST["dob"];
    $address = $_REQUEST["address"];
    $gender = $_REQUEST["gender"];
    $q = "Insert into patient (name,email,password,contact,dob,gender,address) values ('$name','$email','$password','$contact','$dob','$gender','$address')";

    $res = mysqli_query($conn,$q);
    if($res>0)
    {
        $p_email = $_REQUEST["email"];
        $password = $_REQUEST["password"];
        include("connection.php");
        $q1 = "select * from patient where email='$p_email' and password='$password'";
        $res1 = mysqli_query($conn,$q1);
        if($row1=mysqli_fetch_array($res1))
        {
            $_SESSION["p_email"] = $p_email;
            $_SESSION["password"] = $password;
            echo "<script>window.location.assign('view_specialization.php')</script>";
        }
        else{   
            echo "<script>window.location.assign('index.php?msg=Invalid Credentials')</script>";
        }
        
    }
    else{

        echo "<script>alert('Try Again')</script>";
        echo "<script>window.location.assign('index.php?msg=Try Again')</script>";

    }
 
?>