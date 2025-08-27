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
				<li class="breadcrumb-item active" aria-current="page">View Prescription</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- Prescription -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-md-5 mb-4">
				<h3 class="title">View Prescription</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="row about_grids mt-5">
				<div class="col-lg-12 mx-auto">
				<table class="table table-bordered table-hover table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Prescription List</th>
                        <th>Other Description</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    include("connection.php");
                    $q=mysqli_query($conn,"SELECT * FROM `prescription` where `id`='$_REQUEST[id]'");
                    if($row=mysqli_fetch_array($q))
                    {
                ?>
                    <tr>
                        <td><?php echo $row['prescription_list']?></td>
                        <td><?php echo $row['other_description']?></td>
                    </tr>
                <?php
                    }
                ?>
                </tbody>
				</table>
				</div>
			</div>
		</div>

		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-md-5 mb-4">
				<h3 class="title">Ask Query</h3>
				<span>
					<i class="fas fa-question"></i>
				</span>
			</div>
			<div class="row about_grids mt-5">
				<div class="col-lg-12 mx-auto">
				<form method="post">
					<input type="hidden" name="appointment_id" value="<?php echo $_REQUEST['id']?>">
					<div class="form-group">
						<h3>Ask Any Question</h3>
						<input type="text" name="query" class="form-control">
					</div>
					<button type="submit" name="submit" class="btn btn-primary mx-auto d-block">Submit</button>
				</form>
				</div>
			</div>
		</div>

		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-md-5 mb-4">
				<h3 class="title">Queries Revert</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="row about_grids mt-5">
				<div class="col-lg-12 mx-auto">
				<table class="table table-bordered table-hover table-striped">
                <thead class="thead-dark">
					<tr>
						<th>Query</th>
						<th>View Reply</th>
					</tr>
                </thead>
                <tbody>
                <?php
                include("connection.php");
                $q=mysqli_query($conn,"SELECT * FROM `query` where `appointment_id`='$_REQUEST[id]'");
                while($row=mysqli_fetch_array($q))
                {
				?>
					<tr>
						<td><?php echo $row['query']?></td>
						<td><?php echo $row['doctor_reply']?></td>
					</tr>
				<?php
					}
				?>
                </tbody>
				</table>
				</div>
			</div>
		</div>

	</section>
	<!-- //Prescription -->
	
<?php 
    include("footer.php");
?>
<?php  
if(isset($_REQUEST["submit"]))
{
    include("connection.php");
    $appointment_id = $_REQUEST["appointment_id"];
    $query = $_REQUEST["query"];
    
    $q = "INSERT INTO `query`(`appointment_id`, `query`) VALUES ('$appointment_id','$query')";
	$res = mysqli_query($conn,$q);
	if($res>0)
	{
		echo "<script>window.location.assign('view_prescription.php?id=$appointment_id')</script>";
	//  echo "Message Sent";
		
	}
	else{
	// echo mysqli_error($conn);
	echo "<script>window.location.assign('view_prescription.php?id=$appointment_id')</script>";

	}
}
?>