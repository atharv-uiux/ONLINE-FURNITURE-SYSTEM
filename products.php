<?php
$pageTitle = 'Products';
require_once 'includes/header.php';
require_once 'includes/functions.php';

$filters = [];
$category_filter = '';

if (!empty($_GET['category'])) {
    $filters['category'] = (int)$_GET['category'];
    $cat_info = getCategoryBySlug($_GET['category']);
    if (!$cat_info) {
        $cat_info = $conn->query("SELECT * FROM categories WHERE id = {$filters['category']} LIMIT 1")->fetch_assoc();
    }
}

if (!empty($_GET['min_price'])) $filters['min_price'] = (float)$_GET['min_price'];
if (!empty($_GET['max_price'])) $filters['max_price'] = (float)$_GET['max_price'];
if (!empty($_GET['search'])) $filters['search'] = $_GET['search'];

$products = getProducts($filters);
$categories = getCategories();

$min_price_db = $conn->query("SELECT MIN(COALESCE(discount_price, price)) as min FROM products WHERE status = 1")->fetch_assoc()['min'] ?: 0;
$max_price_db = $conn->query("SELECT MAX(price) as max FROM products WHERE status = 1")->fetch_assoc()['max'] ?: 5000;
?>

<section class="section-padding" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); padding: 100px 0 60px;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3">
            <?php echo !empty($cat_info) ? htmlspecialchars($cat_info['name']) : 'All Products'; ?>
        </h1>
        <p class="lead text-white-50">Find the perfect furniture for your space</p>
    </div>
</section>

<section class="section-padding" style="background: var(--light);">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px; z-index: 100;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fas fa-filter me-2"></i>Filters</h5>
                        
                        <form method="GET" action="">
                            <?php if (!empty($_GET['category'])): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($_GET['category']); ?>">
                            <?php endif; ?>
                            <?php if (!empty($_GET['search'])): ?>
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search']); ?>">
                            <?php endif; ?>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Categories</label>
                                <div class="list-group list-group-flush">
                                    <a href="products.php<?php echo !empty($_GET['search']) ? '?search='.urlencode($_GET['search']) : ''; ?>" 
                                       class="list-group-item list-group-item-action <?php echo empty($_GET['category']) ? 'active' : ''; ?>">
                                        All Categories
                                    </a>
                                    <?php 
                                    $categories->data_seek(0);
                                    while ($cat = $categories->fetch_assoc()): 
                                    ?>
                                    <a href="?category=<?php echo $cat['id']; ?><?php echo !empty($_GET['search']) ? '&search='.urlencode($_GET['search']) : ''; ?>" 
                                       class="list-group-item list-group-item-action <?php echo (!empty($_GET['category']) && $_GET['category'] == $cat['id']) ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Price Range</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control" placeholder="Min" 
                                               value="<?php echo $_GET['min_price'] ?? ''; ?>" min="<?php echo $min_price_db; ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control" placeholder="Max" 
                                               value="<?php echo $_GET['max_price'] ?? ''; ?>" max="<?php echo $max_price_db; ?>">
                                    </div>
                                </div>
                                <small class="text-muted">Range: <?php echo formatPrice($min_price_db); ?> - <?php echo formatPrice($max_price_db); ?></small>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Clear Filters</a>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <?php if (!empty($_GET['search'])): ?>
                <div class="alert alert-info mb-4">
                    <i class="fas fa-search me-2"></i> Search results for: <strong><?php echo htmlspecialchars($_GET['search']); ?></strong>
                </div>
                <?php endif; ?>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="text-muted mb-0">Showing <?php echo $products->num_rows; ?> products</p>
                    <select class="form-select w-auto" onchange="window.location.href=this.value ? '?sort='+this.value : 'products.php'">
                        <option value="">Sort By</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="newest">Newest First</option>
                    </select>
                </div>
                
                <div class="row g-4">
                    <?php if ($products->num_rows > 0): ?>
                        <?php while ($product = $products->fetch_assoc()): 
                            $price = $product['discount_price'] ? $product['discount_price'] : $product['price'];
                        ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="product-card">
                                <div style="position: relative;">
                                    <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                                    <?php if ($product['discount_price']): ?>
                                    <span class="badge bg-danger" style="position: absolute; top: 10px; left: 10px;">-<?php echo round((1 - $product['discount_price']/$product['price']) * 100); ?>%</span>
                                    <?php endif; ?>
                                    <?php if ($product['featured']): ?>
                                    <span class="badge bg-warning" style="position: absolute; top: 10px; right: 10px;"><i class="fas fa-star"></i></span>
                                    <?php endif; ?>
                                    <div class="position-absolute bottom-0 start-0 end-0 p-3 bg-gradient-dark" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); opacity: 0; transition: all 0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0">
                                        <a href="product-details.php?slug=<?php echo $product['slug']; ?>" class="btn btn-light w-100 btn-sm">Quick View</a>
                                    </div>
                                </div>
                                <div class="product-body">
                                    <span class="product-category"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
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
                                    <form method="POST" action="cart.php" class="mt-2">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" name="add_to_cart" class="btn btn-primary w-100"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-search fa-4x text-muted mb-3"></i>
                            <h4>No products found</h4>
                            <p class="text-muted">Try adjusting your filters or search criteria</p>
                            <a href="products.php" class="btn btn-primary mt-3">View All Products</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
