<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --primary: #8B5A2B; --primary-dark: #6B4423; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; }
        .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh; background: var(--primary-dark); color: white; z-index: 1000; overflow-y: auto; }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand { font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; }
        .sidebar-menu { list-style: none; padding: 20px 0; }
        .sidebar-menu li { margin: 5px 0; }
        .sidebar-menu a { display: flex; align-items: center; padding: 12px 20px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--primary); color: white; border-left: 4px solid #fff; }
        .sidebar-menu i { width: 25px; margin-right: 10px; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .content-wrapper { padding: 30px; }
        .stat-card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: all 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .stat-value { font-size: 2rem; font-weight: 700; margin: 10px 0; }
        .stat-label { color: #6c757d; font-size: 0.9rem; }
        .table-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); overflow: hidden; }
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">
        <a href="index.php" class="sidebar-brand"><i class="fas fa-couch"></i> Admin Panel</a>
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='index.php'?'active':''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='categories.php'?'active':''; ?>"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='products.php'?'active':''; ?>"><i class="fas fa-box-open"></i> Products</a></li>
        <li><a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='orders.php'?'active':''; ?>"><i class="fas fa-shopping-cart"></i> Orders</a></li>
        <li><a href="customers.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='customers.php'?'active':''; ?>"><i class="fas fa-users"></i> Customers</a></li>
        <li><a href="gift-cards.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='gift-cards.php'?'active':''; ?>"><i class="fas fa-gift"></i> Gift Cards</a></li>
        <li><a href="stores.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='stores.php'?'active':''; ?>"><i class="fas fa-store"></i> Stores</a></li>
        <li><a href="reports.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='reports.php'?'active':''; ?>"><i class="fas fa-chart-bar"></i> Reports</a></li>
        <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>
<div class="main-content">
    <div class="topbar">
        <button class="btn btn-sm btn-outline-primary d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <div class="d-flex align-items-center">
            <span class="me-3"><i class="fas fa-user-circle"></i> Welcome, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
        </div>
    </div>
    <div class="content-wrapper">
