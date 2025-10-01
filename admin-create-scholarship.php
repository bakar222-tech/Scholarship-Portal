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


if(isset($_POST['submit']))
{
$name=$_POST['name'];
$category=$_POST['category'];
$University=$_POST['University'];
$Department=$_POST['Department'];
$Courses=$_POST['Courses'];
$Expertise=$_POST['Expertise'];
$Interests=$_POST['Interests'];
$email=$_POST['email'];
$Age=$_POST['Age'];
$Nationality=$_POST['Nationality'];
$p_degree=$_POST['p_degree'];
$english_test=$_POST['english_test'];
$rec_letter=$_POST['rec_letter'];
$Passport=$_POST['Passport'];
$Acceptance_letter=$_POST['Acceptance_letter'];
$Currency=$_POST['Currency'];
$due_date=$_POST['due_date'];
$other=$_POST['other'];

$query="INSERT INTO `scholarships`(`name`, `category`, `University`, `Department`, `Courses`, `Expertise`, `Interests`, `email`, `Age`, `Nationality`, `p_degree`, `english_test`, `rec_letter`, `Passport`, `Acceptance_letter`, `Currency`, `due_date`, `other`) VALUES ('$name','$category','$University','$Department','$Courses','$Expertise','$Interests','$email','$Age','$Nationality','$p_degree','$english_test','$rec_letter','$Passport','$Acceptance_letter','$Currency','$due_date','$other')";
  $run=mysqli_query($con,$query);
  if(isset($run)){
    echo "<script>alert('Successfully Added!')</script>";
    echo "<script>window.open('admin-scholarship-list.php','self')</script>";
    exit();
  }
  else{
    echo "<script>alert('unknown error!')</script>";
    echo "<script>window.open('admin-scholarship-list.php','self')</script>";
    exit();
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

            <?php include './includes/admin/top-navbar.php'; ?>

            <section class="py-0 bg-blue h-100px align-items-center d-flex h-200px rounded-0" style="background:url(assets/images/pattern/04.png) no-repeat center center; background-size:cover;">
                <!-- Main banner background image -->
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <!-- Title -->
                            <h1 class="text-white">Create A New Scholarship</h1>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Page main content START -->
            <div class="page-content-wrapper border">

                <!-- Main card START -->
                <div class="card bg-transparent border">

                    <!-- Card body START -->
                    <div class="card-body">
                        <!-- Instructor request table START -->
                        <form method="post" enctype="multipart/form-data">
<div class="alert">
  <h2><span class="badge badge-danger">Add Scholarship</span></h2>
<table class="table table-striped">
<tr><td>Scholarship Name:*</td>
<td><input type="text" name="name" class="form-control" required></td>
<td>Scholarship Category*</td><td><select name="category" title="category" required="" class="form-control">
  <option value="">-- Select Category --</option>
  <option value="University Based Scholarship">University Based Scholarship</option>
    <option value="Country Based Scholarship">Country Based Scholarship</option>
    <option value="Funded Govt Project Lab Based Scholarship">Funded Govt Project Lab Based Scholarship</option>
    <option value="Professors Based Scholarships">Professors Based Scholarships</option>
</select></td></tr>
<tr><td>University:*</td>
<td><input type="text" name="University" class="form-control" required></td><td>Department:*</td>
<td><input type="text" name="Department" class="form-control" required></td></tr>
<tr><td>Courses:*</td>
<td><input type="text" name="Courses" class="form-control" required></td>
<td>Area of Expertise:*</td>
<td><input type="text" name="Expertise" class="form-control" required></td></tr>
<tr><td>Professional Interests:*</td>
<td><input type="text" name="Interests" class="form-control" required></td>
<td>Email:*</td>
<td><input type="email" name="email" class="form-control" required></td></tr>
<tr><td>Age:</td>
<td><input type="number" name="Age" class="form-control"></td>
<td>Nationality:</td>
<td><input type="text" name="Nationality" class="form-control"></td></tr>
<tr><td>Previous Degree:</td>
<td><input type="text" name="p_degree" class="form-control"></td>
<td>English Proficiency Tests*</td><td><select name="english_test" title="english_test" required="" class="form-control">
  <option value="">-- Select--</option>
  <option value="IELETS">IELETS</option>
    <option value="TOEFL">TOEFL</option>
    <option value="Not Preferred">Not Preferred</option>
</select></td></tr>
<tr><td>University/Professors recommendation letter*</td><td><select name="rec_letter" title="rec_letter" required="" class="form-control">
  <option value="">-- Select--</option>
  <option value="Required">Required</option>
    <option value="Not Preferred">Not Preferred</option>
</select></td>
<td>Valid Passport*</td><td><select name="Passport" title="Passport" required="" class="form-control">
  <option value="">-- Select--</option>
  <option value="Required">Required</option>
    <option value="Not Preferred">Not Preferred</option>
</select></td></tr>
<tr><td>Hosted Country Professors Acceptance Letter*</td><td><select name="Acceptance_letter" title="Acceptance_letter" required="" class="form-control">
  <option value="">-- Select--</option>
  <option value="Required">Required</option>
    <option value="Not Preferred">Not Preferred</option>
</select></td>
<td>Offered Stipends Amount (Currency):</td>
<td><input type="text" name="Currency" class="form-control"></td></tr>
<tr><td>Due Date:</td>
<td><input type="date" name="due_date" class="form-control"></td>
<td>Other Requirement*</td><td><textarea name="other" class="form-control">All records of previous qualification, jobs, research publications and projects</textarea></td></tr>

<tr><td></td>
<td><br><div ><button type="submit" name="submit" class="btn btn-primary">Submit</button></div><br><br></td></tr>
</table>
</div>
</form>
                        <!-- Instructor request table END -->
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
    <script src="assets/vendor/choices/js/choices.min.js"></script>
    <script src="assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js"></script>

    <!-- Template Functions -->
    <script src="assets/js/functions.js"></script>

</body>

</html>