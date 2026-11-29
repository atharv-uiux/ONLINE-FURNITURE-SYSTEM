<?php
$pageTitle = 'Checkout';
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);
$cart_items = getCartItems($user_id);

if ($cart_items->num_rows == 0) {
    redirect('cart.php');
}

$cart_total = getCartTotal($user_id);
$shipping = $cart_total > 500 ? 0 : 50;
$final_total = $cart_total + $shipping;

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $shipping_name = sanitize($_POST['full_name']);
    $shipping_email = sanitize($_POST['email']);
    $shipping_phone = sanitize($_POST['phone']);
    $shipping_address = sanitize($_POST['address']);
    $shipping_city = sanitize($_POST['city']);
    $shipping_state = sanitize($_POST['state']);
    $shipping_pincode = sanitize($_POST['pincode']);
    $payment_method = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes']);
    
    $order_data = [
        'user_id' => $user_id,
        'total_amount' => $cart_total,
        'final_amount' => $final_total,
        'payment_method' => $payment_method,
        'shipping_name' => $shipping_name,
        'shipping_email' => $shipping_email,
        'shipping_phone' => $shipping_phone,
        'shipping_address' => $shipping_address,
        'shipping_city' => $shipping_city,
        'shipping_state' => $shipping_state,
        'shipping_pincode' => $shipping_pincode,
        'notes' => $notes
    ];
    
    $order_id = createOrder($order_data);
    
    if ($order_id) {
        // Add order items
        $cart_items->data_seek(0);
        while ($item = $cart_items->fetch_assoc()) {
            $item_price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
            $item_data = [
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'image' => $item['main_image'],
                'quantity' => $item['quantity'],
                'unit_price' => $item_price,
                'total_price' => $item_price * $item['quantity']
            ];
            addOrderItem($order_id, $item_data);
        }
        
        clearCart($user_id);
        redirect('order-success.php?order_id=' . $order_id);
    } else {
        $error = 'Failed to place order. Please try again.';
    }
}
?>

<section class="section-padding" style="padding-top: 120px; background: var(--light); min-height: 80vh;">
    <div class="container">
        <h1 class="fw-bold mb-4">Checkout</h1>
        
        <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="row g-4">
                <!-- Checkout Form -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="fas fa-truck me-2"></i>Shipping Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address *</label>
                                    <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State *</label>
                                    <input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">ZIP Code *</label>
                                    <input type="text" name="pincode" class="form-control" value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Order Notes</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="Special instructions for delivery..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="fas fa-credit-card me-2"></i>Payment Method</h5>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                <label class="form-check-label w-100" for="cod">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-money-bill-wave fa-2x me-3 text-success"></i>
                                        <div>
                                            <strong>Cash on Delivery</strong>
                                            <p class="mb-0 small text-muted">Pay when you receive</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="online" value="online">
                                <label class="form-check-label w-100" for="online">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-credit-card fa-2x me-3 text-primary"></i>
                                        <div>
                                            <strong>Online Payment</strong>
                                            <p class="mb-0 small text-muted">Credit/Debit Card, UPI, Net Banking</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            
                            <div class="mb-4" style="max-height: 200px; overflow-y: auto;">
                                <?php 
                                $cart_items->data_seek(0);
                                while ($item = $cart_items->fetch_assoc()): 
                                    $item_price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
                                ?>
                                <div class="d-flex mb-3">
                                    <img src="<?php echo $item['main_image'] ?: 'https://via.placeholder.com/60x60'; ?>" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-0 small"><?php echo htmlspecialchars($item['name']); ?></h6>
                                        <p class="mb-0 small text-muted">Qty: <?php echo $item['quantity']; ?> x <?php echo formatPrice($item_price); ?></p>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold small"><?php echo formatPrice($item_price * $item['quantity']); ?></span>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($cart_total); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span><?php echo $shipping == 0 ? 'Free' : formatPrice($shipping); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount</span>
                                <span>-<?php echo formatPrice(0); ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold fs-5 text-primary"><?php echo formatPrice($final_total); ?></span>
                            </div>
                            
                            <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-lock me-2"></i>Place Order
                            </button>
                            
                            <p class="text-muted text-center small mt-3 mb-0">
                                <i class="fas fa-shield-alt me-1"></i> Your data is secure and encrypted
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
