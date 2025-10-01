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

if (isset($_GET['s_id'])) {
	$s_id=$_GET['s_id'];
	$query5="SELECT * FROM `scholarships` WHERE `id`='$s_id'";
	$run5=mysqli_query($con,$query5);
	$data=mysqli_fetch_array($run5);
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

				<!-- Main card START -->
				<div class="card bg-transparent border">

					<!-- Card body START -->
					<div class="card-body">
						
	<?php include './includes/web/scholarship/scholarship-detail-header.php'; ?>
<!-- =======================
Page intro END -->
<section class="pb-0 py-lg-5 mb-lg-5">
	<div class="container">
		<div class="row">
			<!-- Main content START -->
			<div class="col-lg-8">
				<?php include './includes/web/scholarship/scholarship-detail-body.php'; ?>	
			</div>
			<!-- Main content END -->

			<!-- Right sidebar START -->
			<div class="col-lg-4 pt-5 pt-lg-0">
				<div class="row mb-5 mb-lg-0">
					<div class="col-md-6 col-lg-12">
						<!-- Course Card START -->
							<?php include './includes/web/scholarship/scholarship-detail-rightside.php'; ?>	
						<!-- Course Card END -->
					</div>

					
				</div><!-- Row End -->
			</div>
			<!-- Right sidebar END -->

		</div><!-- Row END -->
	</div>
</section>
<!-- =======================
Page content END -->
						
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