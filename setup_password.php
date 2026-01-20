<?php
/**
 * Password Setup Script
 * Run this script to generate a new password hash for the admin user
 */

require_once 'config/database.php';

$new_password = 'admin1234'; // Change this to your desired password

echo "Generating password hash for: " . $new_password . "\n";
$hash = password_hash($new_password, PASSWORD_DEFAULT);
echo "Generated hash: " . $hash . "\n\n";

// Update database
try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'pcgadmin'");
    $result = $stmt->execute([$hash]);
    
    if ($result) {
        echo "Password updated successfully in database!\n";
    } else {
        echo "Error updating password in database.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nYou can now login with:\n";
echo "Username: pcgadmin\n";
echo "Password: " . $new_password . "\n";
?>

