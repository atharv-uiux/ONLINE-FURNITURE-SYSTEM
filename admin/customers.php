<?php
$pageTitle = 'Manage Customers';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id = $id");
    $success = 'Customer deleted';
}

$customers = $conn->query("SELECT u.*, COUNT(o.id) as order_count, SUM(o.final_amount) as total_spent 
    FROM users u LEFT JOIN orders o ON u.id = o.user_id GROUP BY u.id ORDER BY u.created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Customers</h4>
    <input type="text" id="searchCustomer" class="form-control w-auto" placeholder="Search customers...">
</div>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="customersTable">
            <thead class="bg-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cust = $customers->fetch_assoc()): ?>
                <tr>
                    <td class="fw-bold"><?php echo htmlspecialchars($cust['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($cust['email']); ?></td>
                    <td><?php echo htmlspecialchars($cust['phone'] ?? 'N/A'); ?></td>
                    <td><?php echo $cust['order_count']; ?></td>
                    <td><?php echo formatPrice($cust['total_spent'] ?: 0); ?></td>
                    <td><?php echo date('M d, Y', strtotime($cust['created_at'])); ?></td>
                    <td>
                        <a href="mailto:<?php echo $cust['email']; ?>" class="btn btn-sm btn-info me-1" title="Email"><i class="fas fa-envelope"></i></a>
                        <a href="?delete=<?php echo $cust['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')" title="Delete"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchCustomer').addEventListener('keyup', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('#customersTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
