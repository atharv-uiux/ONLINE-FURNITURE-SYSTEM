<?php
$pageTitle = 'Manage Stores';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM stores WHERE id = $id");
    $success = 'Store deleted';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $pincode = sanitize($_POST['pincode']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $working_hours = sanitize($_POST['working_hours']);
    $latitude = (float)$_POST['latitude'];
    $longitude = (float)$_POST['longitude'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if ($id) {
        $sql = "UPDATE stores SET name='$name', address='$address', city='$city', state='$state', pincode='$pincode',
                phone='$phone', email='$email', working_hours='$working_hours', latitude=$latitude, longitude=$longitude
                WHERE id=$id";
    } else {
        $sql = "INSERT INTO stores (name, address, city, state, pincode, phone, email, working_hours, latitude, longitude)
                VALUES ('$name', '$address', '$city', '$state', '$pincode', '$phone', '$email', '$working_hours', $latitude, $longitude)";
    }
    
    $conn->query($sql);
    $success = $id ? 'Store updated' : 'Store added';
}

$edit_store = null;
if (isset($_GET['edit'])) {
    $edit_store = getStoreById((int)$_GET['edit']);
}

$stores = getStores();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Store Locations</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#storeModal">
        <i class="fas fa-plus me-2"></i>Add Store
    </button>
</div>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Hours</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($store = $stores->fetch_assoc()): ?>
                <tr>
                    <td class="fw-bold"><?php echo htmlspecialchars($store['name']); ?></td>
                    <td><?php echo htmlspecialchars($store['address']); ?>, <?php echo htmlspecialchars($store['city']); ?></td>
                    <td><?php echo htmlspecialchars($store['phone']); ?></td>
                    <td><?php echo htmlspecialchars($store['working_hours']); ?></td>
                    <td>
                        <a href="?edit=<?php echo $store['id']; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?php echo $store['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this store?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="storeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><?php echo $edit_store ? 'Edit' : 'Add'; ?> Store</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $edit_store['id'] ?? ''; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Store Name *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $edit_store['name'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo $edit_store['phone'] ?? ''; ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address *</label>
                            <textarea name="address" class="form-control" required><?php echo $edit_store['address'] ?? ''; ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-control" value="<?php echo $edit_store['city'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State *</label>
                            <input type="text" name="state" class="form-control" value="<?php echo $edit_store['state'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ZIP Code *</label>
                            <input type="text" name="pincode" class="form-control" value="<?php echo $edit_store['pincode'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $edit_store['email'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Working Hours</label>
                            <input type="text" name="working_hours" class="form-control" value="<?php echo $edit_store['working_hours'] ?? 'Mon-Sat: 10AM-9PM'; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="number" step="any" name="latitude" class="form-control" value="<?php echo $edit_store['latitude'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="number" step="any" name="longitude" class="form-control" value="<?php echo $edit_store['longitude'] ?? ''; ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><?php echo $edit_store ? 'Update' : 'Save'; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($edit_store): ?>
<script>new bootstrap.Modal(document.getElementById('storeModal')).show();</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
