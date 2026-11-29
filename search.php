<?php
$pageTitle = 'Search';
require_once 'includes/header.php';
require_once 'includes/functions.php';

$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$results = null;

if ($query) {
    $results = getProducts(['search' => $query]);
}
?>

<section class="section-padding" style="padding-top: 120px; background: var(--light); min-height: 80vh;">
    <div class="container">
        <h1 class="fw-bold mb-4">Search Products</h1>
        
        <form method="GET" action="" class="mb-5">
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Search for furniture..." value="<?php echo htmlspecialchars($query); ?>">
                <button class="btn btn-primary px-5" type="submit">Search</button>
            </div>
        </form>
        
        <?php if ($query): ?>
            <?php if ($results && $results->num_rows > 0): ?>
            <p class="text-muted mb-4">Found <?php echo $results->num_rows; ?> results for "<?php echo htmlspecialchars($query); ?>"</p>
            <div class="row g-4">
                <?php while ($product = $results->fetch_assoc()): 
                    $price = $product['discount_price'] ? $product['discount_price'] : $product['price'];
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card">
                        <div style="position: relative;">
                            <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                            <?php if ($product['discount_price']): ?>
                            <span class="badge bg-danger" style="position: absolute; top: 10px; left: 10px;">-<?php echo round((1 - $product['discount_price']/$product['price']) * 100); ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <span class="product-category"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
                            <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <div class="rating mb-2">
                                <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star<?php echo $i > $product['rating'] ? '-half-alt' : ''; ?>"></i>
                                <?php endfor; ?>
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
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-4"></i>
                <h3>No results found</h3>
                <p class="text-muted">Try searching with different keywords or browse our categories</p>
                <div class="mt-4">
                    <a href="products.php" class="btn btn-primary me-2">Browse All Products</a>
                    <a href="categories.php" class="btn btn-outline-primary">View Categories</a>
                </div>
            </div>
            <?php endif; ?>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-4"></i>
            <h3>Start Your Search</h3>
            <p class="text-muted">Enter keywords above to find the perfect furniture</p>
            <div class="row g-3 mt-4 justify-content-center">
                <div class="col-auto">
                    <a href="products.php?search=sofa" class="btn btn-outline-secondary">Sofa</a>
                </div>
                <div class="col-auto">
                    <a href="products.php?search=bed" class="btn btn-outline-secondary">Bed</a>
                </div>
                <div class="col-auto">
                    <a href="products.php?search=table" class="btn btn-outline-secondary">Table</a>
                </div>
                <div class="col-auto">
                    <a href="products.php?search=chair" class="btn btn-outline-secondary">Chair</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
