<<<<<<< HEAD
# Online Furniture Store Management System

A complete, responsive, full-featured furniture e-commerce website with admin panel built using PHP, MySQL, Bootstrap 5, and JavaScript.

## Features

### Customer Features
- **Home Page**: Hero banner, featured products, categories, testimonials, promotions
- **Product Browsing**: Categories, filters (price, search), grid layout
- **Product Details**: Multiple images, specifications, reviews, related products
- **Shopping Cart**: Add/remove items, quantity updates, persistent cart
- **Checkout**: Customer details, address, payment method (COD/Online)
- **User Account**: Registration, login, profile management, order history
- **Gift Cards**: Purchase digital gift cards
- **Store Locator**: Find physical stores with Google Maps
- **Search**: Full-text product search

### Admin Features
- **Dashboard**: Statistics, recent orders, quick actions
- **Category Management**: Add, edit, delete product categories
- **Product Management**: CRUD operations with image upload
- **Order Management**: View orders, update status, view invoices
- **Customer Management**: View customer list and order history
- **Gift Card Management**: Create and manage gift cards
- **Store Management**: Manage physical store locations

### Reports System (8 Types)
1. Sales Report - Daily sales summary
2. Customer Registration Report - New user signups
3. Product Sales Report - Best selling products
4. Order Report - Complete order details
5. Payment Report - Payment method breakdown
6. Category-wise Sales Report - Sales by category
7. Daily Revenue Report - Daily financial summary
8. Monthly Revenue Report - Monthly aggregated data

All reports include:
- Date range filtering
- Export to PDF (print functionality)
- Grand totals and summaries

### Billing System
- Automatic invoice generation
- Printable invoice with:
  - Company and customer details
  - Itemized product list
  - Pricing breakdown
  - Order number and date
  - Print button

## Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (for local development)

### Steps

1. **Clone or Download** the project to your web server directory
   ```
   d:/ONLINE FURNITURE SYSTEM/
   ```

2. **Import Database**
   - Open phpMyAdmin
   - Create database `furniture_store`
   - Import `database.sql` file
   - Or run: `mysql -u root -p furniture_store < database.sql`

3. **Configure Database Connection**
   Edit `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'furniture_store');
   ```

4. **Set Permissions** (Linux/Mac)
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/products/
   chmod 755 uploads/categories/
   ```

5. **Access the Website**
   - Customer: `http://localhost/ONLINE%20FURNITURE%20SYSTEM/`
   - Admin: `http://localhost/ONLINE%20FURNITURE%20SYSTEM/admin/`

## Default Login Credentials

### Admin
- Username: `admin`
- Password: `password`

### Customer
- Register a new account at `/register.php`

## Project Structure
```
ONLINE FURNITURE SYSTEM/
├── admin/                  # Admin panel
│   ├── includes/          # Admin header, footer, config
│   ├── categories.php     # Category management
│   ├── products.php       # Product management
│   ├── orders.php         # Order management
│   ├── customers.php      # Customer management
│   ├── gift-cards.php     # Gift card management
│   ├── stores.php         # Store management
│   ├── reports.php        # All 8 report types
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login
│   └── logout.php
├── ajax/                   # AJAX handlers
│   └── cart-count.php
├── includes/               # Core PHP files
│   ├── config.php         # Database config
│   ├── functions.php      # Helper functions
│   ├── header.php         # Site header
│   └── footer.php         # Site footer
├── uploads/                # File uploads
│   ├── products/          # Product images
│   └── categories/        # Category images
├── index.php              # Home page
├── categories.php         # Categories page
├── products.php           # Products listing
├── product-details.php    # Single product
├── cart.php               # Shopping cart
├── checkout.php           # Checkout process
├── my-account.php         # User profile
├── orders.php             # Order history
├── invoice.php            # Print invoice
├── gift-cards.php         # Gift cards
├── stores.php             # Store locations
├── search.php             # Product search
├── login.php              # Customer login
├── register.php           # Customer registration
├── logout.php             # Logout
└── database.sql           # Database schema
```

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, Font Awesome 6, Google Fonts
- **Backend**: PHP 8.x (Core PHP, no framework)
- **Database**: MySQL with PDO/mysqli
- **Design**: Mobile-first responsive design

## Key Features

### Security
- Password hashing with bcrypt
- SQL injection prevention (prepared statements)
- XSS protection with htmlspecialchars
- Session-based authentication

### Responsive Design
- Mobile-first approach
- Bootstrap 5 grid system
- Responsive images and tables
- Touch-friendly interface

### Database Tables
- `users` - Customer accounts
- `admin` - Administrator accounts
- `categories` - Product categories
- `products` - Product catalog
- `orders` - Customer orders
- `order_items` - Order line items
- `cart` - Shopping cart persistence
- `gift_cards` - Gift card management
- `stores` - Physical store locations
- `reviews` - Product reviews

## Customization

### Changing Colors
Edit CSS variables in `includes/header.php`:
```css
:root {
    --primary: #8B5A2B;       /* Main brand color */
    --primary-dark: #6B4423;  /* Darker shade */
    --secondary: #D4A574;   /* Secondary */
    --accent: #C9A227;        /* Accent */
}
```

### Adding Payment Methods
Edit `checkout.php` to integrate payment gateways like Stripe, PayPal, etc.

### Email Notifications
Configure SMTP in `includes/functions.php` for order confirmations.

## License
This project is open source and available for personal and commercial use.

## Support
For issues or questions, please contact support.

---

**Created**: April 2026
**Version**: 1.0.0
=======
# ONLINE-FURNITURE-SYSTEM
Online Furniture Shopping System
>>>>>>> f7a339964d1d48cfe0173abecb4d69eeb5e736ec
