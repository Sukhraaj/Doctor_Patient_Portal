<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Heal Tutor</title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="UTF-8" />
	<meta name="keywords" content="Medic Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!--// Meta tag Keywords -->

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<!-- //Custom-Files -->

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //Web-Fonts -->

</head>

<body>
	<!-- header -->
	<header>
		<!-- top-bar -->
		<div class="top-bar py-3">
			<div class="container">
				<div class="row">
					<div class="col-lg-7 top-social-agile">
						<div class="row">
							<div class="col-6 header-top_w3layouts pl-3 text-lg-left text-center">
								<p class="text-white">
									<i class="fas fa-map-marker-alt mr-2"></i>Parma Via Modena,BO, Italy</p>
							</div>
						</div>
					</div>
					<div class="col-lg-5 top-social-agile text-lg-right text-center">
						<div class="row">
							<div class="col-lg-7 col-6 top-w3layouts">
								<p class="text-white">
									<i class="far fa-envelope-open mr-2"></i>
									<a href="mailto:info@example.com" class="text-white">info@example.com</a>
								</p>
							</div>
							<div class="col-lg-5 col-6 header-w3layouts pl-4 text-lg-left">
								<p class="text-white">
									<i class="fas fa-phone mr-2"></i>+1 000263676</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- //top-bar -->

	<!-- header 2 -->
	<div id="home">
		<!-- navigation -->
		<div class="main-top py-1">
			<nav class="navbar navbar-expand-lg navbar-light fixed-navi">
				<div class="container">
					<!-- logo -->
					<h1>
						<a class="navbar-brand font-weight-bold font-italic" href="index.php">
							<span>Heal</span>Tutor
							<i class="fas fa-syringe"></i>
						</a>
					</h1>
					<!-- //logo -->
					<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
					    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
					</button>
					<div class="collapse navbar-collapse text-center" id="navbarSupportedContent">
					<ul class="navbar-nav ml-lg-auto">
							<li class="nav-item mt-lg-0 mt-3">
								<a class="nav-link" href="index.php">Home</a>
							</li>
							<li class="nav-item  mx-lg-4 my-lg-0 my-3">
								<a class="nav-link" href="view_specialization.php">Our Specialization</a>
							</li>
							<?php 
							if(isset($_SESSION["p_email"]))
							{
							?>
							<li class="nav-item mx-lg-4 my-lg-0 my-3">
								<a class="nav-link" href="view_appointment.php">My Appointments</a>
							</li>
							<?php
							}
							?>
						</ul>
						<!-- login -->
						<?php 

						if(!isset($_SESSION["p_email"]))
						{
						?>
						<a href="#" class="login-button ml-lg-5 mt-lg-0 mt-4 mb-lg-0 mb-3" data-toggle="modal" data-target="#exampleModalCenter1">
							<i class="fas fa-sign-in-alt mr-2"></i>Patient Login
						</a>
						<a href="../doctor_portal/" class="login-button ml-lg-5 mt-lg-0 mt-4 mb-lg-0 mb-3">
							<i class="fas fa-sign-in-alt mr-2"></i>Doctor Login
						</a>
						<!-- //login -->
						<?php 
						}
						else{
						?>
							<a href="logout.php" class="login-button ml-lg-5 mt-lg-0 mt-4 mb-lg-0 mb-3">
							<i class="fas fa-sign-in-alt mr-2"></i>Logout</a>
						<?php
						}
						?>
					</div>
				</div>
			</nav>
		</div>
		<!-- //navigation -->
		<!-- modal -->
		<!-- login -->
		<div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header text-center">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="login px-4 mx-auto mw-100">
							<h5 class="text-center mb-4">Login Now</h5>
							<form action="check_login.php" method="post">
								<div class="form-group">
									<label>Email</label>
									<input type="text" class="form-control" name="email" placeholder="" required="">
								</div>
								<div class="form-group">
									<label class="mb-2">Password</label>
									<input type="password" class="form-control" name="password" placeholder="" required="">
								</div>
								<button type="submit" name="login" class="btn submit mb-4">Login</button>
								
								<p class="account-w3ls text-center pb-4">
									Don't have an account?
									<a href="#" data-toggle="modal" data-target="#exampleModalCenter2">Create one now</a>
								</p>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- //login -->
		<!-- register -->
		<div class="modal fade" id="exampleModalCenter2" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content modal-content-2">
					<div class="modal-header text-center">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="login px-4 mx-auto mw-100">
							<h5 class="text-center mb-4">Register Now</h5>
							<form action="check_register.php" method="post">
								<div class="row">
									<div class="col-md-6">
										<label for="inputtext" class="form-label">Patient Name</label>
										<input type="text" name="name" class="form-control" required id="inputPassword4">
									</div>
									<div class="col-md-6">
										<label for="inputEmail4" class="form-label">Email</label>
										<input type="email" name="email" class="form-control" required id="inputEmail4">
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<label for="inputPassword4" class="form-label">Password</label>
										<input type="password" name="password" class="form-control" required id="inputPassword4">
									</div>
									<div class="col-md-6">
										<label for="inputnumber" class="form-label">Contact</label>
										<input type="number" name="contact" class="form-control" min="10" required id="inputPassword4">
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<label for="inputExperience" class="form-label">Date of Birth</label>
										<input type="date" name="dob" required class="form-control" id="inputZip">
									</div>
									<div class="col-md-6">
										<label for="inputtext" class="form-label">Address</label>
										<textarea name="address" class="form-control" required id="inputSpecialization"></textarea>
									</div>
								</div>
								<div class="col-md-12">
								<label class="form-label">Gender</label>
								<input type="radio" name="gender" value="male">Male
										<input type="radio" name="gender" value="female">Female  
								</div>
								<div class="col-md-12">
								<button type="submit" name="submit" class="btn btn-primary mx-auto d-block my-2">Register</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- //register -->
		<!-- //modal -->
	</div>
	<!-- //header 2 -->

	<!-- banner -->
	<div class="slider">
		<div class="callbacks_container">
			<ul class="rslides callbacks callbacks1" id="slider4">
				<li>
					<div class="banner-top1">
						<div class="banner-info_agile_w3ls">
							<div class="container">
								<h3>Medical services that you
									<span>can trust</span>
								</h3>
								<!-- <p class="mt-3 mb-md-5 mb-3">sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad
									minim veniam, quis nostrud exercitation
									ullamco.</p> -->
								<!-- <a href="about.php">Read More
									<i class="fa fa-caret-right ml-2" aria-hidden="true"></i>
								</a> -->
							</div>
						</div>
					</div>
				</li>
			</ul>
		</div>
	</div>
	<!-- //banner -->
	<div class="clearfix"></div>

	<!-- middle section -->
	<div class="w3ls-welcome py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="row">
				<div class="col-lg-5 welcome-right">
					<img src="images/b2.png" alt=" " class="img-fluid">
				</div>
				<div class="col-lg-7 welcome-left mt-4">
					<h3>Medicine is the science of uncertainity and an art of probability</h3>
					<h4 class="my-4 font-italic">A good physician treats the disease, the great physician treats the patient who has the disease.</h4>
					<p>True professionals provide considered advice. And sometimes doing nothing is exactly the right thing to do. The same is true of medicine. Recognize that the doctor who advises no action may be the one who really cares for you.</p>
					
				</div>
			</div>
		</div>
	</div>
	<!-- //middle section -->
<?php 
	include("footer.php");
?>