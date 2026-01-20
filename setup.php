<?php
/**
 * Database Setup Script
 * Run this script to create the database and import schema
 */

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$db_name = "pcg_student_portal";

echo "<!DOCTYPE html>
<html>
<head>
    <title>PCG Student Portal - Setup</title>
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
            <h3 class='mb-0'><i class='bi bi-gear'></i> PCG Student Portal - Database Setup</h3>
        </div>
        <div class='card-body'>";

try {
    // Step 1: Connect to MySQL (without database)
    echo "<h5>Step 1: Connecting to MySQL...</h5>";
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='alert alert-success'>✓ Connected to MySQL server</div>";

    // Step 2: Create database if it doesn't exist
    echo "<h5>Step 2: Creating database...</h5>";
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='alert alert-success'>✓ Database '$db_name' created or already exists</div>";

    // Step 3: Select the database
    $conn->exec("USE `$db_name`");
    echo "<div class='alert alert-success'>✓ Database selected</div>";

    // Step 4: Read and execute schema file
    echo "<h5>Step 3: Importing database schema...</h5>";
    $schema_file = __DIR__ . '/database/schema.sql';
    
    if (!file_exists($schema_file)) {
        throw new Exception("Schema file not found: $schema_file");
    }

    $sql = file_get_contents($schema_file);
    
    // Remove CREATE DATABASE and USE statements from schema (already handled)
    $sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
    $sql = preg_replace('/USE.*?;/i', '', $sql);
    
    // Split by semicolons and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $executed = 0;
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            try {
                $conn->exec($statement);
                $executed++;
            } catch (PDOException $e) {
                // Ignore errors for existing tables/records
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate entry') === false) {
                    echo "<div class='alert alert-warning'>Warning: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
            }
        }
    }
    
    echo "<div class='alert alert-success'>✓ Executed $executed SQL statements</div>";

    // Step 5: Verify tables were created
    echo "<h5>Step 4: Verifying tables...</h5>";
    $tables = ['users', 'students', 'training_programs', 'training_categories', 'student_training', 'training_schedules'];
    $created_tables = [];
    
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $created_tables[] = $table;
            echo "<div class='alert alert-success'>✓ Table '$table' exists</div>";
        } else {
            echo "<div class='alert alert-danger'>✗ Table '$table' not found</div>";
        }
    }

    // Step 6: Check for admin user
    echo "<h5>Step 5: Verifying admin user...</h5>";
    $stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE username = 'pcgadmin'");
    $admin_exists = $stmt->fetch()['count'] > 0;
    
    if ($admin_exists) {
        echo "<div class='alert alert-success'>✓ Admin user exists</div>";
    } else {
        // Create admin user
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->exec("INSERT INTO users (username, password, full_name, email, role, rank) VALUES 
            ('pcgadmin', '$admin_password', 'System Administrator', 'admin@pcg.gov.ph', 'admin', 'Administrator')");
        echo "<div class='alert alert-success'>✓ Admin user created</div>";
    }

    echo "<hr>";
    echo "<div class='alert alert-success'><h5>✓ Setup Complete!</h5>";
    echo "<p><strong>Database:</strong> $db_name</p>";
    echo "<p><strong>Tables Created:</strong> " . count($created_tables) . " / " . count($tables) . "</p>";
    echo "<p><strong>Default Login:</strong></p>";
    echo "<ul>";
    echo "<li>Username: <strong>pcgadmin</strong></li>";
    echo "<li>Password: <strong>admin123</strong></li>";
    echo "</ul>";
    echo "<p class='mb-0'><a href='login.php' class='btn btn-primary'>Go to Login Page</a></p>";
    echo "</div>";

} catch (PDOException $e) {
    $error_msg = $e->getMessage();
    echo "<div class='alert alert-danger'>";
    echo "<h5>✗ Database Error</h5>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($error_msg) . "</p>";
    
    // Check for specific error types
    if (strpos($error_msg, '2002') !== false || strpos($error_msg, 'actively refused') !== false) {
        echo "<div class='alert alert-warning mt-3'>";
        echo "<h6><i class='bi bi-exclamation-triangle'></i> MySQL is Not Running!</h6>";
        echo "<p>The error 'target machine actively refused it' means MySQL is not running.</p>";
        echo "<p><strong>To fix this:</strong></p>";
        echo "<ol>";
        echo "<li>Open <strong>XAMPP Control Panel</strong></li>";
        echo "<li>Click <strong>Start</strong> button next to MySQL</li>";
        echo "<li>Wait until MySQL status shows <span class='badge bg-success'>Running</span></li>";
        echo "<li>Then refresh this page or click the button below</li>";
        echo "</ol>";
        echo "<p class='mb-0'>";
        echo "<a href='start_mysql_guide.php' class='btn btn-primary'>Detailed MySQL Startup Guide</a> ";
        echo "<a href='check_mysql.php' class='btn btn-secondary'>Test Connection</a>";
        echo "</p>";
        echo "</div>";
    }
    
    echo "<p><strong>Other Possible Solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure MySQL is running in XAMPP</li>";
    echo "<li>Check database credentials in setup.php (host, username, password)</li>";
    echo "<li>Verify MySQL port (default is 3306) is not blocked</li>";
    echo "<li>Check if another MySQL service is running and conflicting</li>";
    echo "</ul>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<h5>✗ Setup Error</h5>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "</div></div></div></body></html>";
?>

