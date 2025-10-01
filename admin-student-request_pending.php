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

if (isset($_GET['Approved'])) {
    $id = $_GET['Approved'];
    $value="Approved";
    $query4="UPDATE `users` SET `status`='$value' WHERE id='$id'";
    $run4=mysqli_query($con,$query4);
    if(isset($run4)){
      echo "<script>alert('Request has been Approved!')</script>";
      echo "<script>window.open('admin-student-request_pending.php','self')</script>";
    }
    else{
      echo "<script>alert('unknown error!')</script>";
      echo "<script>window.open('admin-student-request_pending.php','self')</script>";
    }
    
    
}

if (isset($_GET['Rejected'])) {
    $id = $_GET['Rejected'];
    $value="Rejected";
    $query4="UPDATE `users` SET `status`='$value' WHERE id='$id'";
    $run4=mysqli_query($con,$query4);
    if(isset($run4)){
      echo "<script>alert('Request has been Rejected!')</script>";
      echo "<script>window.open('admin-student-request_pending.php','self')</script>";
    }
    else{
      echo "<script>alert('unknown error!')</script>";
      echo "<script>window.open('admin-student-request_pending.php','self')</script>";
    }
    
    
}


$query5="SELECT * FROM `users` WHERE `status`='Pending'";
$run5=mysqli_query($con,$query5);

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
				<div class="row mb-3">
					<div class="col-12">
						<h1 class="h3 mb-2 mb-sm-0">Student Requests</h1>
					</div>
				</div>

				<!-- Main card START -->
				<div class="card bg-transparent border">

					<!-- Card body START -->
					<div class="card-body">
						<!-- Student request table START -->
						<div class="table-responsive border-0">
							<table class="table table-dark-gray align-middle p-4 mb-0 table-hover">

								<!-- Table head -->
								<thead>
									<tr>
										<th scope="col" class="border-0 rounded-start">Name</th>
										
										<th scope="col" class="border-0">Username/Email</th>
										<th scope="col" class="border-0 rounded-end">Contact</th>
										<th scope="col" class="border-0 rounded-end">Gender</th>
										<th scope="col" class="border-0 rounded-end">Date Of Birth</th>
										<th scope="col" class="border-0 rounded-end">Action</th>
									</tr>
								</thead>

								<!-- Table body START -->
								<tbody>
									<!-- Table row -->
									<?php 
       if ($run5==TRUE)
         {
       while($data=mysqli_fetch_array($run5))
       {?>
									<tr>
										<!-- Table data -->
										<td>
											<div class="d-flex align-items-center position-relative">
												<!-- Image -->
												<div class="avatar avatar-md">
													<img src="<?php echo "profiles/".$data['image']; ?>" class="rounded-circle" alt="">
												</div>
												<div class="mb-0 ms-2">
													<!-- Title -->
													<h6 class="mb-0"><a href="#" class="stretched-link"><?php echo $data['f_name']; ?> <?php echo $data['l_name']; ?></a></h6>
												</div>
											</div>
										</td>

										<!-- Table data -->
										<td class="text-center text-sm-start">
											<h6 class="mb-0"><?php echo $data['email']; ?></h6>
										</td>

										<!-- Table data -->
										<td><?php echo $data['contact']; ?></td>
										<td><?php echo $data['gender']; ?></td>
										<td><?php echo $data['dob']; ?></td>

										

										<!-- Table data -->
										<td>
											<a href="?Approved=<?php echo $data['id']; ?>" class="btn btn-primary-soft me-1 mb-1 mb-lg-0">Approve</a>
											<a href="?Rejected=<?php echo $data['id']; ?>" class="btn btn-secondary-soft me-1 mb-1 mb-lg-0">Reject</a>
											<a href="admin-user_detail.php?view=<?php echo $data['id']; ?>" class="btn btn-success-soft me-1 mb-1 mb-lg-0">View</a>

										</td>
									</tr>
									<?php  
       }
     }
     ?>

								</tbody>
								<!-- Table body END -->
							</table>
						</div>
						<!-- Student request table END -->
					</div>
					<!-- Card body END -->

					
					<!-- Card footer END -->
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
	<script src="assets/vendor/choices/js/choices.min.js"></script>
	<script src="assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js"></script>

	<!-- Template Functions -->
	<script src="assets/js/functions.js"></script>

</body>

</html>