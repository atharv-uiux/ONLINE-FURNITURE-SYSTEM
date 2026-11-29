<?php
$pageTitle = 'Store Locations';
require_once 'includes/header.php';
require_once 'includes/functions.php';

$stores = getStores();
?>

<section class="section-padding" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); padding: 100px 0 60px;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Our Stores</h1>
        <p class="lead text-white-50">Visit our showrooms to experience our furniture in person</p>
    </div>
</section>

<section class="section-padding" style="background: var(--light);">
    <div class="container">
        <div class="row g-4">
            <?php while ($store = $stores->fetch_assoc()): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div style="height: 200px; overflow: hidden;">
                        <iframe 
                            width="100%" 
                            height="100%" 
                            style="border:0; filter: grayscale(0.2);" 
                            loading="lazy" 
                            allowfullscreen 
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387193.30591910525!2d<?php echo $store['longitude']; ?>!3d<?php echo $store['latitude']; ?>!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjEiTiA3NMKwMDAnMDAuMCJX!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus">
                        </iframe>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($store['name']); ?></h4>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <?php echo nl2br(htmlspecialchars($store['address'])); ?><br>
                            <?php echo htmlspecialchars($store['city']); ?>, <?php echo htmlspecialchars($store['state']); ?> <?php echo htmlspecialchars($store['pincode']); ?>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <?php echo htmlspecialchars($store['phone']); ?>
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <?php echo htmlspecialchars($store['email']); ?>
                        </p>
                        <p class="text-muted mb-3">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <?php echo htmlspecialchars($store['working_hours']); ?>
                        </p>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo $store['latitude']; ?>,<?php echo $store['longitude']; ?>" target="_blank" class="btn btn-primary w-100">
                            <i class="fas fa-directions me-2"></i>Get Directions
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Contact CTA -->
        <div class="card border-0 shadow mt-5 bg-primary text-white">
            <div class="card-body p-5 text-center">
                <h3 class="fw-bold mb-3">Can't Visit Our Stores?</h3>
                <p class="lead mb-4">We offer free virtual consultations and can help you choose the perfect furniture from the comfort of your home.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="tel:+15551234567" class="btn btn-light btn-lg">
                        <i class="fas fa-phone me-2"></i>Call Us
                    </a>
                    <button class="btn btn-outline-light btn-lg" onclick="alert('Video consultation feature coming soon!')">
                        <i class="fas fa-video me-2"></i>Book Virtual Tour
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
