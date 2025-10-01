<nav class="navbar sidebar navbar-expand-xl navbar-dark bg-dark">

	<!-- Navbar brand for xl START -->
	<div class="d-flex align-items-center">
		<a class="navbar-brand" href="admin-dashboard.php">
			<img class="navbar-brand-item" src="assets/images/logo-light.svg" alt="">
		</a>
	</div>
	<!-- Navbar brand for xl END -->

	<div class="offcanvas offcanvas-start flex-row custom-scrollbar h-100" data-bs-backdrop="true" tabindex="-1" id="offcanvasSidebar">
		<div class="offcanvas-body sidebar-content d-flex flex-column bg-dark">

			<!-- Sidebar menu START -->
			<ul class="navbar-nav flex-column" id="navbar-sidebar">

				<!-- Menu item 1 -->
				<li class="nav-item"><a href="admin-dashboard.php" class="nav-link active"><i class="bi bi-house fa-fw me-2"></i>Dashboard</a></li>

				<!-- Title -->
				<li class="nav-item ms-2 my-2">Students</li>

				<li class="nav-item"><a href="admin-student-request.php" class="nav-link"><i class="fas fa-user-tie fa-fw me-2"></i>Approved / Active Users</a></li>
				<li class="nav-item"><a href="admin-student-request_pending.php" class="nav-link"><i class="fas fa-user-tie fa-fw me-2"></i>Users Pending Requests</a></li>
				<li class="nav-item"><a href="admin-student-request_rejected.php" class="nav-link"><i class="fas fa-user-tie fa-fw me-2"></i>Users Rejected Requests</a></li>

				<li class="nav-item ms-2 my-2">Scholarships</li>

				<li class="nav-item"><a href="admin-scholarship-list.php" class="nav-link"><i class="bi bi-basket fa-fw me-2"></i>Manage Scholarships</a></li>
				<li class="nav-item"><a href="admin-create-scholarship.php" class="nav-link"><i class="bi bi-basket fa-fw me-2"></i>Add Scholarship</a></li>

				

			</ul>
			<!-- Sidebar menu end -->

			<!-- Sidebar footer START -->
			<div class="px-3 mt-auto pt-3">
				<div class="d-flex align-items-center justify-content-between text-primary-hover">

					<a class="h5 mb-0 text-body" href="index.php" data-bs-toggle="tooltip" data-bs-placement="top" title="Home">
						<i class="bi bi-globe"></i>
					</a>
					<a class="h5 mb-0 text-body" href="sign-in.php" data-bs-toggle="tooltip" data-bs-placement="top" title="Sign out">
						<i class="bi bi-power"></i>
					</a>
				</div>
			</div>
			<!-- Sidebar footer END -->

		</div>
	</div>
</nav>