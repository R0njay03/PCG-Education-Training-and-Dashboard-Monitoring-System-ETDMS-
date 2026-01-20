<?php
/**
 * MySQL Connection Diagnostic Tool
 * This script helps diagnose MySQL connection issues
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>MySQL Connection Diagnostic - PCG Student Portal</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css'>
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .card { max-width: 900px; margin: 0 auto; }
        .status-ok { color: #198754; }
        .status-error { color: #dc3545; }
    </style>
</head>
<body>
<div class='container'>
    <div class='card'>
        <div class='card-header bg-primary text-white'>
            <h3 class='mb-0'><i class='bi bi-database'></i> MySQL Connection Diagnostic</h3>
        </div>
        <div class='card-body'>";

// Test configuration
$host = "localhost";
$username = "root";
$password = "";
$db_name = "pcg_student_portal";
$port = 3306;

echo "<h5>Step 1: Checking MySQL Server Connection...</h5>";

// Test 1: Try to connect to MySQL server (without database)
try {
    $conn = new PDO("mysql:host=$host;port=$port", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='alert alert-success'>";
    echo "<i class='bi bi-check-circle status-ok'></i> <strong>✓ MySQL Server is running and accessible</strong><br>";
    echo "Connected to MySQL server at <code>$host:$port</code>";
    echo "</div>";
    
    // Get MySQL version
    $version = $conn->query("SELECT VERSION()")->fetchColumn();
    echo "<div class='alert alert-info'>MySQL Version: <strong>$version</strong></div>";
    
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='bi bi-x-circle status-error'></i> <strong>✗ Cannot connect to MySQL Server</strong><br>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br><br>";
    echo "<strong>Possible Causes:</strong><br>";
    echo "<ul>";
    echo "<li><strong>MySQL is not running</strong> - Start MySQL in XAMPP Control Panel</li>";
    echo "<li><strong>Wrong port</strong> - MySQL might be on a different port (check XAMPP MySQL config)</li>";
    echo "<li><strong>Firewall blocking</strong> - Windows Firewall might be blocking MySQL</li>";
    echo "<li><strong>MySQL service not started</strong> - Check Windows Services</li>";
    echo "</ul>";
    echo "<strong>Solutions:</strong><br>";
    echo "<ol>";
    echo "<li>Open <strong>XAMPP Control Panel</strong></li>";
    echo "<li>Click <strong>Start</strong> button next to MySQL</li>";
    echo "<li>Wait until MySQL status shows <span class='badge bg-success'>Running</span></li>";
    echo "<li>If MySQL won't start, check the error log in XAMPP</li>";
    echo "<li>Try running this diagnostic again</li>";
    echo "</ol>";
    echo "<p class='mb-0 mt-3'>";
    echo "<a href='verify_xampp.php' class='btn btn-info'>Verify XAMPP Installation</a> ";
    echo "<a href='start_mysql_guide.php' class='btn btn-primary'>Detailed Startup Guide</a>";
    echo "</p>";
    echo "</div>";
    echo "</div></div></div></body></html>";
    exit();
}

// Test 2: Check if database exists
echo "<h5>Step 2: Checking Database...</h5>";
try {
    $databases = $conn->query("SHOW DATABASES LIKE '$db_name'")->fetchAll();
    if (count($databases) > 0) {
        echo "<div class='alert alert-success'>";
        echo "<i class='bi bi-check-circle status-ok'></i> <strong>✓ Database '$db_name' exists</strong>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-warning'>";
        echo "<i class='bi bi-exclamation-triangle'></i> <strong>⚠ Database '$db_name' does not exist</strong><br>";
        echo "You need to run <a href='setup.php' class='alert-link'>setup.php</a> to create the database.";
        echo "</div>";
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error checking database: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Test 3: Try to connect to the specific database
echo "<h5>Step 3: Testing Database Connection...</h5>";
try {
    $db_conn = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4", $username, $password);
    $db_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='alert alert-success'>";
    echo "<i class='bi bi-check-circle status-ok'></i> <strong>✓ Successfully connected to database '$db_name'</strong>";
    echo "</div>";
    
    // Check tables
    $tables = $db_conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<div class='alert alert-info'>";
    echo "<strong>Tables found:</strong> " . count($tables) . "<br>";
    if (count($tables) > 0) {
        echo "<small>" . implode(", ", $tables) . "</small>";
    }
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='alert alert-warning'>";
    echo "<i class='bi bi-exclamation-triangle'></i> <strong>⚠ Cannot connect to database '$db_name'</strong><br>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br><br>";
    echo "This is normal if the database hasn't been created yet. Run <a href='setup.php' class='alert-link'>setup.php</a> to create it.";
    echo "</div>";
}

// Test 4: Check configuration file
echo "<h5>Step 4: Checking Configuration...</h5>";
$config_file = __DIR__ . '/config/database.php';
if (file_exists($config_file)) {
    echo "<div class='alert alert-success'>";
    echo "<i class='bi bi-check-circle status-ok'></i> <strong>✓ Configuration file exists</strong><br>";
    echo "File: <code>config/database.php</code>";
    echo "</div>";
    
    // Read and display config (without password)
    $config_content = file_get_contents($config_file);
    preg_match('/host\s*=\s*["\']([^"\']+)["\']/', $config_content, $host_match);
    preg_match('/db_name\s*=\s*["\']([^"\']+)["\']/', $config_content, $db_match);
    preg_match('/username\s*=\s*["\']([^"\']+)["\']/', $config_content, $user_match);
    
    echo "<div class='alert alert-info'>";
    echo "<strong>Current Configuration:</strong><br>";
    echo "<small>";
    echo "Host: <code>" . ($host_match[1] ?? 'not found') . "</code><br>";
    echo "Database: <code>" . ($db_match[1] ?? 'not found') . "</code><br>";
    echo "Username: <code>" . ($user_match[1] ?? 'not found') . "</code><br>";
    echo "Password: <code>***</code>";
    echo "</small>";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger'>";
    echo "<i class='bi bi-x-circle status-error'></i> <strong>✗ Configuration file not found</strong><br>";
    echo "File: <code>config/database.php</code>";
    echo "</div>";
}

echo "<hr>";
echo "<div class='alert alert-info'>";
echo "<h5>Next Steps:</h5>";
echo "<ol>";
echo "<li>If MySQL is not running, start it in XAMPP Control Panel</li>";
echo "<li>If database doesn't exist, run <a href='setup.php' class='alert-link'>setup.php</a></li>";
echo "<li>If connection still fails, check XAMPP MySQL error logs</li>";
echo "<li>Verify MySQL port (default is 3306) in XAMPP MySQL config</li>";
echo "</ol>";
echo "<p class='mb-0'>";
echo "<a href='setup.php' class='btn btn-primary'>Run Database Setup</a> ";
echo "<a href='login.php' class='btn btn-secondary'>Go to Login</a>";
echo "</p>";
echo "</div>";

echo "</div></div></div></body></html>";
?>

