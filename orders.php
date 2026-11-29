<?php
$pageTitle = 'My Orders';
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$orders = getUserOrders($user_id);
?>

<section class="section-padding" style="padding-top: 120px; background: var(--light); min-height: 80vh;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">My Orders</h1>
            <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag me-2"></i>Continue Shopping</a>
        </div>
        
        <?php if ($orders->num_rows > 0): ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): 
                            $status_class = [
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger'
                            ][$order['status']] ?? 'secondary';
                            
                            $payment_class = [
                                'pending' => 'warning',
                                'paid' => 'success',
                                'failed' => 'danger',
                                'refunded' => 'secondary'
                            ][$order['payment_status']] ?? 'secondary';
                        ?>
                        <tr>
                            <td>
                                <span class="fw-bold"><?php echo $order['order_number']; ?></span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td class="fw-bold"><?php echo formatPrice($order['final_amount']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $status_class; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $payment_class; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="invoice.php?order_id=<?php echo $order['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary me-1" title="View Invoice">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                                <?php if ($order['status'] == 'pending'): ?>
                                <button class="btn btn-sm btn-outline-danger" title="Cancel Order" onclick="alert('Contact support to cancel this order')">
                                    <i class="fas fa-times"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5 text-center">
                <i class="fas fa-box fa-5x text-muted mb-4"></i>
                <h3>No orders yet</h3>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="products.php" class="btn btn-primary btn-lg mt-3"><i class="fas fa-shopping-bag me-2"></i>Start Shopping</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
