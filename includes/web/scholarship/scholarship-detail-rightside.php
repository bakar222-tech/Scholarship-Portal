<!-- Video START -->

<!-- Video END -->

<!-- Course info START -->
<div class="card card-body shadow p-4 mb-4">
    <!-- Title -->
    <h4 class="mb-3">Eligibility Criteria</h4>
    <ul class="list-group list-group-borderless">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-globe text-primary"></i>Nationality</span>
            <span><?php echo $data['Nationality']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-book-open text-primary"></i>Previous Degree</span>
            <span><?php echo $data['p_degree']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-clock text-primary"></i>English Test</span>
            <span><?php echo $data['english_test']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-signal text-primary"></i>Recommendation letter</span>
            <span><?php echo $data['rec_letter']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-user-clock text-primary"></i>Deadline</span>
            <span><?php echo $data['due_date']; ?></span>
        </li>


        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-globe text-primary"></i>Age</span>
            <span><?php echo $data['Age']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-book-open text-primary"></i>Passport</span>
            <span><?php echo $data['Passport']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-clock text-primary"></i>Acceptance Letter</span>
            <span><?php echo $data['Acceptance_letter']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-signal text-primary"></i>Offered Stipends Amount (Currency)</span>
            <span><?php echo $data['Currency']; ?></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="h6 fw-light mb-0"><i class="fas fa-fw fa-user-clock text-primary"></i>Other</span>
            <span><?php echo $data['other']; ?></span>
        </li>
    </ul>
</div>
<!-- Course info END -->
