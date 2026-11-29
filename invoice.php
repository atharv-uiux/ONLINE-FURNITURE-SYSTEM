<?php
require_once 'includes/functions.php';

if (!isLoggedIn()) redirect('login.php');

$order_id = (int)$_GET['order_id'];
$order = getOrderById($order_id, $_SESSION['user_id']);

if (!$order) {
    echo "Order not found";
    exit;
}

$items = getOrderItems($order_id);
$user = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $order['order_number']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .invoice-box { max-width: 800px; margin: 0 auto; background: white; padding: 40px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .company-logo { font-size: 24px; font-weight: bold; color: #8B5A2B; }
        @media print {
            body { background: white; padding: 0; }
            .invoice-box { box-shadow: none; max-width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="company-logo"><i class="fas fa-couch"></i> <?php echo SITE_NAME; ?></div>
                <p class="text-muted mb-0">123 Main Street, New York, NY 10001</p>
                <p class="text-muted mb-0">Phone: +1 (555) 123-4567</p>
                <p class="text-muted">Email: info@furniturestore.com</p>
            </div>
            <div class="col-6 text-end">
                <h2 class="text-primary mb-0">INVOICE</h2>
                <p class="mb-0"><strong>Order #:</strong> <?php echo $order['order_number']; ?></p>
                <p class="mb-0"><strong>Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
                <p class="mb-0"><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
            </div>
        </div>
        
        <!-- Bill To -->
        <div class="row mb-4">
            <div class="col-6">
                <h6 class="fw-bold text-muted text-uppercase">Bill To:</h6>
                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($order['shipping_name']); ?></p>
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                <p class="mb-0"><?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_state']); ?> <?php echo htmlspecialchars($order['shipping_pincode']); ?></p>
                <p class="mb-0">Phone: <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                <p class="mb-0">Email: <?php echo htmlspecialchars($order['shipping_email']); ?></p>
            </div>
            <div class="col-6 text-end">
                <h6 class="fw-bold text-muted text-uppercase">Payment Info:</h6>
                <p class="mb-0"><strong>Method:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
                <p class="mb-0"><strong>Status:</strong> <?php echo ucfirst($order['payment_status']); ?></p>
            </div>
        </div>
        
        <!-- Items -->
        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 1;
                while ($item = $items->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <?php if ($item['product_image']): ?>
                            <img src="<?php echo $item['product_image']; ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded me-2">
                            <?php endif; ?>
                            <div>
                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($item['product_name']); ?></p>
                                <small class="text-muted">SKU: PRD-<?php echo $item['product_id']; ?></small>
                            </div>
                        </div>
                    </td>
                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                    <td class="text-end"><?php echo formatPrice($item['unit_price']); ?></td>
                    <td class="text-end fw-bold"><?php echo formatPrice($item['total_price']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot class="bg-light">
                <tr>
                    <td colspan="4" class="text-end">Subtotal:</td>
                    <td class="text-end"><?php echo formatPrice($order['total_amount']); ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">Shipping:</td>
                    <td class="text-end"><?php echo formatPrice($order['shipping_amount']); ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">Discount:</td>
                    <td class="text-end">-<?php echo formatPrice($order['discount_amount']); ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end fw-bold fs-5">Grand Total:</td>
                    <td class="text-end fw-bold fs-5 text-primary"><?php echo formatPrice($order['final_amount']); ?></td>
                </tr>
            </tfoot>
        </table>
        
        <!-- Notes -->
        <?php if ($order['notes']): ?>
        <div class="mt-4 p-3 bg-light rounded">
            <h6 class="fw-bold">Order Notes:</h6>
            <p class="mb-0"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="mt-4 text-center">
            <p class="text-muted mb-0">Thank you for shopping with <?php echo SITE_NAME; ?>!</p>
            <p class="text-muted small">For any questions, please contact our support team.</p>
        </div>
        
        <!-- Print Button -->
        <div class="mt-4 text-center no-print">
            <button onclick="window.print()" class="btn btn-primary btn-lg">
                <i class="fas fa-print me-2"></i>Print Invoice
            </button>
            <a href="orders.php" class="btn btn-outline-secondary btn-lg ms-2">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
        </div>
    </div>
</body>
</html>
