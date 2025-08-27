<?php 
include("header.php");
if(!isset($_SESSION["p_email"])){
echo "<script>window.location.assign('index.php?msg=Please Login ')</script>";
}
?>
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="index.php">Home</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Make An Appointment</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-md-5 mb-4">
				<h3 class="title">Appointment</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="row about_grids mt-5">
				<div class="col-lg-6 mx-auto">
                    <form class="row" method="post">
                      <div class="col-md-6">
                        <input type="hidden" name="doctor_id" value="<?php echo $_REQUEST['doctor_id']?>" class="form-control" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <input type="hidden" name="patient_id"value="<?php echo $_SESSION['p_email']?>"   class="form-control" required id="inputPassword4">
                      </div>
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Disease</label>
                        <textarea name="disease" class="form-control" required id="inputPassword4"></textarea>
                      </div>
                      <div class="col-md-6">
                        <label for="inputtext" class="form-label">Symptoms</label>
                        <textarea name="symptoms" class="form-control" required id="inputSpecialization"></textarea>
                      </div>
                      <div class="col-md-12">
                     <button type="submit" name="submit" class="btn btn-primary mx-auto d-block my-2">Submit</button>
                     </div>
                    </form>
				</div>
			</div>
		</div>
	</section>
	<!-- //about -->

<?php 
    include("footer.php");
?>
<?php 
if(isset($_REQUEST["submit"]))
{
    include("connection.php");
    $doctor_id = $_REQUEST["doctor_id"];
    $patient_id = $_REQUEST["patient_id"];
    $disease = $_REQUEST["disease"];
    $symptoms = $_REQUEST["symptoms"];

    $q = "Insert into appointment (doctor_id,patient_id,disease,symptoms) 
    values ('$doctor_id','$patient_id','$disease','$symptoms')";

    $res = mysqli_query($conn,$q);
    if($res>0)
    {
        echo "<script>window.location.assign('thankyou.php?msg=Record Inserted')</script>";
        
    }
    else{

    echo "<script>window.location.assign('thankyou.php?msg=Try Again')</script>";

    }
 }
 ?>