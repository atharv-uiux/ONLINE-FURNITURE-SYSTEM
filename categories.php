<?php
$pageTitle = 'Categories';
require_once 'includes/header.php';
require_once 'includes/functions.php';

$categories = getCategories();
?>

<section class="section-padding" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); padding: 100px 0 60px;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3">All Categories</h1>
        <p class="lead text-white-50">Browse furniture by category</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <?php while ($cat = $categories->fetch_assoc()): 
                $product_count = $conn->query("SELECT COUNT(*) as count FROM products WHERE category_id = {$cat['id']} AND status = 1")->fetch_assoc()['count'];
            ?>
            <div class="col-lg-3 col-md-4 col-6">
                <a href="products.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                    <div class="category-card shadow">
                        <img src="<?php echo $cat['image'] ?: 'https://via.placeholder.com/400x300'; ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                        <div class="category-overlay">
                            <h5 class="category-name"><?php echo htmlspecialchars($cat['name']); ?></h5>
                            <span class="category-count"><?php echo $product_count; ?> Products</span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
