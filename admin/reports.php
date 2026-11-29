<?php
$pageTitle = 'Reports';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$report_type = $_GET['type'] ?? 'sales';
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

$report_data = [];
$report_title = '';

switch ($report_type) {
    case 'sales':
        $report_title = 'Sales Report';
        $sql = "SELECT DATE(o.created_at) as date, COUNT(*) as orders, SUM(o.final_amount) as total 
                FROM orders o WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date' AND o.status != 'cancelled'
                GROUP BY DATE(o.created_at) ORDER BY date DESC";
        $report_data = $conn->query($sql);
        break;
        
    case 'customers':
        $report_title = 'Customer Registration Report';
        $sql = "SELECT DATE(created_at) as date, COUNT(*) as registrations 
                FROM users WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
                GROUP BY DATE(created_at) ORDER BY date DESC";
        $report_data = $conn->query($sql);
        break;
        
    case 'product_sales':
        $report_title = 'Product Sales Report';
        $sql = "SELECT p.name, p.slug, SUM(oi.quantity) as qty_sold, SUM(oi.total_price) as revenue
                FROM order_items oi JOIN products p ON oi.product_id = p.id
                JOIN orders o ON oi.order_id = o.id
                WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date' AND o.status != 'cancelled'
                GROUP BY p.id ORDER BY revenue DESC";
        $report_data = $conn->query($sql);
        break;
        
    case 'orders':
        $report_title = 'Order Report';
        $sql = "SELECT o.*, u.full_name as customer_name FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id
                WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date'
                ORDER BY o.created_at DESC";
        $report_data = $conn->query($sql);
        break;
        
    case 'payments':
        $report_title = 'Payment Report';
        $sql = "SELECT payment_method, payment_status, COUNT(*) as count, SUM(final_amount) as total
                FROM orders WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
                GROUP BY payment_method, payment_status";
        $report_data = $conn->query($sql);
        break;
        
    case 'category_sales':
        $report_title = 'Category-wise Sales Report';
        $sql = "SELECT c.name, COUNT(oi.id) as items_sold, SUM(oi.total_price) as revenue
                FROM order_items oi JOIN products p ON oi.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                JOIN orders o ON oi.order_id = o.id
                WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date' AND o.status != 'cancelled'
                GROUP BY c.id ORDER BY revenue DESC";
        $report_data = $conn->query($sql);
        break;
        
    case 'daily_revenue':
        $report_title = 'Daily Revenue Report';
        $sql = "SELECT DATE(o.created_at) as date, 
                SUM(o.total_amount) as gross, 
                SUM(o.discount_amount) as discounts, 
                SUM(o.shipping_amount) as shipping, 
                SUM(o.final_amount) as net
                FROM orders o WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date' AND o.status != 'cancelled'
                GROUP BY DATE(o.created_at) ORDER BY date DESC";
        $report_data = $conn->query($sql);
        break;
        
    case 'monthly_revenue':
        $report_title = 'Monthly Revenue Report';
        $sql = "SELECT DATE_FORMAT(o.created_at, '%Y-%m') as month, 
                COUNT(*) as orders, 
                SUM(o.final_amount) as revenue
                FROM orders o WHERE DATE(o.created_at) BETWEEN '$start_date' AND '$end_date' AND o.status != 'cancelled'
                GROUP BY DATE_FORMAT(o.created_at, '%Y-%m') ORDER BY month DESC";
        $report_data = $conn->query($sql);
        break;
}

// Calculate totals
$grand_total = 0;
$total_count = 0;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Reports</h4>
    <button class="btn btn-success" onclick="window.print()"><i class="fas fa-print me-2"></i>Print / PDF</button>
</div>

