<?php
/**
 * XAMPP Installation Verification
 * Checks if XAMPP MySQL is installed and provides startup instructions
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>XAMPP Verification - PCG Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .card { max-width: 900px; margin: 0 auto; }
        .file-check { padding: 10px; margin: 5px 0; border-radius: 5px; }
        .exists { background: #d1e7dd; border-left: 4px solid #198754; }
        .missing { background: #f8d7da; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><i class="bi bi-search"></i> XAMPP Installation Verification</h3>
        </div>
        <div class="card-body">
            <h5>Checking XAMPP Installation...</h5>
            
            <?php
            $xampp_paths = [
                'C:\\xampp',
                'D:\\xampp',
                'C:\\Program Files\\xampp',
                'C:\\Program Files (x86)\\xampp'
            ];
            
            $found_xampp = false;
            $xampp_path = '';
            
            foreach ($xampp_paths as $path) {
                if (file_exists($path) && is_dir($path)) {
                    $found_xampp = true;
                    $xampp_path = $path;
                    break;
                }
            }
            
            if ($found_xampp) {
                echo "<div class='alert alert-success'>";
                echo "<i class='bi bi-check-circle'></i> <strong>XAMPP Found!</strong><br>";
                echo "Location: <code>$xampp_path</code>";
                echo "</div>";
                
                // Check for MySQL
                $mysql_path = $xampp_path . '\\mysql';
                $mysql_bin = $mysql_path . '\\bin';
                $mysqld_exe = $mysql_bin . '\\mysqld.exe';
                $xampp_control = $xampp_path . '\\xampp-control.exe';
                
                echo "<h6 class='mt-3'>Checking MySQL Components:</h6>";
                
                $checks = [
                    'MySQL Directory' => $mysql_path,
                    'MySQL Bin Directory' => $mysql_bin,
                    'MySQL Server (mysqld.exe)' => $mysqld_exe,
                    'XAMPP Control Panel' => $xampp_control
                ];
                
                $all_found = true;
                foreach ($checks as $name => $file) {
                    $exists = file_exists($file);
                    $all_found = $all_found && $exists;
                    $class = $exists ? 'exists' : 'missing';
                    $icon = $exists ? 'bi-check-circle text-success' : 'bi-x-circle text-danger';
                    echo "<div class='file-check $class'>";
                    echo "<i class='bi $icon'></i> <strong>$name:</strong> ";
                    if ($exists) {
                        echo "<code>$file</code>";
                    } else {
                        echo "<span class='text-danger'>Not Found</span>";
                    }
                    echo "</div>";
                }
                
                if ($all_found) {
                    echo "<div class='alert alert-info mt-3'>";
                    echo "<h6><i class='bi bi-info-circle'></i> How to Start MySQL:</h6>";
                    echo "<ol>";
                    echo "<li>Open: <code>$xampp_control</code></li>";
                    echo "<li>Click <strong>Start</strong> button next to MySQL</li>";
                    echo "<li>Wait for MySQL status to show <span class='badge bg-success'>Running</span></li>";
                    echo "</ol>";
                    echo "<p class='mb-0'>";
                    echo "<a href='file:///$xampp_control' class='btn btn-primary' onclick='return confirm(\"This will open XAMPP Control Panel. Continue?\");'>";
                    echo "<i class='bi bi-play-circle'></i> Open XAMPP Control Panel</a>";
                    echo "</p>";
                    echo "</div>";
                    
                    // Alternative: Command line method
                    echo "<div class='alert alert-warning mt-3'>";
                    echo "<h6><i class='bi bi-terminal'></i> Alternative: Start MySQL via Command Line</h6>";
                    echo "<p>If XAMPP Control Panel doesn't work, try this:</p>";
                    echo "<ol>";
                    echo "<li>Open <strong>Command Prompt as Administrator</strong></li>";
                    echo "<li>Navigate to: <code>cd \"$mysql_bin\"</code></li>";
                    echo "<li>Run: <code>mysqld.exe --install</code> (if not already installed as service)</li>";
                    echo "<li>Run: <code>net start mysql</code></li>";
                    echo "</ol>";
                    echo "<p class='mb-0 small text-muted'>Note: You may need to run Command Prompt as Administrator</p>";
                    echo "</div>";
                }
                
            } else {
                echo "<div class='alert alert-danger'>";
                echo "<i class='bi bi-x-circle'></i> <strong>XAMPP Not Found!</strong><br>";
                echo "Could not find XAMPP in common installation locations:<br>";
                echo "<ul>";
                foreach ($xampp_paths as $path) {
                    echo "<li><code>$path</code></li>";
                }
                echo "</ul>";
                echo "<p><strong>If XAMPP is installed in a different location:</strong></p>";
                echo "<ol>";
                echo "<li>Open XAMPP Control Panel manually</li>";
                echo "<li>Or navigate to your XAMPP installation folder</li>";
                echo "<li>Look for <code>xampp-control.exe</code></li>";
                echo "</ol>";
                echo "</div>";
            }
            ?>
            
            <hr>
            
            <div class="alert alert-info">
                <h6><i class="bi bi-lightbulb"></i> Quick Checklist:</h6>
                <ul class="mb-0">
                    <li>✓ XAMPP is installed</li>
                    <li>✓ MySQL files exist</li>
                    <li>✓ XAMPP Control Panel exists</li>
                    <li>→ <strong>Next:</strong> Start MySQL in XAMPP Control Panel</li>
                    <li>→ <strong>Then:</strong> Run <a href="check_mysql.php">MySQL Connection Test</a></li>
                    <li>→ <strong>Finally:</strong> Run <a href="setup.php">Database Setup</a></li>
                </ul>
            </div>
            
            <div class="d-grid gap-2 mt-4">
                <a href="check_mysql.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-repeat"></i> Test MySQL Connection
                </a>
                <a href="start_mysql_guide.php" class="btn btn-secondary">
                    <i class="bi bi-book"></i> View Detailed Startup Guide
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

