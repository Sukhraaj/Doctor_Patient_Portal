<?php
include('header.php');
?>
<?php
if(isset($_REQUEST['id']))
{   
    include("connection.php");
    $id = $_REQUEST["id"];
    $q = "select * from doctor where id='$id'";
    $res = mysqli_query($conn,$q);
    if($row = mysqli_fetch_array($res))
    {
    $doctor_name = $row["doctor_name"];
    $email = $row["email"];
    $password = $row["password"];
    $contact = $row["contact"];
    $qualification = $row["qualification"];
    $experience = $row["experience"];
    $specialization = $row["specialization"];
    $other_description = $row["other_description"];
    }
}
else{
    echo "<script>window.location.assign('mange_doctor.php')</script>";
}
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
                  <form class="row" method="post">
                  <input type="hidden" name="id" value="<?php echo $id ?>">
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Doctor Name</label>
                        <input type="text" name="doctor_name" class="form-control" value="<?php echo $doctor_name?>" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputEmail4" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $email?>" required id="inputEmail4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputPassword4" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" value="<?php echo $password?>" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputnumber" class="form-label">Contact</label>
                        <input type="number" name="contact" class="form-control" value="<?php echo $contact ?>" min="10" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Qualification</label>
                        <input type="text" name="qualification" class="form-control" value="<?php echo $qualification ?>" required id="inputQualification">
                      </div>
                      <div class="col-md-6">
                        <label for="inputExperience" class="form-label">Experience</label>
                        <input type="text" name="experience" required class="form-control" value="<?php echo $experience?>" id="inputZip">
                      </div>
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Specialization</label>
                        <textarea name="specialization" class="form-control" required id="inputSpecialization"><?php echo $specialization ?></textarea>
                      </div>
                      <div class="col-md-6">
                      <label for="inputtext" class="form-label">other description</label>
                      <textarea class="form-control" name="other_description" required aria-label="With textarea"><?php echo $other_description?></textarea>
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
    $id1 = $_REQUEST["id"];
    $doctor_name1 = $_REQUEST["doctor_name"];
    $email1 = $_REQUEST["email"];
    $password1 = $_REQUEST["password"];
    $contact1 = $_REQUEST["contact"];
    $qualification1 = $_REQUEST["qualification"];
    $specialization1 = $_REQUEST["specialization"];
    $other_description1 = $_REQUEST["other_description"];
    $experience1 = $_REQUEST["experience"];

    $q1 = "UPDATE `doctor` SET `doctor_name` = '$doctor_name1', `email` = '$email1', `password` = '$password1', `contact` = '$contact1', `qualification` = '$qualification1', `specialization` = '$specialization1', `other_description` = '$other_description1', `experience` = '$experience1' WHERE `doctor`.`id` = '$id'";
    $res1 = mysqli_query($conn,$q1);
    if($res1>0)
    {
      // echo "record Updated";
      echo "<script>window.location.assign('mange_doctor.php?msg=Record Updated!')</script>";
        
    }
    else{
       echo "<script>window.location.assign('mange_doctor.php?msg=Try Again!')</script>";

    }
}
?>
