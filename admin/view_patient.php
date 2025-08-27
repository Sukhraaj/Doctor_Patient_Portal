<?php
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
                <h6 class="m-0 font-weight-bold text-primary">Patients</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                      <tr>
                        <th scope="col">Patient Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Password</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Date of Birth</th>
                        <th scope="col">Gender</th>
                        <th scope="col">Address</th>
                        </tr>
                    </thead>
                  <?php
                  include('connection.php');    
                  $q = "select * from patient";
                  $res= mysqli_query($conn,$q);
                      while($row = mysqli_fetch_array($res))
                      {
                      ?>
                      <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['password']; ?></td>
                        <td><?php echo $row['contact']; ?></td>
                        <td><?php echo $row['dob']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['address']; ?></td>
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