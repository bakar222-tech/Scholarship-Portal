<?php
include("header.php"); 
session_start();
if(isset($_POST["done"])){
  $email=$_POST["email"];
    $pass=$_POST["psw"];
    $query1="SELECT * FROM `users` WHERE  email='$email' AND password='$pass' AND account_type='User'";
    $run1=mysqli_query($con,$query1);
  $query2="SELECT * FROM `users` WHERE  email='$email' AND password='$pass' AND account_type='Admin'";
    $run2=mysqli_query($con,$query2);
  $row1=mysqli_num_rows($run1);
  $row2=mysqli_num_rows($run2);
  if($row2>0){
    $data2=mysqli_fetch_assoc($run2);
    $id2=$data2['id'];
    $_SESSION['uid2']=$id2;
    header("location:admin-dashboard.php");
    exit();
  }else if($row1>0){
    $data1=mysqli_fetch_assoc($run1);
    $id1=$data1['id'];
    $status=$data1['status'];
    if($status=="Pending")
      {
        echo "<script>alert('User request is pending!')</script>";
      }
    elseif($status=="Rejected")
      {
        echo "<script>alert('User request is rejected by Admin!')</script>";
      }
    elseif($status=="Approved")
      {
        $_SESSION['uid1']=$id1;
    echo "<script>alert('User request is approved by Admin!')</script>";
    header("location:index.php");
    exit();
      }
    else
    {
      echo "<script>alert('Username does not match with the records in database!')</script>";
    }
    
  }
  
  else{
    echo "<script>alert('User name OR Password is invalid')</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<?php include './includes/web/resources.php'; ?>

</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
	<section class="p-0 d-flex align-items-center position-relative overflow-hidden">
	
		<div class="container-fluid">
			<div class="row">
				<!-- left -->
				<div class="col-12 col-lg-6 d-md-flex align-items-center justify-content-center bg-primary bg-opacity-10 vh-lg-100">
					<div class="p-3 p-lg-5">
						<!-- Title -->
						<div class="text-center">
							<h2 class="fw-bold">Welcome to our largest community</h2>
							<p class="mb-0 h6 fw-light">Let's learn something new today!</p>
						</div>
						<!-- SVG Image -->
						<img src="assets/images/element/02.svg" class="mt-5" alt="">
						<!-- Info -->
						<div class="d-sm-flex mt-5 align-items-center justify-content-center">
							<!-- Avatar group -->
							<ul class="avatar-group mb-2 mb-sm-0">
								<li class="avatar avatar-sm">
									<img class="avatar-img rounded-circle" src="assets/images/avatar/01.jpg" alt="avatar">
								</li>
								<li class="avatar avatar-sm">
									<img class="avatar-img rounded-circle" src="assets/images/avatar/02.jpg" alt="avatar">
								</li>
								<li class="avatar avatar-sm">
									<img class="avatar-img rounded-circle" src="assets/images/avatar/03.jpg" alt="avatar">
								</li>
								<li class="avatar avatar-sm">
									<img class="avatar-img rounded-circle" src="assets/images/avatar/04.jpg" alt="avatar">
								</li>
							</ul>
							<!-- Content -->
							<p class="mb-0 h6 fw-light ms-0 ms-sm-3">4k+ Students joined us, now it's your turn.</p>
						</div>
					</div>
				</div>

				<!-- Right -->
				<div class="col-12 col-lg-6 m-auto">
					<div class="row my-5">
						<div class="col-sm-10 col-xl-8 m-auto">
							<!-- Title -->
							<span class="mb-0 fs-1">👋</span>
							<h1 class="fs-2">Login into eScholar!</h1>
							<p class="lead mb-4">Nice to see you! Please log in with your account.</p>

							<form method="post">
    <h2 style="text-align: center;">Log In</h2>
<table align="center" class="">
<tr><td><br>Email:</td></tr>
<tr></tr>
<tr><td><input type="email" name="email" required style="height:30px;font-size:14pt" size="30"  class="form-control"></td></tr>
<tr><td><br>Password:</td></tr>
<tr><td><input type="password" name="psw" required style="height:30px;font-size:14pt" size="30"  class="form-control"></td></tr>

<tr><td><br><br><div align="center"><button name="done" required  class="form-control btn btn-primary">Log In</button></div><br></td></tr>
</table>
</form>
							<!-- Form END -->

							<!-- Social buttons and divider -->
							<div class="row">
								<!-- Divider with text -->
								<div class="position-relative">
									<hr>
									<p class="small position-absolute top-50 start-50 translate-middle bg-body px-5">Or</p>
								</div>
							</div>

							<!-- Sign up link -->
							<div class="mt-4 text-center">
								<span>Don't have an account? <a href="sign-up.php">Sign Up</a></span>
							</div>
						</div>
					</div> <!-- Row END -->
				</div>
			</div> <!-- Row END -->
		</div>
	</section>
</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

<!-- Bootstrap JS -->
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Template Functions -->
<script src="assets/js/functions.js"></script>

</body>

</html>