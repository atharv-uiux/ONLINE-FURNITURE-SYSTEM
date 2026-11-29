<?php
$pageTitle = 'Manage Categories';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';
$error = '';

// Delete category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("UPDATE categories SET status = 0 WHERE id = $id");
    $success = 'Category deleted successfully';
}

// Add/Edit category
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $slug = generateSlug($name);
    $description = sanitize($_POST['description']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    // Handle image upload
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $target = '../uploads/categories/' . time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image = str_replace('../', '', $target);
        }
    }
    
    if ($id) {
        $img_sql = $image ? ", image = '$image'" : '';
        $sql = "UPDATE categories SET name='$name', slug='$slug', description='$description'$img_sql WHERE id=$id";
    } else {
        $sql = "INSERT INTO categories (name, slug, description, image) VALUES ('$name', '$slug', '$description', '$image')";
    }
    
    if ($conn->query($sql)) {
        $success = $id ? 'Category updated' : 'Category added';
    } else {
        $error = 'Error: ' . $conn->error;
    }
}

$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_category = getCategoryBySlug($_GET['edit']);
    if (!$edit_category) {
        $edit_category = $conn->query("SELECT * FROM categories WHERE id = " . (int)$_GET['edit'])->fetch_assoc();
    }
}

$categories = $conn->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.status = 1 WHERE c.status = 1 GROUP BY c.id ORDER BY c.name");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Categories</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
        <i class="fas fa-plus me-2"></i>Add Category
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
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if ($cat['image']): ?>
                            <?php $img_src = (strpos($cat['image'], 'http') === 0) ? $cat['image'] : '../' . $cat['image']; ?>
                            <img src="<?php echo $img_src; ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/60x60?text=No+Image" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold"><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td><?php echo $cat['slug']; ?></td>
                    <td><?php echo $cat['product_count']; ?></td>
                    <td>
                        <a href="?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><?php echo $edit_category ? 'Edit' : 'Add'; ?> Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $edit_category['id'] ?? ''; ?>">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $edit_category['name'] ?? ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo $edit_category['description'] ?? ''; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <?php if ($edit_category && $edit_category['image']): ?>
                        <div class="mb-2">
                            <img src="<?php echo (strpos($edit_category['image'], 'http') === 0) ? $edit_category['image'] : '../' . $edit_category['image']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;" alt="Current">
                            <small class="d-block text-muted">Current Image</small>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><?php echo $edit_category ? 'Update' : 'Save'; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($edit_category): ?>
<script>new bootstrap.Modal(document.getElementById('categoryModal')).show();</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
