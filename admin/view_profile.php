<?php
session_start();

if(isset($_SESSION["email"]))
{
    
    $email = $_SESSION["email"];
}
else{
    echo "<script>window.location.assign('login.php?msg=Please login first to access this page')</script>";
}
include('header.php');
?>

    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
            
                <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                   
                  <?php
                  include('connection.php');
                  $q = "select * from admin where email = '$email'";
                  $res= mysqli_query($conn,$q);
                      if($row = mysqli_fetch_array($res))
                      {
                      ?>
                      <tr>
                          <th scope="col">Name</th>
                          <td><?php echo $row['name']; ?></td>
                    </tr>
                    <tr>
                        <th scope="col">Email</th>
                        <td><?php echo $row['email']; ?></td>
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