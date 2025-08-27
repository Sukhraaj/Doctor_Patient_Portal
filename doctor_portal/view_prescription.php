<?php
session_start();

if(isset($_SESSION["d_email"]))
{
    
    $d_email = $_SESSION["d_email"];
}
else{
    echo "<script>window.location.assign('doctor_login.php?msg=Please login first to access this page')</script>";
}
?>
<?php
include('header.php');
?>

    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
            
                <h6 class="m-0 font-weight-bold text-primary">View Prescription</h6>
            </div>
            <div class="card-body">
                <?php
                  if(isset($_REQUEST['msg']))
                    {   
                    //   echo "<div class='alert alert-info'>".$_REQUEST["msg"]."</div>";
                    }
                  ?>
                  <table class="table table-bordered">
                        <tr>
                            <th>Prescription List</th>
                            <th>Other Description</th>
                        </tr>
                        <?php
                            include("connection.php");
                            $q=mysqli_query($conn,"SELECT * FROM `prescription` where `id`='$_REQUEST[id]'");
                            if($row=mysqli_fetch_array($q))
                            {
                        ?>
                            <tr>
                                <td><?php echo $row['prescription_list']?></td>
                                <td><?php echo $row['other_description']?></td>
                            </tr>
                        <?php
                            }
                        ?>
                  </table>
                <hr>
                <h6 class="m-0 font-weight-bold text-primary">View Query</h6>
                <hr>
                <table class="table table-bordered">
                        <tr>
                            <th>Query</th>
                            <th>View Reply</th>
                            <th>Reply</th>
                        </tr>
                        <?php
                            include("connection.php");
                            $q=mysqli_query($conn,"SELECT * FROM `query` where `appointment_id`='$_REQUEST[id]'");
                            while($row=mysqli_fetch_array($q))
                            {
                        ?>
                            <tr>
                                <td><?php echo $row['query']?></td>
                                <td><?php echo $row['doctor_reply']?></td>
                                <td>
                                    <form method="post">
                                        <div class="row">
                                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                                            <input type="hidden" name="appointment_id" value="<?php echo $_REQUEST['id'] ?>">
                                            <div class="col-md-10">
                                                <input type="text" name="reply" class="form-control ">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" name="submit" class="btn btn-primary">Reply</button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                  </table>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
<?php 
include('footer.php');
?>
<?php  
if(isset($_REQUEST["submit"]))
{
    include("connection.php");
    $appointment_id = $_REQUEST["appointment_id"];
    $id = $_REQUEST["id"];
    $reply = $_REQUEST["reply"];
    
    $q = "UPDATE `query` SET `doctor_reply`='$reply' WHERE id='$id'";
     $res = mysqli_query($conn,$q);
     if($res>0)
     {
         echo "<script>window.location.assign('view_prescription.php?id=$appointment_id&msg=Record Inserted')</script>";
         
     }
     else{
        
        echo "<script>window.location.assign('view_prescription.php?id=$appointment_id&msg=Try Again')</script>";
 
     }
 }
 ?>