<?php
include('header.php');
?>

    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
            
                <h6 class="m-0 font-weight-bold text-primary">Add Doctor</h6>
            </div>
            <div class="card-body">
                <?php
                  if(isset($_REQUEST['msg']))
                    {   
                      echo "<div class='alert alert-info'>".$_REQUEST["msg"]."</div>";
                    }
                  ?>
                  <form class="row">
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Doctor Name</label>
                        <input type="text" name="doctor_name" class="form-control" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputEmail4" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required id="inputEmail4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputPassword4" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputnumber" class="form-label">Contact</label>
                        <input type="number" name="contact" class="form-control" min="10" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Qualification</label>
                        <input type="text" name="qualification" class="form-control" required id="inputQualification">
                      </div>
                      <div class="col-md-6">
                        <label for="inputExperience" class="form-label">Experience</label>
                        <input type="text" name="experience" required class="form-control" id="inputZip">
                      </div>
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Specialization</label>
                        <textarea name="specialization" class="form-control" required id="inputSpecialization"></textarea>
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
    $doctor_name = $_REQUEST["doctor_name"];
    $email = $_REQUEST["email"];
    $password = $_REQUEST["password"];
    $contact = $_REQUEST["contact"];
    $qualification = $_REQUEST["qualification"];
    $specialization = $_REQUEST["specialization"];
    $other_description = $_REQUEST["other_description"];
    $experience = $_REQUEST["experience"];

    $q = "INSERT INTO `doctor`(doctor_name, email, password, contact, qualification, specialization, other_description, experience)
     VALUES ('$doctor_name','$email','$password','$contact','$qualification','$specialization','$other_description',' $experience')";
     $res = mysqli_query($conn,$q);
     if($res>0)
     {
         echo "<script>window.location.assign('add_doctor.php?msg=Record Inserted')</script>";
         
     }
     else{
        
        echo "<script>window.location.assign('add_doctor.php?msg=Try Again')</script>";
 
     }
 }
 ?>