<?php
if(isset($_REQUEST['id']))
{
    $id =$_REQUEST['id'];
    include("connection.php");
    $q = "delete from doctor where id='$id'";
    $res = mysqli_query($conn,$q);
    if($res>0)
    {
        echo "<script>window.location.assign('mange_doctor.php?msg=Record Deleted')</script>";
        
    }
    else{
        echo "<script>window.location.assign('mange_doctor.php?msg=Try Again')</script>";
    }
}
else{
    echo "<script>window.location.assign('mange_doctor.php')</script>";
}
?>