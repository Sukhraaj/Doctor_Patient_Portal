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
            <?php
    if(isset($_REQUEST['msg']))
      {   
      echo $_REQUEST["msg"];
      }
      ?>
                <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                      
                    </thead>
                  <?php
                  include('connection.php');    
                  $q = "select * from doctor where email='$_SESSION[d_email]'";
                  $res= mysqli_query($conn,$q);
                      while($row = mysqli_fetch_array($res))
                      {
                      ?>
                      <tr>
                        <th scope="col">Doctor Name</th>
                        <td><?php echo $row['doctor_name']; ?></td>
                      </tr>
                      <tr>
                        <th scope="col">Email</th>
                        <td><?php echo $row['email']; ?></td>
                      </tr>
                      <tr>
                        <th scope="col">Contact</th>
                        <td><?php echo $row['contact']; ?></td>
                      </tr>
                      <tr>
                        <th scope="col">Qualification</th>
                        <td><?php echo $row['qualification']; ?></td>
                      </tr>
                      <tr>
                        <th scope="col">Specialization</th>
                        <td><?php echo $row['specialization']; ?></td>
                      </tr>
                      <?php
                  }
                  ?>
                  </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
<?php 
include('footer.php');
?>