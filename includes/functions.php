<?php
require_once 'config.php';

function getCategories($limit = null) {
    global $conn;
    $sql = "SELECT * FROM categories WHERE status = 1 ORDER BY name ASC";
    if ($limit) $sql .= " LIMIT " . (int)$limit;
    return $conn->query($sql);
}

function getCategoryBySlug($slug) {
    global $conn;
    $slug = sanitize($slug);
    $result = $conn->query("SELECT * FROM categories WHERE slug = '$slug' AND status = 1 LIMIT 1");
    return $result->fetch_assoc();
}

function getProducts($filters = [], $limit = null, $offset = 0) {
    global $conn;
    $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 1";
    
    if (!empty($filters['category'])) {
        $sql .= " AND p.category_id = " . (int)$filters['category'];
    }
    if (!empty($filters['min_price'])) {
        $sql .= " AND COALESCE(p.discount_price, p.price) >= " . (float)$filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $sql .= " AND COALESCE(p.discount_price, p.price) <= " . (float)$filters['max_price'];
    }
    if (!empty($filters['featured'])) {
        $sql .= " AND p.featured = 1";
    }
    if (!empty($filters['search'])) {
        $search = sanitize($filters['search']);
        $sql .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    if ($limit) $sql .= " LIMIT $offset, " . (int)$limit;
    
    return $conn->query($sql);
}

function getProductBySlug($slug) {
    global $conn;
    $slug = sanitize($slug);
    $result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = '$slug' AND p.status = 1 LIMIT 1");
    return $result->fetch_assoc();
}

function getProductById($id) {
    global $conn;
    $id = (int)$id;
    $result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = $id LIMIT 1");
    return $result->fetch_assoc();
}

function getFeaturedProducts($limit = 8) {
    global $conn;
    $limit = (int)$limit;
    return $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.featured = 1 AND p.status = 1 ORDER BY p.rating DESC LIMIT $limit");
}

function getRelatedProducts($category_id, $exclude_id, $limit = 4) {
    global $conn;
    $category_id = (int)$category_id;
    $exclude_id = (int)$exclude_id;
    $limit = (int)$limit;
    return $conn->query("SELECT * FROM products WHERE category_id = $category_id AND id != $exclude_id AND status = 1 ORDER BY RAND() LIMIT $limit");
}

function getUserById($id) {
    global $conn;
    $id = (int)$id;
    $result = $conn->query("SELECT * FROM users WHERE id = $id LIMIT 1");
    return $result->fetch_assoc();
}

function getUserOrders($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    return $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
}

function getOrderById($order_id, $user_id = null) {
    global $conn;
    $order_id = (int)$order_id;
    $sql = "SELECT * FROM orders WHERE id = $order_id";
    if ($user_id) $sql .= " AND user_id = " . (int)$user_id;
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function getOrderItems($order_id) {
    global $conn;
    $order_id = (int)$order_id;
    return $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
}

function getStores() {
    global $conn;
    return $conn->query("SELECT * FROM stores WHERE status = 1 ORDER BY name ASC");
}

function getStoreById($id) {
    global $conn;
    $id = (int)$id;
    $result = $conn->query("SELECT * FROM stores WHERE id = $id LIMIT 1");
    return $result->fetch_assoc();
}

function addToCart($user_id, $product_id, $quantity = 1) {
    global $conn;
    $user_id = (int)$user_id;
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;
    
    $check = $conn->query("SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $new_qty = $row['quantity'] + $quantity;
        $conn->query("UPDATE cart SET quantity = $new_qty WHERE id = {$row['id']}");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
    }
    return true;
}

function getCartItems($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    return $conn->query("SELECT c.*, p.name, p.slug, p.price, p.discount_price, p.main_image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");
}

function getCartTotal($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $result = $conn->query("SELECT SUM(c.quantity * COALESCE(p.discount_price, p.price)) as total FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");
    $row = $result->fetch_assoc();
    return $row['total'] ?: 0;
}

function updateCartQuantity($cart_id, $quantity) {
    global $conn;
    $cart_id = (int)$cart_id;
    $quantity = (int)$quantity;
    if ($quantity <= 0) {
        $conn->query("DELETE FROM cart WHERE id = $cart_id");
    } else {
        $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id");
    }
    return true;
}

function removeFromCart($cart_id) {
    global $conn;
    $cart_id = (int)$cart_id;
    return $conn->query("DELETE FROM cart WHERE id = $cart_id");
}

function clearCart($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    return $conn->query("DELETE FROM cart WHERE user_id = $user_id");
}

function createOrder($data) {
    global $conn;
    $order_number = generateOrderNumber();
    $user_id = (int)$data['user_id'];
    $total = (float)$data['total_amount'];
    $final = (float)$data['final_amount'];
    $payment = sanitize($data['payment_method']);
    
    $sql = "INSERT INTO orders (order_number, user_id, total_amount, final_amount, payment_method, 
            shipping_name, shipping_email, shipping_phone, shipping_address, shipping_city, 
            shipping_state, shipping_pincode, notes) 
            VALUES ('$order_number', $user_id, $total, $final, '$payment', 
            '{$data['shipping_name']}', '{$data['shipping_email']}', '{$data['shipping_phone']}', 
            '{$data['shipping_address']}', '{$data['shipping_city']}', '{$data['shipping_state']}', 
            '{$data['shipping_pincode']}', '{$data['notes']}')";
    
    if ($conn->query($sql)) {
        return $conn->insert_id;
    }
    return false;
}

function addOrderItem($order_id, $item) {
    global $conn;
    $order_id = (int)$order_id;
    $product_id = (int)$item['product_id'];
    $qty = (int)$item['quantity'];
    $unit_price = (float)$item['unit_price'];
    $total = (float)$item['total_price'];
    
    $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, unit_price, total_price) 
            VALUES ($order_id, $product_id, '{$item['name']}', '{$item['image']}', $qty, $unit_price, $total)";
    return $conn->query($sql);
}

function getDashboardStats() {
    global $conn;
    $stats = [];
    
    $result = $conn->query("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $result->fetch_assoc()['total'];
    
    $result = $conn->query("SELECT COUNT(*) as total FROM orders");
    $stats['total_orders'] = $result->fetch_assoc()['total'];
    
    $result = $conn->query("SELECT SUM(final_amount) as total FROM orders WHERE status != 'cancelled'");
    $stats['total_sales'] = $result->fetch_assoc()['total'] ?: 0;
    
    $result = $conn->query("SELECT COUNT(*) as total FROM products");
    $stats['total_products'] = $result->fetch_assoc()['total'];
    
    $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
    $stats['recent_orders'] = $result;
    
    return $stats;
}

function getGiftCardByCode($code) {
    global $conn;
    $code = sanitize($code);
    $result = $conn->query("SELECT * FROM gift_cards WHERE card_code = '$code' AND status = 'active' AND (expiry_date IS NULL OR expiry_date >= CURDATE()) LIMIT 1");
    return $result->fetch_assoc();
}

function redeemGiftCard($card_id, $user_id) {
    global $conn;
    $card_id = (int)$card_id;
    $user_id = (int)$user_id;
    return $conn->query("UPDATE gift_cards SET status = 'redeemed', redeemed_at = NOW(), redeemed_by = $user_id WHERE id = $card_id");
}
?>