<!-- Filter Form -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Report Type</label>
                <select name="type" class="form-select">
                    <option value="sales" <?php echo $report_type=='sales'?'selected':''; ?>>Sales Report</option>
                    <option value="customers" <?php echo $report_type=='customers'?'selected':''; ?>>Customer Registration</option>
                    <option value="product_sales" <?php echo $report_type=='product_sales'?'selected':''; ?>>Product Sales</option>
                    <option value="orders" <?php echo $report_type=='orders'?'selected':''; ?>>Order Report</option>
                    <option value="payments" <?php echo $report_type=='payments'?'selected':''; ?>>Payment Report</option>
                    <option value="category_sales" <?php echo $report_type=='category_sales'?'selected':''; ?>>Category Sales</option>
                    <option value="daily_revenue" <?php echo $report_type=='daily_revenue'?'selected':''; ?>>Daily Revenue</option>
                    <option value="monthly_revenue" <?php echo $report_type=='monthly_revenue'?'selected':''; ?>>Monthly Revenue</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Generate</button>
            </div>
        </form>
    </div>
</div>

<!-- Report Display -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><?php echo $report_title; ?></h5>
        <span class="text-muted"><?php echo date('M d, Y', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="reportTable">
                <thead class="bg-light">
                    <tr>
                        <?php if ($report_type == 'sales'): ?>
                        <th>Date</th><th>Orders</th><th>Total Sales</th>
                        <?php elseif ($report_type == 'customers'): ?>
                        <th>Date</th><th>New Registrations</th>
                        <?php elseif ($report_type == 'product_sales'): ?>
                        <th>Product</th><th>Quantity Sold</th><th>Revenue</th>
                        <?php elseif ($report_type == 'orders'): ?>
                        <th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th>
                        <?php elseif ($report_type == 'payments'): ?>
                        <th>Method</th><th>Status</th><th>Count</th><th>Total</th>
                        <?php elseif ($report_type == 'category_sales'): ?>
                        <th>Category</th><th>Items Sold</th><th>Revenue</th>
                        <?php elseif ($report_type == 'daily_revenue'): ?>
                        <th>Date</th><th>Gross</th><th>Discounts</th><th>Shipping</th><th>Net</th>
                        <?php elseif ($report_type == 'monthly_revenue'): ?>
                        <th>Month</th><th>Orders</th><th>Revenue</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $row_count = 0;
                    while ($row = $report_data->fetch_assoc()): 
                        $row_count++;
                        if ($report_type == 'sales') {
                            $grand_total += $row['total'];
                            $total_count += $row['orders'];
                        } elseif (in_array($report_type, ['product_sales', 'category_sales', 'payments', 'monthly_revenue'])) {
                            $grand_total += $row['revenue'] ?? $row['total'] ?? 0;
                        } elseif ($report_type == 'orders') {
                            $grand_total += $row['final_amount'];
                            $total_count++;
                        } elseif ($report_type == 'daily_revenue') {
                            $grand_total += $row['net'];
                        } elseif ($report_type == 'customers') {
                            $total_count += $row['registrations'];
                        }
                    ?>
                    <tr>
                        <?php if ($report_type == 'sales'): ?>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo $row['orders']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['total']); ?></td>
                        
                        <?php elseif ($report_type == 'customers'): ?>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo $row['registrations']; ?></td>
                        
                        <?php elseif ($report_type == 'product_sales'): ?>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo $row['qty_sold']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['revenue']); ?></td>
                        
                        <?php elseif ($report_type == 'orders'): ?>
                        <td class="fw-bold"><?php echo $row['order_number']; ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name'] ?? 'Guest'); ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['final_amount']); ?></td>
                        <td><span class="badge bg-<?php echo ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'][$row['status']]??'secondary'; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        
                        <?php elseif ($report_type == 'payments'): ?>
                        <td><?php echo strtoupper($row['payment_method']); ?></td>
                        <td><span class="badge bg-<?php echo ['pending'=>'warning','paid'=>'success','failed'=>'danger','refunded'=>'secondary'][$row['payment_status']]??'secondary'; ?>"><?php echo ucfirst($row['payment_status']); ?></span></td>
                        <td><?php echo $row['count']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['total']); ?></td>
                        
                        <?php elseif ($report_type == 'category_sales'): ?>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo $row['items_sold']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['revenue']); ?></td>
                        
                        <?php elseif ($report_type == 'daily_revenue'): ?>
                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                        <td><?php echo formatPrice($row['gross']); ?></td>
                        <td><?php echo formatPrice($row['discounts']); ?></td>
                        <td><?php echo formatPrice($row['shipping']); ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['net']); ?></td>
                        
                        <?php elseif ($report_type == 'monthly_revenue'): ?>
                        <td><?php echo date('F Y', strtotime($row['month'].'-01')); ?></td>
                        <td><?php echo $row['orders']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['revenue']); ?></td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if ($row_count == 0): ?>
                    <tr><td colspan="10" class="text-center py-5 text-muted">No data found for the selected period</td></tr>
                    <?php endif; ?>
                </tbody>
                <?php if ($row_count > 0): ?>
                <tfoot class="bg-light fw-bold">
                    <tr>
                        <?php if ($report_type == 'sales'): ?>
                        <td>Total</td><td><?php echo $total_count; ?></td><td><?php echo formatPrice($grand_total); ?></td>
                        <?php elseif ($report_type == 'customers'): ?>
                        <td>Total</td><td><?php echo $total_count; ?></td>
                        <?php elseif ($report_type == 'product_sales'): ?>
                        <td colspan="2">Total Revenue</td><td><?php echo formatPrice($grand_total); ?></td>
                        <?php elseif ($report_type == 'orders'): ?>
                        <td colspan="2">Total</td><td><?php echo formatPrice($grand_total); ?></td><td colspan="2"><?php echo $total_count; ?> orders</td>
                        <?php elseif ($report_type == 'payments'): ?>
                        <td colspan="3">Total</td><td><?php echo formatPrice($grand_total); ?></td>
                        <?php elseif ($report_type == 'category_sales'): ?>
                        <td colspan="2">Total Revenue</td><td><?php echo formatPrice($grand_total); ?></td>
                        <?php elseif ($report_type == 'daily_revenue'): ?>
                        <td>Total</td><td>-</td><td>-</td><td>-</td><td><?php echo formatPrice($grand_total); ?></td>
                        <?php elseif ($report_type == 'monthly_revenue'): ?>
                        <td colspan="2">Total Revenue</td><td><?php echo formatPrice($grand_total); ?></td>
                        <?php endif; ?>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<style>
