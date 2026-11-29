<?php
$pageTitle = 'Manage Gift Cards';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$success = '';

if (isset($_POST['add_gift_card'])) {
    $amount = (float)$_POST['amount'];
    $card_code = generateGiftCardCode();
    $conn->query("INSERT INTO gift_cards (card_code, amount) VALUES ('$card_code', $amount)");
    $success = "Gift card created: $card_code";
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM gift_cards WHERE id = $id");
    $success = 'Gift card deleted';
}

$cards = $conn->query("SELECT g.*, u.full_name as redeemed_by_name FROM gift_cards g LEFT JOIN users u ON g.redeemed_by = u.id ORDER BY g.purchase_date DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gift Cards</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCardModal">
        <i class="fas fa-plus me-2"></i>Create Gift Card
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
                    <th>Code</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Recipient</th>
                    <th>Expiry</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($card = $cards->fetch_assoc()): 
                    $status_class = ['active'=>'success', 'redeemed'=>'info', 'expired'=>'danger'][$card['status']] ?? 'secondary';
                ?>
                <tr>
                    <td class="fw-bold font-monospace"><?php echo $card['card_code']; ?></td>
                    <td><?php echo formatPrice($card['amount']); ?></td>
                    <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo ucfirst($card['status']); ?></span></td>
                    <td>
                        <?php if ($card['recipient_name']): ?>
                            <?php echo htmlspecialchars($card['recipient_name']); ?><br>
                            <small><?php echo htmlspecialchars($card['recipient_email']); ?></small>
                        <?php else: ?>
                            <span class="text-muted">Not assigned</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $card['expiry_date'] ? date('M d, Y', strtotime($card['expiry_date'])) : 'Never'; ?></td>
                    <td>
                        <?php if ($card['redeemed_by_name']): ?>
                        <small>Redeemed by: <?php echo $card['redeemed_by_name']; ?></small>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $card['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this gift card?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Create Gift Card</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Amount *</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="amount" class="form-control" step="0.01" min="1" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_gift_card" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
