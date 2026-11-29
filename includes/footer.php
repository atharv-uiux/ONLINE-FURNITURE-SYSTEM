<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <h4 class="footer-title"><i class="fas fa-couch"></i> <?php echo SITE_NAME; ?></h4>
                <p>Your destination for premium quality furniture. We offer a wide range of stylish and comfortable furniture for every room in your home.</p>
                <div class="mt-3">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Quick Links</h5>
                <a href="index.php" class="footer-link">Home</a>
                <a href="categories.php" class="footer-link">Categories</a>
                <a href="products.php" class="footer-link">Products</a>
                <a href="stores.php" class="footer-link">Stores</a>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Customer Service</h5>
                <a href="#" class="footer-link">Contact Us</a>
                <a href="#" class="footer-link">FAQs</a>
                <a href="#" class="footer-link">Shipping Info</a>
                <a href="#" class="footer-link">Returns</a>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">My Account</h5>
                <a href="login.php" class="footer-link">Login</a>
                <a href="register.php" class="footer-link">Register</a>
                <a href="my-account.php" class="footer-link">My Account</a>
                <a href="orders.php" class="footer-link">Order History</a>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Contact</h5>
                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> info@furniturestore.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Main St, New York, NY</p>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 30px 0;">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <img src="https://via.placeholder.com/50x30?text=VISA" alt="Visa" style="margin: 0 5px;">
                <img src="https://via.placeholder.com/50x30?text=MC" alt="MasterCard" style="margin: 0 5px;">
                <img src="https://via.placeholder.com/50x30?text=AMEX" alt="Amex" style="margin: 0 5px;">
                <img src="https://via.placeholder.com/50x30?text=PP" alt="PayPal" style="margin: 0 5px;">
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cartCount = document.getElementById('cartCount');
    if (cartCount) {
        fetch('ajax/cart-count.php')
            .then(r => r.json())
            .then(data => cartCount.textContent = data.count)
            .catch(() => {});
    }
});
</script>
</body>
</html>
