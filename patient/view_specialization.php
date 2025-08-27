<?php 
include("header.php");

?>
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="index.php">Home</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">View Specialization</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- services -->
	<div class="why-choose-agile pt-5" id="services">
		<div class="container pt-xl-5 pt-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Our Specialization</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="row why-choose-agile-grids-top">
			<?php
				include("connection.php");
				$q = "SELECT DISTINCT(specialization) FROM `doctor`";
				$res= mysqli_query($conn,$q);
				while($row=mysqli_fetch_array($res))
				{
			?>
				<div class="col-lg-4 agileits-w3layouts-grid my-5">
					<div class="row wthree_agile_us">
						<div class="col-3 agile-why-text p-0 text-right">
							<div class="wthree_features_grid">
								<i class="fas fa-user-md"></i>
							</div>
						</div>
						<div class="col-9 agile-why-text-2">
							<h4 class="text-dark font-weight-bold mb-3"><?php echo $row ['specialization'];?></h4>
							<a href="view_doctor.php?specialize=<?php echo $row['specialization'];?>" class="btn btn-primary">View Doctors</a>
						</div>
					</div>
				</div>
				<?php 
				}
				?>
			</div>
		</div>
	</div>
	<!-- //services -->
<?php 
    include("footer.php");
?>