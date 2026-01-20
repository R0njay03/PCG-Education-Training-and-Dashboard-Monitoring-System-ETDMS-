<?php
/**
 * Fix Admin User Script
 * This script will update the admin user to pcgadmin and ensure password is correct
 */

require_once 'config/database.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Fix Admin User - PCG Student Portal</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css'>
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .card { max-width: 800px; margin: 0 auto; }
    </style>
</head>
<body>
<div class='container'>
    <div class='card'>
        <div class='card-header bg-primary text-white'>
            <h3 class='mb-0'><i class='bi bi-tools'></i> Fix Admin User</h3>
        </div>
        <div class='card-body'>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    if (!$conn) {
        throw new Exception("Cannot connect to database. Please run setup.php first.");
    }
    
    echo "<h5>Step 1: Checking existing users...</h5>";
    
    // Check if old admin user exists
    $stmt = $conn->query("SELECT id, username FROM users WHERE username IN ('admin', 'pcgadmin')");
    $users = $stmt->fetchAll();
    
    if (empty($users)) {
        // No admin user exists, create it
        echo "<div class='alert alert-warning'>No admin user found. Creating new admin user...</div>";
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, email, role, rank) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['pcgadmin', $password_hash, 'System Administrator', 'admin@pcg.gov.ph', 'admin', 'Administrator']);
        echo "<div class='alert alert-success'>✓ Admin user 'pcgadmin' created successfully</div>";
    } else {
        // Admin user exists, update it
        foreach ($users as $user) {
            $user_id = $user['id'];
            $old_username = $user['username'];
            
            echo "<div class='alert alert-info'>Found user: <strong>{$old_username}</strong> (ID: {$user_id})</div>";
            
            // Update username to pcgadmin
            if ($old_username !== 'pcgadmin') {
                // Check if pcgadmin already exists
                $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = 'pcgadmin' AND id != ?");
                $check_stmt->execute([$user_id]);
                if ($check_stmt->fetch()) {
                    // pcgadmin exists, delete old admin
                    $conn->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
                    echo "<div class='alert alert-warning'>Deleted duplicate user '{$old_username}' (pcgadmin already exists)</div>";
                } else {
                    // Update username to pcgadmin
                    $update_stmt = $conn->prepare("UPDATE users SET username = 'pcgadmin' WHERE id = ?");
                    $update_stmt->execute([$user_id]);
                    echo "<div class='alert alert-success'>✓ Updated username from '{$old_username}' to 'pcgadmin'</div>";
                }
            }
            
            // Update password to ensure it's correct
            $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
            $pass_stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'pcgadmin'");
            $pass_stmt->execute([$password_hash]);
            echo "<div class='alert alert-success'>✓ Password updated for 'pcgadmin'</div>";
        }
    }
    
    // Verify the user
    echo "<h5>Step 2: Verifying admin user...</h5>";
    $stmt = $conn->prepare("SELECT id, username, full_name, role FROM users WHERE username = 'pcgadmin'");
    $stmt->execute();
    $admin_user = $stmt->fetch();
    
    if ($admin_user) {
        echo "<div class='alert alert-success'>";
        echo "<h5>✓ Admin User Verified!</h5>";
        echo "<p><strong>ID:</strong> {$admin_user['id']}</p>";
        echo "<p><strong>Username:</strong> {$admin_user['username']}</p>";
        echo "<p><strong>Full Name:</strong> {$admin_user['full_name']}</p>";
        echo "<p><strong>Role:</strong> {$admin_user['role']}</p>";
        echo "</div>";
        
        // Test password
        $test_stmt = $conn->prepare("SELECT password FROM users WHERE username = 'pcgadmin'");
        $test_stmt->execute();
        $stored_hash = $test_stmt->fetchColumn();
        
        if (password_verify('admin123', $stored_hash)) {
            echo "<div class='alert alert-success'>✓ Password verification successful!</div>";
        } else {
            echo "<div class='alert alert-danger'>✗ Password verification failed! Regenerating password...</div>";
            $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
            $conn->prepare("UPDATE users SET password = ? WHERE username = 'pcgadmin'")->execute([$new_hash]);
            echo "<div class='alert alert-success'>✓ Password regenerated and updated</div>";
        }
    } else {
        throw new Exception("Failed to create/update admin user");
    }
    
    echo "<hr>";
    echo "<div class='alert alert-success'>";
    echo "<h5>✓ Fix Complete!</h5>";
    echo "<p>You can now login with:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> pcgadmin</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<p class='mb-0'><a href='login.php' class='btn btn-primary'>Go to Login Page</a></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<h5>✗ Error</h5>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please make sure:</p>";
    echo "<ul>";
    echo "<li>MySQL is running in XAMPP</li>";
    echo "<li>Database 'pcg_student_portal' exists</li>";
    echo "<li>You have run setup.php first</li>";
    echo "</ul>";
    echo "</div>";
}

echo "</div></div></div></body></html>";
?>

