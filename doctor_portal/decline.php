<?php
if(isset($_REQUEST["id"]))
{
    include("connection.php");
    $q="UPDATE `appointment` SET `status`='Decline' WHERE `id`=$_REQUEST[id]";
     $res=mysqli_query($conn,$q);
     if($q>0)
     {
         echo "<script>window.location.assign('view_appointment.php?msg=Appointment Declined')</script>";
     }
     else
     {
         echo "<script>window.location.assign('view_appointment.php?msg=Try Again')</script>";
     }
}
else
{
    echo "<script>window.location.assign('view_appointment.php')</script>";
}
?>