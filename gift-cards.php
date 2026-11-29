<?php
$pageTitle = 'Gift Cards';
require_once 'includes/header.php';
require_once 'includes/functions.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['buy_gift_card'])) {
    $amount = (float)$_POST['amount'];
    $sender_name = sanitize($_POST['sender_name']);
    $sender_email = sanitize($_POST['sender_email']);
    $recipient_name = sanitize($_POST['recipient_name']);
    $recipient_email = sanitize($_POST['recipient_email']);
    $message_text = sanitize($_POST['message']);
    $expiry_date = date('Y-m-d', strtotime('+1 year'));
    $card_code = generateGiftCardCode();
    
    $sql = "INSERT INTO gift_cards (card_code, amount, sender_name, sender_email, recipient_name, recipient_email, message, expiry_date) 
            VALUES ('$card_code', $amount, '$sender_name', '$sender_email', '$recipient_name', '$recipient_email', '$message_text', '$expiry_date')";
    
    if ($conn->query($sql)) {
        $success = "Gift card purchased successfully! Code: $card_code";
    } else {
        $error = 'Failed to purchase gift card. Please try again.';
    }
}

$amounts = [25, 50, 100, 150, 200, 250, 500, 1000];
?>

<section class="section-padding" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); padding: 100px 0 60px;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Gift Cards</h1>
        <p class="lead text-white-50">Give the gift of beautiful furniture</p>
    </div>
</section>

<section class="section-padding" style="background: var(--light);">
    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="row g-5">
            <!-- Gift Card Options -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-0">
                        <div class="bg-gradient-primary text-white p-4 text-center" style="background: linear-gradient(135deg, #8B5A2B 0%, #D4A574 100%);">
                            <i class="fas fa-gift fa-4x mb-3"></i>
                            <h3 class="fw-bold mb-2">Furniture Store</h3>
                            <h2 class="fw-bold">Gift Card</h2>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-3">Choose Amount:</h5>
                            <div class="row g-2 mb-4">
                                <?php foreach ($amounts as $amt): ?>
                                <div class="col-3">
                                    <button type="button" class="btn btn-outline-primary w-100 amount-btn" data-amount="<?php echo $amt; ?>">$<?php echo $amt; ?></button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="text-center">
                                <p class="text-muted mb-0"><i class="fas fa-info-circle me-1"></i> Gift cards never expire and can be used on any product.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Purchase Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Purchase Gift Card</h4>
                        
                        <form method="POST" action="" id="giftCardForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Amount *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="amount" id="amount" class="form-control form-control-lg" value="100" min="10" max="5000" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Your Name *</label>
                                    <input type="text" name="sender_name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Your Email *</label>
                                    <input type="email" name="sender_email" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Recipient Name *</label>
                                    <input type="text" name="recipient_name" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Recipient Email *</label>
                                    <input type="email" name="recipient_email" class="form-control" required>
                                    <small class="text-muted">Gift card will be sent to this email address</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Personal Message</label>
                                    <textarea name="message" class="form-control" rows="3" placeholder="Enter a personalized message for the recipient..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="terms" required>
                                        <label class="form-check-label" for="terms">I understand that gift cards are non-refundable and cannot be redeemed for cash.</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="buy_gift_card" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-credit-card me-2"></i>Purchase Gift Card
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- FAQ -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4 text-center">Frequently Asked Questions</h3>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="fas fa-question-circle text-primary me-2"></i>How do gift cards work?</h5>
                                <p class="text-muted mb-0">Gift cards are delivered via email and contain a unique code that can be redeemed at checkout.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="fas fa-calendar text-primary me-2"></i>Do gift cards expire?</h5>
                                <p class="text-muted mb-0">No, our gift cards never expire and can be used anytime.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="fas fa-redo text-primary me-2"></i>Can I get a refund?</h5>
                                <p class="text-muted mb-0">Gift cards are non-refundable but can be transferred to another person.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold"><i class="fas fa-shopping-cart text-primary me-2"></i>How do I redeem?</h5>
                                <p class="text-muted mb-0">Enter your gift card code at checkout. Any remaining balance stays on the card.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.amount-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active', 'btn-primary'));
        document.querySelectorAll('.amount-btn').forEach(b => b.classList.add('btn-outline-primary'));
        this.classList.remove('btn-outline-primary');
        this.classList.add('active', 'btn-primary');
        document.getElementById('amount').value = this.dataset.amount;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
