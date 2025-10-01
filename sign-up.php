<?php
include("header.php");

if(isset($_POST['submit']))
{
$f_name=$_POST['f_name'];
$l_name=$_POST['l_name'];
$email=$_POST['email'];
$contact=$_POST['contact'];
$gender=$_POST['gender'];
$dob=$_POST['dob'];
$account_type=$_POST['account_type'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];
$status="Pending";
$filename=$_FILES["uploadimg"]["name"];
$tempname=$_FILES["uploadimg"]["tmp_name"];
$folder="profiles/".$filename;
move_uploaded_file($tempname,$folder);
$query1="SELECT * FROM `users` WHERE `email`='$email'";
$run1=mysqli_query($con,$query1);
$row1=mysqli_num_rows($run1);
if($row1<1)
  {
    if($password==$cpassword)
{
  
  $query="INSERT INTO `users`(`f_name`, `l_name`, `email`, `contact`, `gender`, `image`, `dob`, `account_type`, `password`, `status`) VALUES ('$f_name','$l_name','$email','$contact','$gender','$filename','$dob','$account_type','$password','$status')";
  $run=mysqli_query($con,$query);
  if(isset($run)){
    echo "<script>alert('Successfully registered! You will be able to login after admin approval.')</script>";
    echo "<script>window.open('sign-in.php','self')</script>";
    exit();
  }
  else{
    echo "<script>alert('unknown error!')</script>";
    echo "<script>window.open('sign-in.php','self')</script>";
    exit();
  }
}
else
{
  echo "<script>alert('Password and Confirm Password does not match!')</script>";
}

  }
else
{
  echo "<script>alert('User Id already Exist! Change Username')</script>";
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
							<h2 class="fw-bold">Sign up for your account!</h2>
							<p class="mb-0 h6 fw-light">Let's learn something new today!</p>
						</div>
						<!-- SVG Image -->
						<img src="assets/images/element/02.svg" class="mt-5" alt="">
						<!-- Info -->
						<div class="d-sm-flex mt-5 align-items-center justify-content-center">
							
							<!-- Sign up link -->
							<div class="mt-4 text-center">
								<span>Already have an account?<a href="sign-in.php"> Sign In</a></span>
							</div>
						</div>
					</div>
				</div>

				<!-- Right -->
				<div class="col-12 col-lg-6 m-auto">
					<div class="row">
						<div class="col-sm-8 col-xl-8 m-auto">

						
							<form method="post" enctype="multipart/form-data">
<div class="alert alert-dark" align="center">
	<div class="text-center">
							<h2 class="fw-bold">Fill Registraion Form</h2>
							<br>
						</div>
<table class="">
<tr><th>First Name:*</th>
<td><input type="text" name="f_name" class="form-control" required></td></tr>
<th>Last Name:*</th>
<td><input type="text" name="l_name" class="form-control" required></td></tr>
<tr><th>Username/Email:*</th>
<td><input type="email" name="email" class="form-control" placeholder="name@gmail.com" required></td></tr>
<tr><th>Contact no:</th>
<td><input type="tel" name="contact" class="form-control"></td></tr>
<tr><th>Gender*</th><td><select name="gender" title="gender" required="" class="form-control">
  <option value="">-- Select Gender --</option>
  <option value="Male">Male</option>
    <option value="Female">Female</option>
</select></td></tr>
<tr><th>Picture:</th>
<td><input type="file" name="uploadimg" value="Chosse File" class="form-control"></td></tr>
<th>Date of Birth:*</th>
<td><input type="date" data-date-inline-picker="true" name="dob" class="form-control" required></tr>
<tr><th>Account Type</th>
<td><input type="text" name="account_type" readonly class="form-control" value="User"></td></tr>

<tr><th>Password:*</th>
<td><input type="password" name="password" class="form-control" required></td></tr>
<th>Confirm Password:*</th>
<td><input type="password" name="cpassword" class="form-control" required></td></tr>
<tr><td></td>
<td><br><div ><button type="submit" name="submit" class="btn btn-primary">Register</button></div><br><br></td></tr>
</table>
</div>
</form>
							<!-- Form END -->

							<!-- Social buttons -->
							

							
						</div>
					</div>
				</div>
			</div>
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