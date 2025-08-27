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
				<li class="breadcrumb-item active" aria-current="page"></li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-md-5 mb-4">
				<h3 class="title">Thankyou!</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<p class="aboutpara text-center mx-auto">Thankyou for making an appoitnment. Check your appointments for more details.</p>
		</div>
	</section>
	<!-- //about -->

<?php 
    include("footer.php");
?>