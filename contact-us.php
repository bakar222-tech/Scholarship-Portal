<?php
session_start();

include("dbconnection.php");
if(isset($_SESSION["uid1"]))
{
$user_id=$_SESSION["uid1"];
$query4="SELECT * FROM `users` WHERE id='$user_id'";
$run4=mysqli_query($con,$query4);
$data4=mysqli_fetch_assoc($run4);

}


?>
<!DOCTYPE html>
<html lang="en">

<head>
	<?php include './includes/web/resources.php'; ?>
</head>

<body>

	<!-- Header START -->
	<?php include './includes/web/header.php'; ?>
	<!-- Header END -->

	<!-- **************** MAIN CONTENT START **************** -->
	<main>

		<!-- =======================
Page Banner START -->
		<section class="pt-5 pb-0" style="background-image:url(assets/images/element/map.svg); background-position: center left; background-size: cover;">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 col-xl-6 text-center mx-auto">
						<!-- Title -->
						<h6 class="text-primary">Contact us</h6>
						<h1 class="mb-4">We're here to help!</h1>
					</div>
				</div>

				<!-- Contact info box -->
				<div class="row g-4 g-md-5 mb-lg-5 mt-lg-3">
					<!-- Box item -->
					<div class="col-lg-4 mt-lg-0">
						<div class="card card-body bg-primary shadow py-5 text-center h-100">
							<!-- Title -->
							<h5 class="text-white mb-3">Customer Support</h5>
							<ul class="list-inline mb-0">
								<!-- Address -->
								<li class="list-item mb-3">
									<a href="#" class="text-white"> <i class="fas fa-fw fa-map-marker-alt me-2 mt-1"></i>M.A Jinnah Campus, Defence Road,
										Off Raiwind Road, Lahore </a>
								</li>
								<!-- Phone number -->
								<li class="list-item mb-3">
									<a href="#" class="text-white"> <i class="fas fa-fw fa-phone-alt me-2"></i>0800-880-88 </a>
								</li>
								<!-- Email id -->
								<li class="list-item mb-0">
									<a href="#" class="text-white"> <i class="far fa-fw fa-envelope me-2"></i>example@@vu.edu.pk</a>
								</li>
							</ul>
						</div>
					</div>

					<!-- Box item -->
					<div class="col-lg-4 mt-lg-0">
						<div class="card card-body shadow py-5 text-center h-100">
							<!-- Title -->
							<h5 class="mb-3">Contact Address</h5>
							<ul class="list-inline mb-0">
								<!-- Address -->
								<li class="list-item mb-3 h6 fw-light">
									<a href="#"> <i class="fas fa-fw fa-map-marker-alt me-2 mt-1"></i>Virtual University Campus, West Canal Road, Abdullahpur, Faisalabad, Punjab</a>
								</li>
								<!-- Phone number -->
								<li class="list-item mb-3 h6 fw-light">
									<a href="#"> <i class="fas fa-fw fa-phone-alt me-2"></i>(041) 8720084 </a>
								</li>
								<!-- Email id -->
								<li class="list-item mb-0 h6 fw-light">
									<a href="#"> <i class="far fa-fw fa-envelope me-2"></i>example@vu.edu.pk </a>
								</li>
							</ul>
						</div>
					</div>

					<!-- Box item -->
					<div class="col-lg-4 mt-lg-0">
						<div class="card card-body shadow py-5 text-center h-100">
							<!-- Title -->
							<h5 class="mb-3">Main Office Address</h5>
							<ul class="list-inline mb-0">
								<!-- Address -->
								<li class="list-item mb-3 h6 fw-light">
									<a href="#"> <i class="fas fa-fw fa-map-marker-alt me-2 mt-1"></i>Virtual University Campus (Faisal Town), 939, Block-C, Moulana Shaukat Ali Road, Lahore </a>
								</li>
								<!-- Phone number -->
								<li class="list-item mb-3 h6 fw-light">
									<a href="#"> <i class="fas fa-fw fa-phone-alt me-2"></i>(042) 35163854 </a>
								</li>
								<!-- Email id -->
								<li class="list-item mb-0 h6 fw-light">
									<a href="#"> <i class="far fa-fw fa-envelope me-2"></i>example@@vu.edu.pk </a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- =======================
Page Banner END -->

		<!-- =======================
Map START -->
		<section class="pt-0">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<iframe class="w-100 h-400px grayscale rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343008!2d-74.00425878428698!3d40.74076684379132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c1654f3%3A0xc80f9cfce5383d5d!2sGoogle!5e0!3m2!1sen!2sin!4v1586000412513!5m2!1sen!2sin" height="500" style="border:0;" aria-hidden="false" tabindex="0"></iframe>
					</div>
				</div>
			</div>
		</section>
		<!-- =======================
Map END -->

	</main>
	<!-- **************** MAIN CONTENT END **************** -->

	<!-- =======================
Footer START -->
	<?php include './includes/web/footer.php'; ?>
	<!-- =======================
Footer END -->

	<!-- Back to top -->
	<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

	<!-- Bootstrap JS -->
	<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

	<!-- Template Functions -->
	<script src="assets/js/functions.js"></script>

</body>

</html>