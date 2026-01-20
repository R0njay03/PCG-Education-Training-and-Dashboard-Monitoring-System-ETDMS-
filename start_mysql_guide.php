<?php
/**
 * MySQL Startup Guide
 * Helps users start MySQL in XAMPP
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>MySQL Startup Guide - PCG Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .card { max-width: 900px; margin: 0 auto; }
        .step-box { background: #fff; border-left: 4px solid #0d6efd; padding: 15px; margin: 15px 0; }
        .step-number { background: #0d6efd; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 10px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h3 class="mb-0"><i class="bi bi-exclamation-triangle"></i> MySQL Not Running</h3>
        </div>
        <div class="card-body">
            <div class="alert alert-warning">
                <h5><i class="bi bi-info-circle"></i> MySQL Service is Not Running</h5>
                <p class="mb-0">The error "target machine actively refused it" means MySQL is not running. Follow the steps below to start it.</p>
            </div>

            <h4 class="mt-4 mb-3">How to Start MySQL in XAMPP</h4>

            <div class="step-box">
                <div>
                    <span class="step-number">1</span>
                    <strong>Open XAMPP Control Panel</strong>
                </div>
                <p class="mt-2 ms-5">
                    <i class="bi bi-folder"></i> Navigate to: <code>C:\xampp\xampp-control.exe</code><br>
                    Or search for "XAMPP Control Panel" in Windows Start Menu
                </p>
            </div>

            <div class="step-box">
                <div>
                    <span class="step-number">2</span>
                    <strong>Find MySQL in the List</strong>
                </div>
                <p class="mt-2 ms-5">
                    Look for the row that says <strong>"MySQL"</strong> in the XAMPP Control Panel
                </p>
            </div>

            <div class="step-box">
                <div>
                    <span class="step-number">3</span>
                    <strong>Click the "Start" Button</strong>
                </div>
                <p class="mt-2 ms-5">
                    Click the <button class="btn btn-sm btn-success" disabled>Start</button> button next to MySQL<br>
                    Wait a few seconds for MySQL to start
                </p>
            </div>

            <div class="step-box">
                <div>
                    <span class="step-number">4</span>
                    <strong>Verify MySQL is Running</strong>
                </div>
                <p class="mt-2 ms-5">
                    You should see:
                    <ul>
                        <li>Green background behind "MySQL"</li>
                        <li>Status shows "Running"</li>
                        <li>Port shows "3306" (or another number)</li>
                    </ul>
                </p>
            </div>

            <div class="step-box">
                <div>
                    <span class="step-number">5</span>
                    <strong>Test the Connection</strong>
                </div>
                <p class="mt-2 ms-5">
                    After MySQL starts, click the button below to test the connection:
                </p>
            </div>

            <hr>

            <div class="alert alert-info">
                <h5><i class="bi bi-lightbulb"></i> Troubleshooting</h5>
                <p><strong>If MySQL won't start:</strong></p>
                <ul>
                    <li><strong>Port 3306 is in use:</strong> Another application might be using MySQL port. Stop other MySQL services or change XAMPP MySQL port.</li>
                    <li><strong>Check error logs:</strong> Look in <code>C:\xampp\mysql\data\*.err</code> for error messages</li>
                    <li><strong>Windows Service conflict:</strong> If you have MySQL installed as Windows Service, stop it first:
                        <ol>
                            <li>Press <kbd>Win + R</kbd></li>
                            <li>Type <code>services.msc</code> and press Enter</li>
                            <li>Find "MySQL" service</li>
                            <li>Right-click and select "Stop"</li>
                            <li>Then try starting MySQL in XAMPP again</li>
                        </ol>
                    </li>
                    <li><strong>Restart XAMPP:</strong> Close XAMPP Control Panel completely and reopen it</li>
                </ul>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="check_mysql.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-repeat"></i> Test MySQL Connection Now
                </a>
                <a href="setup.php" class="btn btn-success">
                    <i class="bi bi-database"></i> Run Database Setup (after MySQL starts)
                </a>
                <a href="login.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Login
                </a>
            </div>

            <div class="mt-4 p-3 bg-light rounded">
                <h6><i class="bi bi-question-circle"></i> Still Having Issues?</h6>
                <p class="mb-0 small">
                    If MySQL still won't start after following these steps:
                </p>
                <ul class="small">
                    <li>Check XAMPP MySQL error logs: <code>C:\xampp\mysql\data\*.err</code></li>
                    <li>Verify XAMPP is installed correctly</li>
                    <li>Try restarting your computer</li>
                    <li>Check if antivirus/firewall is blocking MySQL</li>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>

