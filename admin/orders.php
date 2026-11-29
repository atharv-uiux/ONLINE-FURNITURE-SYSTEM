<?php
$pageTitle = 'Manage Orders';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';

// Update order status
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    $payment_status = sanitize($_POST['payment_status']);
    $conn->query("UPDATE orders SET status='$status', payment_status='$payment_status' WHERE id=$order_id");
    $success = 'Order updated successfully';
}

// View single order
$view_order = null;
if (isset($_GET['view'])) {
    $view_order = getOrderById((int)$_GET['view']);
    if ($view_order) {
        $order_items = getOrderItems($view_order['id']);
    }
}

$orders = $conn->query("SELECT o.*, u.full_name as customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>

<?php if ($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($view_order): ?>
<!-- Single Order View -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Order Details: <?php echo $view_order['order_number']; ?></h4>
    <a href="orders.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Back to Orders</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="table-card p-4">
            <h5 class="fw-bold mb-3">Order Items</h5>
            <table class="table">
                <thead class="bg-light">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $order_items->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?php echo '../' . $item['product_image']; ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded me-2">
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </div>
                        </td>
                        <td><?php echo formatPrice($item['unit_price']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($item['total_price']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot class="bg-light">
                    <tr><td colspan="3" class="text-end">Subtotal:</td><td><?php echo formatPrice($view_order['total_amount']); ?></td></tr>
                    <tr><td colspan="3" class="text-end">Shipping:</td><td><?php echo formatPrice($view_order['shipping_amount']); ?></td></tr>
                    <tr><td colspan="3" class="text-end fw-bold">Total:</td><td class="fw-bold"><?php echo formatPrice($view_order['final_amount']); ?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="table-card p-4 mb-4">
            <h5 class="fw-bold mb-3">Customer Information</h5>
            <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($view_order['shipping_name']); ?></p>
            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($view_order['shipping_email']); ?></p>
            <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($view_order['shipping_phone']); ?></p>
            <p class="mb-0"><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($view_order['shipping_address'])); ?><br>
            <?php echo htmlspecialchars($view_order['shipping_city']); ?>, <?php echo htmlspecialchars($view_order['shipping_state']); ?> <?php echo htmlspecialchars($view_order['shipping_pincode']); ?></p>
        </div>
        
        <div class="table-card p-4">
            <h5 class="fw-bold mb-3">Update Status</h5>
            <form method="POST">
                <input type="hidden" name="order_id" value="<?php echo $view_order['id']; ?>">
                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select name="status" class="form-select">
                        <option value="pending" <?php echo $view_order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="processing" <?php echo $view_order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="shipped" <?php echo $view_order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?php echo $view_order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        <option value="cancelled" <?php echo $view_order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        <option value="pending" <?php echo $view_order['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="paid" <?php echo $view_order['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                        <option value="failed" <?php echo $view_order['payment_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                        <option value="refunded" <?php echo $view_order['payment_status'] == 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="btn btn-primary w-100">Update Status</button>
            </form>
            <hr>
            <a href="../invoice.php?order_id=<?php echo $view_order['id']; ?>" target="_blank" class="btn btn-outline-primary w-100">
                <i class="fas fa-file-invoice me-2"></i>View Invoice
            </a>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Orders List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">All Orders</h4>
    <div class="d-flex gap-2">
        <input type="text" id="searchOrder" class="form-control" placeholder="Search orders...">
    </div>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="ordersTable">
            <thead class="bg-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): 
                    $status_colors = ['pending'=>'warning', 'processing'=>'info', 'shipped'=>'primary', 'delivered'=>'success', 'cancelled'=>'danger'];
                    $payment_colors = ['pending'=>'warning', 'paid'=>'success', 'failed'=>'danger', 'refunded'=>'secondary'];
                ?>
                <tr>
                    <td class="fw-bold"><?php echo $order['order_number']; ?></td>
                    <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></td>
                    <td><?php echo formatPrice($order['final_amount']); ?></td>
                    <td><span class="badge bg-<?php echo $status_colors[$order['status']]; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                    <td><span class="badge bg-<?php echo $payment_colors[$order['payment_status']]; ?>"><?php echo ucfirst($order['payment_status']); ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td>
                        <a href="?view=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchOrder').addEventListener('keyup', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('#ordersTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
