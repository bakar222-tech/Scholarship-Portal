<?php
session_start();

include("dbconnection.php");
if(isset($_SESSION["uid2"]))
{
$user_id=$_SESSION["uid2"];
$query4="SELECT * FROM `users` WHERE id='$user_id'";
$run4=mysqli_query($con,$query4);
$data4=mysqli_fetch_assoc($run4);

}else
{
    header("location:index.php");
    exit();
}

if (isset($_GET['view'])) {
    $view=$_GET['view'];
    $query="SELECT * FROM `users` WHERE id='$view'";
    $run=mysqli_query($con,$query);
    $data=mysqli_fetch_assoc($run);
}

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <?php include './includes/admin/admin-resources.php'; ?>
</head>

<body>

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- Sidebar START -->
        <?php include './includes/admin/sidebar-nav.php'; ?>
        <!-- Sidebar END -->

        <!-- Page content START -->
        <div class="page-content">

            <?php include './includes/admin/top-navbar.php'; ?>

            <!-- Page main content START -->
            <div class="page-content-wrapper border">

                <div class="row mb-3">
                    <div class="col-12 d-sm-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-2 mb-sm-0">User Detail</h1>
                    </div>
                </div>

                <!-- Main card START -->
                <div class="card bg-transparent border">

                    <!-- Card body START -->
                    <div class="card-body">
                        <div class="row g-4">

                            <!-- Card item START -->
                            <div class="col-md-6 col-xxl-6">
                                <div class="card bg-transparent border rounded-3 h-100">

                                <div class="card-header bg-transparent border-bottom d-flex align-items-sm-center justify-content-between">
										<div class="d-sm-flex align-items-center">
											<!-- Avatar -->
											<div class="avatar avatar-md flex-shrink-0">
												<img class="avatar-img rounded-circle" src="<?php echo "profiles/".$data['image'];?>" alt="avatar">
											</div>
											<!-- Info -->
											<div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
												<h5 class="mb-0"><a href="#"><?php echo $data['f_name'];?> <?php echo $data['l_name'];?></a></h5>
												<p class="mb-0 small"><?php echo $data['email'];?></p>
											</div>
										</div>

										<!-- Edit dropdown -->
										
									</div>

                                    <!-- Card body START -->
                                    <div class="card-body">

                                        <!-- Information START -->
                                        <div class="row">

                                            <!-- Information item -->
                                            <div class="col-md-6">
                                                <ul class="list-group list-group-borderless">

                                                    <li class="list-group-item">
                                                        <span>Full Name:</span>
                                                        <span class="h6 mb-0"><?php echo $data['f_name'];?> <?php echo $data['l_name'];?></span>
                                                    </li>

                                                    <li class="list-group-item">
                                                        <span>Mobile Number:</span>
                                                        <span class="h6 mb-0"><?php echo $data['contact'];?></span>
                                                    </li>
                                                </ul>
                                            </div>

                                            <!-- Information item -->
                                            <div class="col-md-6">
                                                <ul class="list-group list-group-borderless">

                                                    <li class="list-group-item">
                                                        <span>Gender:</span>
                                                        <span class="h6 mb-0"><?php echo $data['gender'];?></span>
                                                    </li>

                                                    <li class="list-group-item">
                                                        <span>Request Status:</span>
                                                        <span class="h6 mb-0"><?php echo $data['status'];?></span>
                                                    </li>
                                                </ul>
                                            </div>

                                            <!-- Information item -->
                                            <div class="col-12">
                                                <ul class="list-group list-group-borderless">
                                                    <li class="list-group-item">
                                                        <span>Date of Birth:</span>
                                                        <span class="h6 mb-0"><?php echo $data['dob'];?></span>
                                                    
                                                    </li>
                                                </ul>
                                            </div>

                                            <!-- Information item -->
                                            
                                        </div>
                                        <!-- Information END -->
                                    </div>
                                    <!-- Card body END -->
                                </div>
                            </div>
                            <!-- Card item END -->

                        </div>
                    </div>
                    <!-- Card body END -->

                </div>
                <!-- Main card END -->
            </div>
            <!-- Page main content END -->

        </div>
        <!-- Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- Back to top -->
    <div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

    <!-- Bootstrap JS -->
    <script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendors -->
    <script src="assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js"></script>

    <!-- Template Functions -->
    <script src="assets/js/functions.js"></script>

</body>

</html>