<header class="navbar-light navbar-sticky header-static">
	<!-- Logo Nav START -->
	<nav class="navbar navbar-expand-xl">
		<div class="container-fluid px-3 px-xl-5">
			<!-- Logo START -->
			<a class="navbar-brand" href="index.php">
				<img class="light-mode-item navbar-brand-item" src="assets/images/logo.svg" alt="logo">
				<img class="dark-mode-item navbar-brand-item" src="assets/images/logo-light.svg" alt="logo">
			</a>
			<!-- Logo END -->

			<!-- Responsive navbar toggler -->
			<button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-animation">
					<span></span>
					<span></span>
					<span></span>
				</span>
			</button>

			<!-- Main navbar START -->
			<div class="navbar-collapse w-100 collapse" id="navbarCollapse">


				<!-- Nav Main menu START -->
				<ul class="navbar-nav navbar-nav-scroll me-auto">
					<li class="nav-item dropdown">
						<a class="nav-link" href="index.php" aria-expanded="false">Home</a>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link" href="filter-scholarship.php" aria-expanded="false">Filter Scholorships</a>
					</li>


					<li class="nav-item dropdown">
						<a class="nav-link" href="about.php" aria-expanded="false">About Us</a>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link" href="contact-us.php" aria-expanded="false">Contact Us</a>
					</li>
					<?php
					if (isset($user_id)) {
						
					}else{
					?>
					<li class="nav-item dropdown" style="background-color: red;color: white;border-radius: 10px;">
						<a class="nav-link" href="sign-in.php" aria-expanded="false" style="color:white">Login</a>
					</li>
					<li class="nav-item dropdown" style="background-color: green;color: white;border-radius: 10px;">
						<a class="nav-link" href="sign-up.php" aria-expanded="false" style="color:white">Register</a>
					</li>
					<?php
					}
					?>


					<!-- <li class="nav-item dropdown">
						<a class="nav-link" href="faq.php" aria-expanded="false">FAQs</a>
					</li> -->

					<!-- <li class="nav-item dropdown">
						<a class="nav-link" href="admin-dashboard.php" aria-expanded="false">Admin</a>
					</li> -->
				</ul>
				<!-- Nav Main menu END -->
			</div>
			<!-- Main navbar END -->

			<!-- Profile START -->
			<?php
			if(isset($user_id)){
			?>
			<div class="dropdown ms-1 ms-lg-0">
				<a class="avatar avatar-sm p-0" href="" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
					<img class="avatar-img rounded-circle" src="<?php echo "profiles/".$data4['image']; ?>" alt="avatar">
				</a>
				<ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
					<!-- Profile info -->
					<li class="px-3">
						<div class="d-flex align-items-center">
							<!-- Avatar -->
							<div class="avatar me-3">
								<img class="avatar-img rounded-circle shadow" src="<?php echo "profiles/".$data4['image']; ?>" alt="avatar">
							</div>
							<div>
								<a class="h6" href="javascript:void()"><?php echo $data4['f_name']; ?> <?php echo $data4['l_name']; ?></a>
								
							</div>
						</div>
						<hr>
					</li>
					<!-- Links -->
					<li><a class="dropdown-item bg-danger-soft-hover" href="logout.php"><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
					<li>
						<hr class="dropdown-divider">
					</li>
					<!-- Dark mode switch START -->
					<li>
						<div class="modeswitch-wrap" id="darkModeSwitch">
							<div class="modeswitch-item">
								<div class="modeswitch-icon"></div>
							</div>
							<span>Dark mode</span>
						</div>
					</li>
					<!-- Dark mode switch END -->
				</ul>
			</div>
			<?php
			}
			?>
			<!-- Profile START -->
		</div>
	</nav>
	<!-- Logo Nav END -->
</header>