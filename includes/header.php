<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #8B5A2B;
            --primary-dark: #6B4423;
            --secondary: #D4A574;
            --accent: #C9A227;
            --dark: #2C2416;
            --light: #F5F0E8;
            --white: #FFFFFF;
            --gray: #6C757D;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: var(--light); color: var(--dark); }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background: var(--primary) !important; }
        .navbar { background: var(--white); box-shadow: 0 2px 20px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: var(--primary) !important; }
        .navbar-brand i { color: var(--accent); margin-right: 8px; }
        .nav-link { color: var(--dark) !important; font-weight: 500; margin: 0 8px; position: relative; }
        .nav-link:hover, .nav-link.active { color: var(--primary) !important; }
        .nav-link::after { content: ''; position: absolute; bottom: 0; left: 50%; width: 0; height: 2px; background: var(--primary); transition: all 0.3s; transform: translateX(-50%); }
        .nav-link:hover::after { width: 80%; }
        .cart-icon { position: relative; }
        .cart-badge { position: absolute; top: -8px; right: -8px; background: var(--accent); color: var(--dark); font-size: 0.7rem; font-weight: 600; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .hero-section { background: linear-gradient(135deg, var(--dark) 0%, var(--primary-dark) 100%); min-height: 600px; display: flex; align-items: center; position: relative; overflow: hidden; }
        .hero-content { position: relative; z-index: 2; }
        .hero-title { font-size: 3.5rem; font-weight: 700; color: var(--white); line-height: 1.2; margin-bottom: 20px; }
        .hero-subtitle { font-size: 1.2rem; color: var(--secondary); margin-bottom: 30px; }
        .hero-btn { background: var(--accent); color: var(--dark); padding: 15px 40px; font-weight: 600; border-radius: 50px; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .hero-btn:hover { background: var(--secondary); transform: translateY(-3px); box-shadow: 0 10px 30px rgba(201,162,39,0.3); }
        .hero-image { position: absolute; right: 0; top: 50%; transform: translateY(-50%); width: 50%; opacity: 0.9; }
        .section-padding { padding: 80px 0; }
        .section-title { text-align: center; margin-bottom: 50px; }
        .section-title h2 { font-size: 2.5rem; font-weight: 700; color: var(--dark); margin-bottom: 15px; }
        .section-title p { color: var(--gray); font-size: 1.1rem; }
        .product-card { background: var(--white); border-radius: 20px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: all 0.4s; height: 100%; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .product-img { height: 250px; object-fit: cover; width: 100%; }
        .product-body { padding: 20px; }
        .product-category { color: var(--primary); font-size: 0.85rem; font-weight: 500; text-transform: uppercase; }
        .product-title { font-size: 1.1rem; font-weight: 600; color: var(--dark); margin: 8px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-price { display: flex; align-items: center; gap: 10px; margin: 10px 0; }
        .current-price { font-size: 1.3rem; font-weight: 700; color: var(--primary); }
        .old-price { font-size: 1rem; color: var(--gray); text-decoration: line-through; }
        .rating { color: var(--accent); }
        .category-card { position: relative; border-radius: 20px; overflow: hidden; height: 300px; cursor: pointer; }
        .category-card img { width: 100%; height: 100%; object-fit: cover; transition: all 0.5s; }
        .category-card:hover img { transform: scale(1.1); }
        .category-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); padding: 30px; }
        .category-name { color: var(--white); font-size: 1.5rem; font-weight: 600; margin: 0; }
        .category-count { color: var(--secondary); font-size: 0.9rem; }
        .footer { background: var(--dark); color: var(--white); padding: 60px 0 20px; }
        .footer-title { font-size: 1.3rem; font-weight: 600; margin-bottom: 20px; color: var(--secondary); }
        .footer-link { color: var(--white); text-decoration: none; display: block; padding: 8px 0; transition: all 0.3s; }
        .footer-link:hover { color: var(--accent); padding-left: 5px; }
        .social-icon { width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); display: inline-flex; align-items: center; justify-content: center; color: var(--white); margin-right: 10px; transition: all 0.3s; }
        .social-icon:hover { background: var(--accent); color: var(--dark); }
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .hero-section { min-height: 500px; }
            .section-title h2 { font-size: 1.8rem; }
            .navbar-collapse { background: var(--white); padding: 20px; border-radius: 10px; margin-top: 10px; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-couch"></i><?php echo SITE_NAME; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='index.php'?'active':''; ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='categories.php'?'active':''; ?>" href="categories.php">Categories</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='products.php'?'active':''; ?>" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='stores.php'?'active':''; ?>" href="stores.php">Stores</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='gift-cards.php'?'active':''; ?>" href="gift-cards.php">Gift Cards</a></li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="search.php"><i class="fas fa-search"></i></a></li>
                <li class="nav-item"><a class="nav-link cart-icon" href="cart.php"><i class="fas fa-shopping-cart"></i><span class="cart-badge" id="cartCount"><?php echo getCartCount(); ?></span></a></li>
                <?php if (isLoggedIn()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="my-account.php"><i class="fas fa-user-circle"></i> My Account</a></li>
                        <li><a class="dropdown-item" href="orders.php"><i class="fas fa-box"></i> My Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-user"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
