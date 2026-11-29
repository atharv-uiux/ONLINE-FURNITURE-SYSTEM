<?php
$pageTitle = 'Order Placed';
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) redirect('login.php');

$order_id = (int)$_GET['order_id'];
$order = getOrderById($order_id, $_SESSION['user_id']);

if (!$order) redirect('my-account.php');
?>

<section class="section-padding" style="padding-top: 120px; background: var(--light); min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <h1 class="fw-bold mb-3">Thank You!</h1>
                <p class="lead text-muted mb-4">Your order has been placed successfully.</p>
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Order Details</h5>
                        <p class="mb-1"><strong>Order Number:</strong> <?php echo $order['order_number']; ?></p>
                        <p class="mb-1"><strong>Order Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
                        <p class="mb-1"><strong>Total Amount:</strong> <?php echo formatPrice($order['final_amount']); ?></p>
                        <p class="mb-0"><strong>Payment Method:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
                    </div>
                </div>
                
                <div class="d-flex justify-content-center gap-3">
                    <a href="invoice.php?order_id=<?php echo $order_id; ?>" target="_blank" class="btn btn-primary btn-lg">
                        <i class="fas fa-file-invoice me-2"></i>View Invoice
                    </a>
                    <a href="orders.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-box me-2"></i>My Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
