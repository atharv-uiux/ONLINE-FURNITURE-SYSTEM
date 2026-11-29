<?php $pageTitle = 'Home'; require_once 'includes/header.php'; require_once 'includes/functions.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">Transform Your Space With Premium Furniture</h1>
                <p class="hero-subtitle">Discover our curated collection of modern, comfortable, and stylish furniture pieces designed to elevate your home.</p>
                <a href="products.php" class="hero-btn">Shop Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600" alt="Hero Furniture" class="img-fluid rounded-4 shadow-lg" style="max-height: 500px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Browse Categories</h2>
            <p>Find the perfect furniture for every room</p>
        </div>
        <div class="row g-4">
            <?php 
            $categories = getCategories(8);
            while ($cat = $categories->fetch_assoc()): 
            ?>
            <div class="col-lg-3 col-md-4 col-6">
                <a href="products.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                    <div class="category-card">
                        <img src="<?php echo $cat['image'] ?: 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                        <div class="category-overlay">
                            <h5 class="category-name"><?php echo htmlspecialchars($cat['name']); ?></h5>
                            <span class="category-count">Explore Now</span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section-padding" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <p>Handpicked furniture pieces loved by our customers</p>
        </div>
        <div class="row g-4">
            <?php 
            $products = getFeaturedProducts(8);
            while ($product = $products->fetch_assoc()): 
                $price = $product['discount_price'] ? $product['discount_price'] : $product['price'];
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card">
                    <div style="position: relative;">
                        <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                        <?php if ($product['discount_price']): ?>
                        <span class="badge bg-danger" style="position: absolute; top: 10px; left: 10px;">-<?php echo round((1 - $product['discount_price']/$product['price']) * 100); ?>%</span>
                        <?php endif; ?>
                        <?php if ($product['featured']): ?>
                        <span class="badge bg-warning" style="position: absolute; top: 10px; right: 10px;"><i class="fas fa-star"></i> Featured</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <div class="rating mb-2">
                            <?php for($i=1; $i<=5; $i++): ?>
                            <i class="fas fa-star<?php echo $i > $product['rating'] ? '-half-alt' : ''; ?>"></i>
                            <?php endfor; ?>
                            <small class="text-muted">(<?php echo $product['review_count']; ?>)</small>
                        </div>
                        <div class="product-price">
                            <span class="current-price"><?php echo formatPrice($price); ?></span>
                            <?php if ($product['discount_price']): ?>
                            <span class="old-price"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <a href="product-details.php?slug=<?php echo $product['slug']; ?>" class="btn btn-primary w-100 mt-2">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-outline-primary btn-lg px-5">View All Products</a>
        </div>
    </div>
</section>

<!-- Promotions Section -->
<section class="section-padding" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: var(--white);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-4 fw-bold mb-4">Summer Sale!</h2>
                <p class="lead mb-4">Get up to 50% off on selected furniture items. Limited time offer - Don't miss out!</p>
                <div class="d-flex gap-3 mb-4">
                    <div class="text-center px-4 py-3 bg-white text-dark rounded">
                        <h4 class="fw-bold mb-0" id="days">05</h4><small>Days</small>
                    </div>
                    <div class="text-center px-4 py-3 bg-white text-dark rounded">
                        <h4 class="fw-bold mb-0" id="hours">12</h4><small>Hours</small>
                    </div>
                    <div class="text-center px-4 py-3 bg-white text-dark rounded">
                        <h4 class="fw-bold mb-0" id="minutes">45</h4><small>Mins</small>
                    </div>
                    <div class="text-center px-4 py-3 bg-white text-dark rounded">
                        <h4 class="fw-bold mb-0" id="seconds">30</h4><small>Secs</small>
                    </div>
                </div>
                <a href="products.php" class="btn btn-light btn-lg px-5 fw-bold">Shop Sale</a>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600" alt="Sale" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Real reviews from satisfied customers</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="card-text">"Amazing quality furniture! The sofa I ordered exceeded my expectations. Fast delivery and excellent customer service."</p>
                    <div class="d-flex align-items-center mt-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User" class="rounded-circle" width="50" height="50">
                        <div class="ms-3">
                            <h6 class="mb-0">Sarah Johnson</h6>
                            <small class="text-muted">New York</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="card-text">"Best furniture store I've ever shopped at. The website is easy to use, and the products are exactly as described."</p>
                    <div class="d-flex align-items-center mt-3">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="rounded-circle" width="50" height="50">
                        <div class="ms-3">
                            <h6 class="mb-0">Michael Chen</h6>
                            <small class="text-muted">Los Angeles</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="card-text">"Great value for money. The bed frame is sturdy and beautiful. Will definitely be shopping here again!"</p>
                    <div class="d-flex align-items-center mt-3">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="User" class="rounded-circle" width="50" height="50">
                        <div class="ms-3">
                            <h6 class="mb-0">Emily Davis</h6>
                            <small class="text-muted">Chicago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section-padding" style="background: var(--white);">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-lg-3 col-md-6">
                <div class="p-4">
                    <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                    <h5>Free Shipping</h5>
                    <p class="text-muted mb-0">On orders over $500</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="p-4">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5>Secure Payment</h5>
                    <p class="text-muted mb-0">100% secure checkout</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="p-4">
                    <i class="fas fa-undo fa-3x text-primary mb-3"></i>
                    <h5>Easy Returns</h5>
                    <p class="text-muted mb-0">30-day return policy</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="p-4">
                    <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                    <h5>24/7 Support</h5>
                    <p class="text-muted mb-0">Dedicated support team</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function updateCountdown() {
    const end = new Date();
    end.setDate(end.getDate() + 5);
    const now = new Date();
    const diff = end - now;
    document.getElementById('days').textContent = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
    document.getElementById('hours').textContent = String(Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
    document.getElementById('minutes').textContent = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
    document.getElementById('seconds').textContent = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
}
setInterval(updateCountdown, 1000);
updateCountdown();
</script>

<?php require_once 'includes/footer.php'; ?>
