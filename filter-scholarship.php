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

$query5="SELECT * FROM `scholarships`";
$run5=mysqli_query($con,$query5);

if (isset($_GET['scholarship_name'])) {
    $scholarship_name=$_GET['scholarship_name'];
    $query5="SELECT * FROM `scholarships` WHERE `category`='$scholarship_name'";
    $run5=mysqli_query($con,$query5);

}

if(isset($_POST['submit']))
{
$name=$_POST['name'];
$University=$_POST['University'];
$Department=$_POST['Department'];
$Courses=$_POST['Courses'];
$Expertise=$_POST['Expertise'];
$Interests=$_POST['Interests'];

$query5="SELECT * FROM `scholarships` WHERE `name` LIKE '%$name%' AND `University` LIKE '%$University%' AND `Department` LIKE '%$Department%' AND `Courses` LIKE '%$Courses%' AND `Expertise` LIKE '%$Expertise%' AND `Interests` LIKE '%$Interests%'";
$run5=mysqli_query($con,$query5);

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
<section class="bg-blue align-items-center d-flex" style="background:url(assets/images/pattern/04.png) no-repeat center center; background-size:cover;">
	<div class="container">
		<div class="row">
			<div class="col-12 text-center">
				<!-- Title -->
				<h1 class="text-white">Filter Scholorships</h1>
				<!-- Breadcrumb -->
				<div class="d-flex justify-content-center">
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
							<li class="breadcrumb-item"><a href="index.php">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Filter Scholorships</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- =======================
Page Banner END -->

<!-- =======================
Page content START -->
<section class="py-5">
<div class="container">
	<div class="row">

		<!-- Right sidebar START -->
		<div class="col-lg-4 col-xl-3 pt-5 pt-lg-0">
			<!-- Responsive offcanvas body START -->
			<nav class="navbar navbar-light navbar-expand-lg mx-0">
				<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
					<div class="offcanvas-header bg-light">
						<h5 class="offcanvas-title" id="offcanvasNavbarLabel">Advance Filter</h5>
						<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
					</div>
					<div class="offcanvas-body p-3 p-lg-0">
						<form method="post">
								<!-- Category START -->
								<div class="card card-body shadow p-4 mb-4">
									<!-- Title -->
									<h4 class="mb-3">Category</h4>

    
        <a href="filter-scholarship.php?scholarship_name=University Based Scholarship">
                        <p style="background-color:white;font-weight: bold;">University Based Scholarship</p></a>
    
        <a href="filter-scholarship.php?scholarship_name=Country Based Scholarship">
                        <p style="background-color:white;font-weight: bold;">Country Based Scholarship</p></a>
    
        <a href="filter-scholarship.php?scholarship_name=Professors Based Scholarships">
                        <p style="background-color:white;font-weight: bold;">Professors Based Scholarships</p></a>


                        <a href="filter-scholarship.php?scholarship_name=Funded Govt Project Lab Based Scholarship">
                        <p style="background-color:white;font-weight: bold;">Funded Govt Project Lab Based Scholarship</p></a>


									
								</div>
								<!-- Category END -->
	
		
								<!-- Education level START -->
								<div class="card card-body shadow p-4 mb-4">
									<!-- Title -->
									<h4 class="mb-3">Filter Scholarship</h4>
									<form method="post">
<div class="alert">
<table class="">
<tr><td>Scholarship Name:*</td></tr><tr>
<td><input type="text" name="name" class="form-control"></td></tr>
<tr><td>University:*</td></tr><tr>
<td><input type="text" name="University" class="form-control"></td></tr>
<tr><td>Department:*</td></tr><tr>
<td><input type="text" name="Department" class="form-control"></td></tr>
<tr><td>Courses:*</td></tr><tr>
<td><input type="text" name="Courses" class="form-control"></td></tr>
<tr><td>Area of Expertise:*</td></tr><tr>
<td><input type="text" name="Expertise" class="form-control"></td></tr>
<tr><td>Professional Interests:*</td></tr><tr>
<td><input type="text" name="Interests" class="form-control"></td></tr>

<tr>
<td><br><div ><button type="submit" name="submit" class="btn btn-primary">Search</button></div><br><br></td></tr>
</table>
</div>
</form>
								</div>
								<!-- Skill level END -->
		
								
						</form><!-- Form End -->
					</div>

					

				</div>
			</nav>
			<!-- Responsive offcanvas body END -->
		</div>
		<!-- Right sidebar END -->


		<!-- Main content START -->
		<div class="col-lg-8 col-xl-9">
			<!-- Course Grid START -->
			<div class="row g-4">
<?php 
       if ($run5==TRUE)
         {
       while($data=mysqli_fetch_array($run5))
       {

        ?>
				<!-- Card item START -->
				<div class="col-sm-6 col-xl-4">
					
        <div class="card shadow h-100">
    <!-- Card body -->
    <div class="card-body pb-0">
        <!-- Badge and favorite -->
        <div class="d-flex justify-content-between mb-3">
            <div class="hstack gap-2">
                
            </div>
        </div>
        <!-- Title -->
        <h5 class="card-title fw-normal"><a href="scholarship-detail.php?s_id=<?php echo $data['id']; ?>"><?php echo $data['name']; ?></a></h5>
        <a href="#" class="badge bg-dark text-white"><?php echo $data['Department']; ?></a>
        <a href="#" class="badge bg-orange bg-opacity-10 text-orange"><?php echo $data['category']; ?></a>
        
        <p class="mb-2 text-truncate-2">University: <?php echo $data['University']; ?></p>
    </div>
    <!-- Card footer -->
    <div class="card-footer pt-0 pb-3">
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i><?php echo $data['due_date']; ?></span>
            <a href="scholarship-detail.php?s_id=<?php echo $data['id']; ?>" class="btn-sm btn-success-soft item-show-hover"><i class="fas fa-bolt me-2"></i>Read More</a>
        </div>
    </div>
</div>

            

				</div>
				<!-- Card item END -->

				<?php  
       }
     }
     ?>

			</div>
			<!-- Course Grid END -->

			
		</div>
		<!-- Main content END -->
	</div><!-- Row END -->
</div>
</section>
<!-- =======================
Page content END -->

<!-- =======================
Newsletter START -->
<section class="pt-0">
<div class="container position-relative overflow-hidden">
	<!-- SVG decoration -->
	<figure class="position-absolute top-50 start-50 translate-middle ms-3">
		<svg>
			<path d="m496 22.999c0 10.493-8.506 18.999-18.999 18.999s-19-8.506-19-18.999 8.507-18.999 19-18.999 18.999 8.506 18.999 18.999z" fill="#fff" fill-rule="evenodd" opacity=".502"/>
			<path d="m775 102.5c0 5.799-4.701 10.5-10.5 10.5-5.798 0-10.499-4.701-10.499-10.5 0-5.798 4.701-10.499 10.499-10.499 5.799 0 10.5 4.701 10.5 10.499z" fill="#fff" fill-rule="evenodd" opacity=".102"/>
			<path d="m192 102c0 6.626-5.373 11.999-12 11.999s-11.999-5.373-11.999-11.999c0-6.628 5.372-12 11.999-12s12 5.372 12 12z" fill="#fff" fill-rule="evenodd" opacity=".2"/>
			<path d="m20.499 10.25c0 5.66-4.589 10.249-10.25 10.249-5.66 0-10.249-4.589-10.249-10.249-0-5.661 4.589-10.25 10.249-10.25 5.661-0 10.25 4.589 10.25 10.25z" fill="#fff" fill-rule="evenodd" opacity=".2"/>
		</svg>
	</figure>
	<!-- Svg decoration -->
	<figure class="position-absolute bottom-0 end-0 mb-5 d-none d-sm-block">
		<svg class="rotate-130" width="258.7px" height="86.9px" viewBox="0 0 258.7 86.9">
			<path stroke="white" fill="none" stroke-width="2" d="M0,7.2c16,0,16,25.5,31.9,25.5c16,0,16-25.5,31.9-25.5c16,0,16,25.5,31.9,25.5c16,0,16-25.5,31.9-25.5 c16,0,16,25.5,31.9,25.5c16,0,16-25.5,31.9-25.5c16,0,16,25.5,31.9,25.5s16-25.5,31.9-25.5"/>
			<path stroke="white" fill="none" stroke-width="2" d="M0,57c16,0,16,25.5,31.9,25.5c16,0,16-25.5,31.9-25.5c16,0,16,25.5,31.9,25.5c16,0,16-25.5,31.9-25.5 c16,0,16,25.5,31.9,25.5c16,0,16-25.5,31.9-25.5c16,0,16,25.5,31.9,25.5s16-25.5,31.9-25.5"/>
		</svg>
	</figure>
	
	<div class="bg-grad-pink p-3 p-sm-5 rounded-3">
		<div class="row justify-content-center position-relative">
			<!-- SVG decoration -->
			<figure class="fill-white opacity-1 position-absolute top-50 start-0 translate-middle-y">
				<svg width="141px" height="141px">
					<path d="M140.520,70.258 C140.520,109.064 109.062,140.519 70.258,140.519 C31.454,140.519 -0.004,109.064 -0.004,70.258 C-0.004,31.455 31.454,-0.003 70.258,-0.003 C109.062,-0.003 140.520,31.455 140.520,70.258 Z"/>
				</svg>
			</figure>
			<!-- Newsletter -->
			<div class="col-12 position-relative my-2 my-sm-3">
				<div class="row align-items-center">
					<!-- Title -->
					<div class="col-lg-6">
						<h3 class="text-white mb-3 mb-lg-0">Are you ready for a more great Conversation?</h3>
					</div>
				</div>
			</div>
		</div> <!-- Row END -->
	</div>
</div>
</section>
<!-- =======================
Newsletter END -->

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

<!-- Vendors -->
<script src="assets/vendor/choices/js/choices.min.js"></script>

<!-- Template Functions -->
<script src="assets/js/functions.js"></script>

</body>

</html>