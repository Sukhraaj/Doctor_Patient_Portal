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
				<li class="breadcrumb-item active" aria-current="page">View Appointment</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-md-5 mb-4">
				<h3 class="title">View Appointment</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="row about_grids mt-5">
				<div class="col-lg-12 mx-auto">
				<table class="table table-bordered table-hover table-striped">
                    <thead class="thead-dark">
                      <tr> 
                        <th scope="col">Doctor Name</th>
                        <th scope="col">Patient</th>
                        <th scope="col">Disease</th>
                        <th scope="col">Symptoms</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                        
                      </tr>
                    </thead>
                    <?php
                    $no =1;
                    include('connection.php');
                    $q ="select `appointment`.*,`doctor`.`doctor_name`,`patient`.`name`from `appointment` inner join `doctor`
                    on `appointment`.`doctor_id`=`doctor`.`email` inner join `patient` on
                    `appointment`.`patient_id`=`patient`.`email` where `appointment`.`patient_id`='$_SESSION[p_email]'";
                    $res=mysqli_query($conn,$q);
                    while($row=mysqli_fetch_array($res)){
                        ?>
                        <tr>
                        <td><?php echo $row['doctor_name']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['disease']; ?></td>
                        <td><?php echo $row['symptoms']; ?></td>
                        <td>
						<?php 
							if($row['status'] == "")
							{
								echo "Pending";
							}
							else
							{
								echo $row['status']; 
							}
						?>
						</td>
                        <td><a href="view_prescription.php?id=<?php echo $row['id']?>" class="btn btn-primary text-light">View Prescription</a></td>
                        </tr>
                        <?php
                    }
                    ?>
				</table>
				</div>
			</div>
		</div>
	</section>
	<!-- //about -->
<?php 
    include("footer.php");
?>