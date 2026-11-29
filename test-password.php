<?php
// Password Verification Test
$password = 'admin123';
$hash = '$2y$10$vNkWPJXlHmRrzwDvR6uOiu9yyXT4.jMcG3.Hsa6FtwzR7CJG78pWe';

echo "Testing password verification...<br><br>";
echo "Password: $password<br>";
echo "Hash: $hash<br><br>";

if (password_verify($password, $hash)) {
    echo "✅ SUCCESS! Password verification works!<br><br>";
    echo "You can now login with:<br>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br>";
} else {
    echo "❌ FAILED! Password does not match hash.<br>";
}

echo "<br><a href='admin/login.php'>Go to Admin Login</a> | <a href='javascript:history.back()'>Back</a>";
?>
