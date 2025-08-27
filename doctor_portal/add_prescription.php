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
            
                <h6 class="m-0 font-weight-bold text-primary">Add Prescription</h6>
            </div>
            <div class="card-body">
                <?php
                  if(isset($_REQUEST['msg']))
                    {   
                      echo "<div class='alert alert-info'>".$_REQUEST["msg"]."</div>";
                    }
                  ?>
                  <form class="row">
                      <input type="hidden" name="appointment_id" value="<?php echo $_REQUEST['id']?>">
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Prescription List</label>
                        <textarea name="prescription_list" class="form-control" required id="inputSpecialization"></textarea>
                      </div>
                      <div class="col-md-6">
                      <label for="inputtext" class="form-label">other description</label>
                      <textarea class="form-control" name="other_description" required aria-label="With textarea"></textarea>
                    </div>
                     <button type="submit" name="submit" class="btn btn-primary mx-auto d-block my-2">Submit</button>
                    </form>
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
    $other_description = $_REQUEST["other_description"];
    $appointment_id = $_REQUEST["appointment_id"];
    $prescription_list = $_REQUEST["prescription_list"];

    $q = "INSERT INTO `prescription`(`appointment_id`, `prescription_list`, `other_description`) VALUES ('$appointment_id','$prescription_list','$other_description')";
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