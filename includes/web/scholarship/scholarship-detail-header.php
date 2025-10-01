<section class="bg-light py-0 py-sm-5">
    <div class="container">
        <div class="row py-5">
            <div class="col-lg-8">
                <!-- Badge -->
                <h6 class="mb-3 font-base bg-primary text-white py-2 px-4 rounded-2 d-inline-block"><?php echo $data['category']; ?></h6>
                <!-- Title -->
                <h1><?php echo $data['name']; ?></h1>
                <!-- Content -->
                <ul class="list-inline mb-0">
                    <li class="list-inline-item h6 me-3 mb-1 mb-sm-0"><i class="fas fa-user-graduate text-orange me-2"></i><?php echo $data['Department']; ?></li>
                    <li class="list-inline-item h6 me-3 mb-1 mb-sm-0"><i class="bi bi-patch-exclamation-fill text-danger me-2"></i>Last Date <?php echo $data['due_date']; ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>