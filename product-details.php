<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

$slug = $_GET['slug'] ?? '';
$product = getProductBySlug($slug);

if (!$product) {
    redirect('products.php');
}

$pageTitle = $product['name'];
$price = $product['discount_price'] ? $product['discount_price'] : $product['price'];
$discount_percent = $product['discount_price'] ? round((1 - $product['discount_price']/$product['price']) * 100) : 0;
$related = getRelatedProducts($product['category_id'], $product['id'], 4);
$gallery = !empty($product['gallery_images']) ? explode(',', $product['gallery_images']) : [];
?>

<section class="section-padding" style="padding-top: 120px; background: var(--light);">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <?php if ($product['category_name']): ?>
                <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>
        
        <div class="row g-5">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="position-relative">
                        <img id="mainImage" src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/600x500'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="card-img-top" style="height: 500px; object-fit: cover;">
                        <?php if ($discount_percent > 0): ?>
                        <span class="badge bg-danger position-absolute" style="top: 20px; left: 20px; font-size: 1rem; padding: 10px 20px;">-<?php echo $discount_percent; ?>%</span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($gallery)): ?>
                    <div class="card-body d-flex gap-2 overflow-auto">
                        <img src="<?php echo $product['main_image']; ?>" onclick="changeImage(this.src)" class="rounded" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer; border: 2px solid var(--primary);">
                        <?php foreach ($gallery as $img): ?>
                        <img src="<?php echo trim($img); ?>" onclick="changeImage(this.src)" class="rounded" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-3"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
                        <h1 class="h2 fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="rating fs-5 me-3">
                                <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star<?php echo $i > $product['rating'] ? '-half-alt' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="text-muted"><?php echo $product['review_count']; ?> reviews</span>
                            <span class="mx-3">|</span>
                            <span class="text-success"><i class="fas fa-check-circle"></i> In Stock (<?php echo $product['quantity']; ?>)</span>
                        </div>
                        
                        <div class="d-flex align-items-baseline gap-3 mb-4">
                            <span class="display-5 fw-bold text-primary"><?php echo formatPrice($price); ?></span>
                            <?php if ($product['discount_price']): ?>
                            <span class="h4 text-muted text-decoration-line-through"><?php echo formatPrice($product['price']); ?></span>
                            <span class="badge bg-success">You save <?php echo formatPrice($product['price'] - $product['discount_price']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <p class="lead text-muted mb-4"><?php echo htmlspecialchars($product['short_description']); ?></p>
                        
                        <form method="POST" action="cart.php" class="mb-4">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Quantity</label>
                                    <div class="input-group">
                                        <button type="button" class="btn btn-outline-secondary" onclick="updateQty(-1)">-</button>
                                        <input type="number" name="quantity" id="quantity" class="form-control text-center" value="1" min="1" max="<?php echo $product['quantity']; ?>" readonly>
                                        <button type="button" class="btn btn-outline-secondary" onclick="updateQty(1)">+</button>
                                    </div>
                                </div>
                                <div class="col-md-8 d-flex align-items-end">
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg w-100 me-2">
                                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                    </button>
                                    <a href="checkout.php?buy_now=<?php echo $product['id']; ?>" class="btn btn-success btn-lg flex-shrink-0">
                                        Buy Now
                                    </a>
                                </div>
                            </div>
                        </form>
                        
                        <div class="d-flex gap-3 mb-4">
                            <button class="btn btn-outline-secondary" onclick="alert('Added to wishlist!')"><i class="far fa-heart"></i> Add to Wishlist</button>
                            <button class="btn btn-outline-secondary" onclick="shareProduct()"><i class="fas fa-share-alt"></i> Share</button>
                        </div>
                        
                        <hr>
                        
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                                <p class="mb-0 small">Free Shipping</p>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                                <p class="mb-0 small"><?php echo $product['warranty'] ?: '1 Year'; ?> Warranty</p>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-undo fa-2x text-primary mb-2"></i>
                                <p class="mb-0 small">30-Day Returns</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Details Tabs -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#description">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#specifications">Specifications</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#reviews">Reviews</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="description">
                                <h4>Product Description</h4>
                                <p class="lead"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                            </div>
                            <div class="tab-pane fade" id="specifications">
                                <h4>Technical Specifications</h4>
                                <table class="table table-bordered">
                                    <tr><th>Material</th><td><?php echo htmlspecialchars($product['material'] ?: 'N/A'); ?></td></tr>
                                    <tr><th>Dimensions</th><td><?php echo htmlspecialchars($product['dimensions'] ?: 'N/A'); ?></td></tr>
                                    <tr><th>Color</th><td><?php echo htmlspecialchars($product['color'] ?: 'N/A'); ?></td></tr>
                                    <tr><th>Weight</th><td><?php echo htmlspecialchars($product['weight'] ?: 'N/A'); ?></td></tr>
                                    <tr><th>Warranty</th><td><?php echo htmlspecialchars($product['warranty'] ?: '1 Year'); ?></td></tr>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="reviews">
                                <h4>Customer Reviews</h4>
                                <p class="text-muted">Reviews coming soon...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if ($related->num_rows > 0): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Related Products</h3>
                <div class="row g-4">
                    <?php while ($rel = $related->fetch_assoc()): 
                        $rel_price = $rel['discount_price'] ? $rel['discount_price'] : $rel['price'];
                    ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="product-card">
                            <img src="<?php echo $rel['main_image'] ?: 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>" class="product-img">
                            <div class="product-body">
                                <h5 class="product-title"><?php echo htmlspecialchars($rel['name']); ?></h5>
                                <div class="product-price">
                                    <span class="current-price"><?php echo formatPrice($rel_price); ?></span>
                                </div>
                                <a href="product-details.php?slug=<?php echo $rel['slug']; ?>" class="btn btn-primary w-100 mt-2">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
function updateQty(change) {
    const qty = document.getElementById('quantity');
    let val = parseInt(qty.value) + change;
    const max = parseInt(qty.max);
    if (val >= 1 && val <= max) qty.value = val;
}
function shareProduct() {
    if (navigator.share) {
        navigator.share({ title: '<?php echo addslashes($product['name']); ?>', url: window.location.href });
    } else {
        prompt('Copy this link:', window.location.href);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
