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

$query5="SELECT * FROM `scholarships`";
$run5=mysqli_query($con,$query5);
$row5=mysqli_num_rows($run5);

$query6="SELECT * FROM `users` WHERE `status`='Approved'";
$run6=mysqli_query($con,$query6);
$row6=mysqli_num_rows($run6);

$query7="SELECT * FROM `users` WHERE `status`='Pending'";
$run7=mysqli_query($con,$query7);
$row7=mysqli_num_rows($run7);

$query8="SELECT * FROM `users` WHERE `status`='Rejected'";
$run8=mysqli_query($con,$query8);
$row8=mysqli_num_rows($run8);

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

				<!-- Title -->
				<div class="row">
					<div class="col-12 mb-3">
						<h1 class="h3 mb-2 mb-sm-0">Dashboard</h1>
					</div>
				</div>

				<!-- Counter boxes START -->
				<div class="row g-4 mb-4">
					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-warning bg-opacity-15 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h2><?php echo $row5; ?></h2>
									<span class="mb-0 h6 fw-light">Total Scholarships</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-warning text-white mb-0"><i class="fas fa-tv fa-fw"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-purple bg-opacity-10 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h2><?php echo $row6; ?></h2>
									<span class="mb-0 h6 fw-light">Approved / Active Users</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-purple text-white mb-0"><i class="fas fa-user-tie fa-fw"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-primary bg-opacity-10 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<h2 ><?php echo $row7; ?></h2>
									<span class="mb-0 h6 fw-light">Total Pending Users Requests</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-primary text-white mb-0"><i class="fas fa-user-graduate fa-fw"></i></div>
							</div>
						</div>
					</div>

					<!-- Counter item -->
					<div class="col-md-6 col-xxl-3">
						<div class="card card-body bg-danger bg-opacity-10 p-4 h-100">
							<div class="d-flex justify-content-between align-items-center">
								<!-- Digit -->
								<div>
									<div class="d-flex">
										<h2><?php echo $row8; ?></h2>
									</div>
									<span class="mb-0 h6 fw-light">Rejected Users</span>
								</div>
								<!-- Icon -->
								<div class="icon-lg rounded-circle bg-danger text-white mb-0"><i class="bi bi-stopwatch-fill fa-fw"></i></div>
							</div>
						</div>
					</div>
				</div>
				<!-- Counter boxes END -->

				<!-- Chart and Ticket START -->
				<div class="row g-4 mb-4">

					<!-- Chart START -->
					<div class="col-xxl-8">
						<div class="card shadow h-100">

							<!-- Card header -->
							<div class="card-header p-4 border-bottom">
								<h5 class="card-header-title">Applications</h5>
							</div>

							<!-- Card body -->
							<div class="card-body">
								<!-- Apex chart -->
								<div id="ChartPayout"></div>
							</div>
						</div>
					</div>
					<!-- Chart END -->

					<!-- Ticket START -->
					<div class="col-xxl-4">
						<div class="card shadow h-100">
							<!-- Card header -->
							<div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
								<h5 class="card-header-title">Student Requests</h5>
								<a href="admin-student-request_pending.php" class="btn btn-link p-0 mb-0">View all</a>
							</div>

							<!-- Card body START -->
							<div class="card-body p-4">

								<?php 
       if ($run7==TRUE)
         {
       while($data=mysqli_fetch_array($run7))
       {?>

								<!-- Ticket item START -->
								<div class="d-flex justify-content-between position-relative">
									<div class="d-sm-flex">
										<!-- Avatar -->
										<div class="avatar avatar-md flex-shrink-0">
											<img class="avatar-img rounded-circle" src="<?php echo "profiles/".$data['image']; ?>" alt="avatar">
										</div>
										<!-- Info -->
										<div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
											<h6 class="mb-0"><a href="#" class="stretched-link"><?php echo $data['f_name']; ?> <?php echo $data['l_name']; ?></a></h6>
											<span class="small"><?php echo $data['email']; ?></span>
										</div>
									</div>
								</div>
								<!-- Ticket item END -->

								<hr><!-- Divider -->

								<?php  
       }
     }
     ?>

								

							</div>
							<!-- Card body END -->
						</div>
					</div>
					<!-- Ticket END -->
				</div>
				<!-- Chart and Ticket END -->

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
	<script src="assets/vendor/purecounterjs/dist/purecounter_vanilla.js"></script>
	<script src="assets/vendor/apexcharts/js/apexcharts.min.js"></script>
	<script src="assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js"></script>

	<!-- Template Functions -->
	<script src="assets/js/functions.js"></script>


</body>

</html>