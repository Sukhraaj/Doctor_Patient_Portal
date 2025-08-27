<?php
session_start();

if(isset($_SESSION["email"]))
{
    
    $email = $_SESSION["email"];
}
else{
    echo "<script>window.location.assign('login.php?msg=Please login first to access this page')</script>";
}
include("header.php");
?>
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

    
        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Doctors</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                            include("connection.php");
                                            $q1 = mysqli_query($conn,"SELECT count(*) FROM `doctor`");
                                            if($c1 = mysqli_fetch_array($q1))
                                            {
                                                echo $c1[0];
                                            }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-md fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Patients</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                            include("connection.php");
                                            $q2 = mysqli_query($conn,"SELECT count(*) FROM `patient`");
                                            if($c2 = mysqli_fetch_array($q2))
                                            {
                                                echo $c2[0];
                                            }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-hospital-user fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Appointments</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php 
                                            include("connection.php");
                                            $q3 = mysqli_query($conn,"SELECT count(*) FROM `appointment`");
                                            if($c3 = mysqli_fetch_array($q3))
                                            {
                                                echo $c3[0];
                                            }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
            </div>
                    
            <div class="row">
                <div class="col-md-12">
                    <img src="img/dashboard.png" class="img-fluid" alt="">
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->
<?php 
include("footer.php");
?>