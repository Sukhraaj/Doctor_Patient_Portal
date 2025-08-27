<?php
include('header.php');
?>

    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
            
                <h6 class="m-0 font-weight-bold text-primary">Manage Doctor</h6>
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
                        <th>Doctor Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Qualification</th>
                        <th>Specialization</th>
                        <th>Other Description</th>
                        <th>Experience </th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                  <?php
                  include('connection.php');
                  $q = "select * from doctor";
                  $res= mysqli_query($conn,$q);
                      while($row = mysqli_fetch_array($res))
                      {
                      ?>
                      <tr>
                        <td><?php echo $row['doctor_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['contact']; ?></td>
                        <td><?php echo $row['qualification']; ?></td>
                        <td><?php echo $row['specialization']; ?></td>
                        <td><?php echo $row['other_description']; ?></td>
                        <td><?php echo $row['experience']; ?></td>
                        <td><a href="edit_doctor.php?id=<?php echo $row['id']?>"><i class="fa fa-edit text-success"></i></a></td>
                        <td><a href="delete_doctor.php?id=<?php echo $row['id']?>"><i class="fa fa-trash text-danger"></i></td>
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