/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
}

.card {
    animation: fadeIn 0.5s ease-out;
}

.table tbody tr {
    animation: slideIn 0.3s ease-out;
    animation-fill-mode: both;
}

.table tbody tr:nth-child(1) { animation-delay: 0.1s; }
.table tbody tr:nth-child(2) { animation-delay: 0.15s; }
.table tbody tr:nth-child(3) { animation-delay: 0.2s; }
.table tbody tr:nth-child(4) { animation-delay: 0.25s; }
.table tbody tr:nth-child(5) { animation-delay: 0.3s; }
.table tbody tr:nth-child(6) { animation-delay: 0.35s; }
.table tbody tr:nth-child(7) { animation-delay: 0.4s; }
.table tbody tr:nth-child(8) { animation-delay: 0.45s; }
.table tbody tr:nth-child(9) { animation-delay: 0.5s; }
.table tbody tr:nth-child(10) { animation-delay: 0.55s; }

.table tbody tr:hover {
    background-color: #f8f9fa !important;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

.badge {
    transition: all 0.2s ease;
}

.badge:hover {
    transform: scale(1.1);
}

/* Print Styles */
@media print {
    .sidebar, .topbar, .btn, form, .card-header button, .navbar, #sidebarToggle { 
        display: none !important; 
    }
    .main-content { 
        margin-left: 0 !important; 
        padding: 0 !important;
    }
    .content-wrapper { 
        padding: 20px !important; 
    }
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    .card-header {
        background-color: #f8f9fa !important;
        border-bottom: 2px solid #000 !important;
    }
    table {
        border-collapse: collapse !important;
    }
    th, td {
        border: 1px solid #000 !important;
        padding: 8px !important;
    }
    thead {
        background-color: #f0f0f0 !important;
    }
    .table-hover tbody tr:hover {
        background-color: transparent !important;
    }
    body {
        background-color: white !important;
    }
    @page {
        margin: 1cm;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
