<?php
session_start();

if(isset($_SESSION["d_email"]))
{
    
    $p_email = $_SESSION["d_email"];
}
else{
    echo "<script>window.location.assign('doctor_login.php?msg=Please login first to access this page')</script>";
}
include('header.php');
?>

    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
            
                <h6 class="m-0 font-weight-bold text-primary">View Appointments</h6>
            </div>
            <div class="card-body">
                <?php
                  if(isset($_REQUEST['msg']))
                    {   
                      echo "<div class='alert alert-info'>".$_REQUEST["msg"]."</div>";
                    }
                  ?>
                <table class="table table-bordered">
                    <tr>
                    <th scope="col">Doctor Name</th>
                        <th scope="col">Patient</th>
                        <th scope="col">Disease</th>
                        <th scope="col">Symptoms</th>
                        <th scope="col">Status</th>
                        <th scope="col" colspan="2">Action</th>


                    </tr>
                  <?php
                    include('connection.php');
                    $q ="select `appointment`.*,`doctor`.`doctor_name`,`patient`.`name` from `appointment` inner join `doctor` on `appointment`.`doctor_id`=`doctor`.`email` inner join `patient` on `appointment`.`patient_id`=`patient`.`email` where `appointment`.`doctor_id`='$_SESSION[d_email]' and `appointment`.`status`='Approve'";
                    $res= mysqli_query($conn,$q);
                      while($row = mysqli_fetch_array($res))
                      {
                      ?>
                    <tr>
                        <td><?php echo $row['doctor_name']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['disease']; ?></td>
                        <td><?php echo $row['symptoms']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><a href="add_prescription.php?id=<?php echo $row['id']?>">Add Prescription</a></td>
                        <td><a href="view_prescription.php?id=<?php echo $row['id']?>">View Prescription</a></td>
                        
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
