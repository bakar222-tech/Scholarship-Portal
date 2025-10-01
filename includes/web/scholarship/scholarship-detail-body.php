<div class="card shadow rounded-2 p-0">
    <!-- Tabs START -->
    <div class="card-header border-bottom px-4 ">
        <h5 class="mt-2">Scholarship Description</h5>
    </div>
    <!-- Tabs END -->

    <!-- Tab contents START -->
    <div class="card-body p-4">
        <div class="tab-content pt-2" id="course-pills-tabContent">

            <!-- Content START -->
            <div class="tab-pane fade show active" id="course-pills-1" role="tabpanel" aria-labelledby="course-pills-tab-1">
                <!-- Course detail START -->
                <p class="mb-3">University: <strong> <?php echo $data['University']; ?></strong></p>
                <p class="mb-3">Courses: <strong> <?php echo $data['Courses']; ?></strong></p>
                <p class="mb-3">Expertise: <strong> <?php echo $data['Expertise']; ?></strong></p>
                <p class="mb-3">Interests: <strong> <?php echo $data['Interests']; ?></strong></p>
                <p class="mb-3">Email: <strong> <?php echo $data['email']; ?></strong></p>


                <?php
                if (isset($_SESSION["uid1"])) {
                    ?>
                    <a class="form-control btn btn-primary" href="mailto:osp@email.com">Apply For Scholarship</a>
                    <?php
                }
                ?>

                
                <!-- Course detail END -->

            </div>
            <!-- Content END -->
        </div>
    </div>
    <!-- Tab contents END -->
</div>