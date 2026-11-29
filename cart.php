<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/header.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'cart.php';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        addToCart($user_id, $product_id, $quantity);
        $message = showAlert('Product added to cart!', 'success');
    }
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $cart_id => $qty) {
            updateCartQuantity((int)$cart_id, (int)$qty);
        }
        $message = showAlert('Cart updated!', 'success');
    }
    if (isset($_POST['remove_item'])) {
        removeFromCart((int)$_POST['cart_id']);
        $message = showAlert('Item removed from cart!', 'success');
    }
    if (isset($_POST['clear_cart'])) {
        clearCart($user_id);
        $message = showAlert('Cart cleared!', 'success');
    }
}

$cart_items = getCartItems($user_id);
$cart_total = getCartTotal($user_id);
$shipping = $cart_total > 500 ? 0 : 50;
$final_total = $cart_total + $shipping;
?>

<section class="section-padding" style="padding-top: 120px; background: var(--light); min-height: 80vh;">
    <div class="container">
        <h1 class="fw-bold mb-4">Shopping Cart</h1>
        
        <?php echo $message; ?>
        
        <?php if ($cart_items->num_rows > 0): ?>
        <form method="POST" action="">
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($item = $cart_items->fetch_assoc()): 
                                            $item_price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
                                            $item_total = $item_price * $item['quantity'];
                                        ?>
                                        <tr class="border-bottom">
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo $item['main_image'] ?: 'https://via.placeholder.com/100x100'; ?>" alt="" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                                    <div class="ms-3">
                                                        <h6 class="mb-1"><a href="product-details.php?slug=<?php echo $item['slug']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($item['name']); ?></a></h6>
                                                        <small class="text-muted">SKU: PRD-<?php echo $item['product_id']; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3"><?php echo formatPrice($item_price); ?></td>
                                            <td class="py-3">
                                                <input type="number" name="quantity[<?php echo $item['id']; ?>]" class="form-control" style="width: 80px;" value="<?php echo $item['quantity']; ?>" min="1">
                                            </td>
                                            <td class="py-3 fw-bold"><?php echo formatPrice($item_total); ?></td>
                                            <td class="py-3">
                                                <button type="submit" name="remove_item" value="1" class="btn btn-link text-danger p-0" onclick="return confirm('Remove this item?')">
                                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 border-top d-flex justify-content-between">
                                <a href="products.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Continue Shopping</a>
                                <div>
                                    <button type="submit" name="update_cart" class="btn btn-primary me-2"><i class="fas fa-sync-alt me-2"></i>Update Cart</button>
                                    <button type="submit" name="clear_cart" class="btn btn-outline-danger" onclick="return confirm('Clear entire cart?')"><i class="fas fa-trash-alt me-2"></i>Clear</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            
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
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-5 text-primary"><?php echo formatPrice($final_total); ?></span>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-primary btn-lg w-100 mb-3">Proceed to Checkout</a>
                            <p class="text-muted text-center small mb-0"><i class="fas fa-lock me-1"></i> Secure Checkout</p>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body p-3">
                            <h6 class="fw-bold"><i class="fas fa-tag me-2"></i>Promo Code</h6>
                            <div class="input-group mt-2">
                                <input type="text" class="form-control" placeholder="Enter code">
                                <button class="btn btn-outline-primary" type="button">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5 text-center">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Looks like you haven't added any items yet.</p>
                <a href="products.php" class="btn btn-primary btn-lg mt-3"><i class="fas fa-shopping-bag me-2"></i>Start Shopping</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
