<?php
$pageTitle = 'Manage Products';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';
$error = '';

// Delete product
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("UPDATE products SET status = 0 WHERE id = $id");
    $success = 'Product deleted successfully';
}

// Add/Edit product
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'category_id' => (int)$_POST['category_id'],
        'name' => sanitize($_POST['name']),
        'slug' => generateSlug($_POST['name']),
        'description' => sanitize($_POST['description']),
        'short_description' => sanitize($_POST['short_description']),
        'price' => (float)$_POST['price'],
        'discount_price' => !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null,
        'quantity' => (int)$_POST['quantity'],
        'material' => sanitize($_POST['material']),
        'dimensions' => sanitize($_POST['dimensions']),
        'color' => sanitize($_POST['color']),
        'weight' => sanitize($_POST['weight']),
        'warranty' => sanitize($_POST['warranty']),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'id' => isset($_POST['id']) ? (int)$_POST['id'] : 0
    ];
    
    // Handle main image
    $main_image = '';
    if (!empty($_FILES['main_image']['name'])) {
        $target = '../uploads/products/' . time() . '_' . basename($_FILES['main_image']['name']);
        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
            $main_image = str_replace('../', '', $target);
        }
    }
    
    if ($data['id']) {
        $img_sql = $main_image ? ", main_image = '$main_image'" : '';
        $sql = "UPDATE products SET 
                category_id={$data['category_id']}, name='{$data['name']}', slug='{$data['slug']}',
                description='{$data['description']}', short_description='{$data['short_description']}',
                price={$data['price']}, discount_price=" . ($data['discount_price'] ?: 'NULL') . ",
                quantity={$data['quantity']}, material='{$data['material']}', dimensions='{$data['dimensions']}',
                color='{$data['color']}', weight='{$data['weight']}', warranty='{$data['warranty']}',
                featured={$data['featured']}$img_sql WHERE id={$data['id']}";
    } else {
        $sql = "INSERT INTO products (category_id, name, slug, description, short_description, price, discount_price, 
                quantity, material, dimensions, color, weight, warranty, main_image, featured) 
                VALUES ({$data['category_id']}, '{$data['name']}', '{$data['slug']}', '{$data['description']}', 
                '{$data['short_description']}', {$data['price']}, " . ($data['discount_price'] ?: 'NULL') . ",
                {$data['quantity']}, '{$data['material']}', '{$data['dimensions']}', '{$data['color']}', 
                '{$data['weight']}', '{$data['warranty']}', '$main_image', {$data['featured']})";
    }
    
    if ($conn->query($sql)) {
        $success = $data['id'] ? 'Product updated' : 'Product added';
    } else {
        $error = 'Error: ' . $conn->error;
    }
}

$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_product = getProductById((int)$_GET['edit']);
}

$products = getProducts([], 100);
$categories = getCategories();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Products</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">
        <i class="fas fa-plus me-2"></i>Add Product
    </button>
</div>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($prod = $products->fetch_assoc()): 
                    $price = $prod['discount_price'] ? $prod['discount_price'] : $prod['price'];
                ?>
                <tr>
                    <td>
                        <?php if ($prod['main_image']): ?>
                            <?php $img_src = (strpos($prod['main_image'], 'http') === 0) ? $prod['main_image'] : '../' . $prod['main_image']; ?>
                            <img src="<?php echo $img_src; ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/60x60?text=No+Image" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold"><?php echo htmlspecialchars($prod['name']); ?></td>
                    <td><?php echo htmlspecialchars($prod['category_name'] ?? 'N/A'); ?></td>
                    <td><?php echo formatPrice($price); ?></td>
                    <td><?php echo $prod['quantity']; ?></td>
                    <td><?php echo $prod['featured'] ? '<span class="badge bg-warning">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?></td>
                    <td>
                        <a href="?edit=<?php echo $prod['id']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?php echo $prod['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><?php echo $edit_product ? 'Edit' : 'Add'; ?> Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $edit_product['id'] ?? ''; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $edit_product['name'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php 
                                $categories->data_seek(0);
                                while ($cat = $categories->fetch_assoc()): 
                                ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_product['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo $cat['name']; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price *</label>
                            <input type="number" name="price" step="0.01" class="form-control" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Discount Price</label>
                            <input type="number" name="discount_price" step="0.01" class="form-control" value="<?php echo $edit_product['discount_price'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Quantity *</label>
                            <input type="number" name="quantity" class="form-control" value="<?php echo $edit_product['quantity'] ?? '10'; ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Short Description</label>
                            <input type="text" name="short_description" class="form-control" value="<?php echo $edit_product['short_description'] ?? ''; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Full Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $edit_product['description'] ?? ''; ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Material</label>
                            <input type="text" name="material" class="form-control" value="<?php echo $edit_product['material'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dimensions</label>
                            <input type="text" name="dimensions" class="form-control" value="<?php echo $edit_product['dimensions'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control" value="<?php echo $edit_product['color'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Weight</label>
                            <input type="text" name="weight" class="form-control" value="<?php echo $edit_product['weight'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Warranty</label>
                            <input type="text" name="warranty" class="form-control" value="<?php echo $edit_product['warranty'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Main Image</label>
                            <?php if ($edit_product && $edit_product['main_image']): ?>
                            <div class="mb-2">
                                <img src="<?php echo (strpos($edit_product['main_image'], 'http') === 0) ? $edit_product['main_image'] : '../' . $edit_product['main_image']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;" alt="Current">
                                <small class="d-block text-muted">Current Image</small>
                            </div>
                            <?php endif; ?>
                            <input type="file" name="main_image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="featured" class="form-check-input" id="featured" <?php echo ($edit_product['featured'] ?? 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="featured">Featured Product</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><?php echo $edit_product ? 'Update' : 'Save'; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($edit_product): ?>
<script>new bootstrap.Modal(document.getElementById('productModal')).show();</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
