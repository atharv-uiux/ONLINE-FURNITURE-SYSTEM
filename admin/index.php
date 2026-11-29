<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

$stats = getDashboardStats();
$recent_orders = $stats['recent_orders'];
?>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">Total Users</p>
                    <h3 class="stat-value"><?php echo number_format($stats['total_users']); ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <a href="customers.php" class="text-decoration-none">View Details <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">Total Orders</p>
                    <h3 class="stat-value"><?php echo number_format($stats['total_orders']); ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
            <a href="orders.php" class="text-decoration-none">View Details <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">Total Sales</p>
                    <h3 class="stat-value"><?php echo formatPrice($stats['total_sales']); ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <a href="reports.php" class="text-decoration-none">View Reports <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label">Products</p>
                    <h3 class="stat-value"><?php echo number_format($stats['total_products']); ?></h3>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <a href="products.php" class="text-decoration-none">Manage <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="table-card">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Orders</h5>
                <a href="orders.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $recent_orders->fetch_assoc()): 
                            $status_colors = ['pending'=>'warning', 'processing'=>'info', 'shipped'=>'primary', 'delivered'=>'success', 'cancelled'=>'danger'];
                        ?>
                        <tr>
                            <td><a href="orders.php?view=<?php echo $order['id']; ?>" class="fw-bold text-decoration-none"><?php echo $order['order_number']; ?></a></td>
                            <td>
                                <?php 
                                $user = $conn->query("SELECT full_name FROM users WHERE id = {$order['user_id']}")->fetch_assoc();
                                echo $user['full_name'] ?? 'Guest';
                                ?>
                            </td>
                            <td class="fw-bold"><?php echo formatPrice($order['final_amount']); ?></td>
                            <td><span class="badge bg-<?php echo $status_colors[$order['status']]; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="table-card p-4">
            <h5 class="fw-bold mb-4">Quick Actions</h5>
            <div class="list-group">
                <a href="products.php?action=add" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-plus text-success me-2"></i> Add Product</span>
                    <i class="fas fa-chevron-right text-muted small"></i>
                </a>
                <a href="categories.php?action=add" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-tag text-primary me-2"></i> Add Category</span>
                    <i class="fas fa-chevron-right text-muted small"></i>
                </a>
                <a href="stores.php?action=add" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-store text-info me-2"></i> Add Store</span>
                    <i class="fas fa-chevron-right text-muted small"></i>
                </a>
                <a href="reports.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-chart-bar text-warning me-2"></i> View Reports</span>
                    <i class="fas fa-chevron-right text-muted small"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
