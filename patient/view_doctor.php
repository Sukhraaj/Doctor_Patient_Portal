<?php 
include("header.php");
?>
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="index.php">Home</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Our Specialists</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- team -->
	<section class="team py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Our Doctors</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="row inner-sec-w3layouts-agileinfo">
            <?php
            include('connection.php');
            $q="SELECT * FROM doctor where specialization = '$_REQUEST[specialize]'";
            $res=mysqli_query($conn,$q);
            while($row=mysqli_fetch_array($res))
            {
            ?>
				<div class="col-md-4 team-grids text-center my-5">
					<!-- <img src="images/t1.jpg" class="img-fluid" alt=""> -->
                    <i class="fas fa-user-md" style="font-size:300px;"></i>
					<div class="team-info">
						<div class="caption">
							<h4><?php echo $row['doctor_name'];?></h4>
							<h6><?php echo $_REQUEST["specialize"]?></h6>
						</div>
						<div class="social-icons-section">
                            <a href="make_appointment.php?doctor_id=<?php echo $row['email'];?>" class="btn btn-primary">Make Appointment</a>
						</div>

					</div>
				</div>
            <?php 
            }
            ?>
			</div>
		</div>
	</section>
	<!-- team -->

<?php 
    include("footer.php");
?>