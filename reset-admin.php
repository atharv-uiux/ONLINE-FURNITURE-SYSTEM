<?php
// Admin Password Reset Script
// Run this file to reset admin password to: admin / admin123

require_once 'includes/config.php';

$username = 'admin';
$password = 'admin123';
$email = 'admin@furniturestore.com';
$full_name = 'Administrator';

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Generated Hash: $hash\n\n";

// Check if admin exists
$result = $conn->query("SELECT id FROM admin WHERE username = '$username'");

if ($result->num_rows > 0) {
    // Update existing admin
    $conn->query("UPDATE admin SET password = '$hash' WHERE username = '$username'");
    echo "✓ Admin password updated successfully!\n";
} else {
    // Create new admin
    $conn->query("INSERT INTO admin (username, password, email, full_name) VALUES ('$username', '$hash', '$email', '$full_name')");
    echo "✓ Admin user created successfully!\n";
}

echo "\nLogin Credentials:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
echo "\nDelete this file after use for security!\n";
?>
