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

if (isset($_GET['s_id'])) {
	$s_id=$_GET['s_id'];
	$query1="DELETE FROM `scholarships` WHERE `id`='$s_id'";
    $run1=mysqli_query($con,$query1);
    if(isset($run1)){
       echo "<script>alert('Successfully deleted!')</script>";
       echo "<script>window.open('admin-scholarship-list.php','self')</script>";
     }
     else{
       echo "<script>alert('unknown error!')</script>";
       echo "<script>window.open('admin-scholarship-list.php','self')</script>";
     }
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

			<!-- Top bar START -->
			<?php include './includes/admin/top-navbar.php'; ?>
			<!-- Top bar END -->

			<!-- Page main content START -->
			<div class="page-content-wrapper border">

				<!-- Title -->
				<div class="row mb-3">
					<div class="col-12 d-sm-flex justify-content-between align-items-center">
						<h1 class="h3 mb-2 mb-sm-0">Scholarships</h1>
						<a href="admin-create-scholarship.php" class="btn btn-sm btn-primary mb-0">Create a Scholarship</a>
					</div>
				</div>


				<!-- Card START -->
				<div class="card bg-transparent border">

					<!-- Card body START -->
					<div class="card-body">
						<!-- Course table START -->
						<div class="table-responsive border-0 rounded-3">
							<!-- Table START -->
							<table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
								<!-- Table head -->
								<thead>

									<tr>
										<th scope="col" class="border-0 rounded-start">Scholarship Name</th>
										<th scope="col" class="border-0">Category</th>
										<th scope="col" class="border-0">University</th>
										<th scope="col" class="border-0">Department</th>
										<th scope="col" class="border-0">Due Date</th>
										<th scope="col" class="border-0 rounded-end">Action</th>
									</tr>
								</thead>

								<!-- Table body START -->
								<tbody>
									<?php 
       if ($run5==TRUE)
         {
       while($data=mysqli_fetch_array($run5))
       {

        ?>

									<!-- Table row -->
									<tr>
										<!-- Table data -->
										<td>
											<div class="d-flex align-items-center position-relative">
												<!-- Image -->
												<div class="w-60px">
										
												</div>
												<!-- Title -->
												<h6 class="mb-0 ms-2">
													<a href="#" class="stretched-link"><?php echo $data['name']; ?></a>
												</h6>
											</div>
										</td>


										<!-- Table data -->
										<td><?php echo $data['category']; ?></td>
										<td><?php echo $data['University']; ?></td>
										<td><?php echo $data['Department']; ?></td>
										<td><?php echo $data['due_date']; ?></td>



										<!-- Table data -->
										
										<!-- Table data -->
										<td>
											<a href="admin-scholarship-detail.php?s_id=<?php echo $data['id']; ?>" class="btn btn-sm btn-success-soft me-1 mb-1 mb-md-0">view</a>
											<a href="update_scholarship.php?s_id=<?php echo $data['id']; ?>" class="btn btn-sm btn-warning-soft me-1 mb-1 mb-md-0">Edit</a>
											<a href="?s_id=<?php echo $data['id']; ?>" class="btn btn-sm btn-danger-soft me-1 mb-1 mb-md-0">Delete</a>
											
										</td>
									</tr>
									<?php  
       }
     }
     ?>

								</tbody>
								<!-- Table body END -->
							</table>
							<!-- Table END -->
						</div>
						<!-- Course table END -->
					</div>
					<!-- Card body END -->

					<!-- Card footer START -->
			
					<!-- Card footer END -->
				</div>
				<!-- Card END -->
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