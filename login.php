<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $db = new Database();
        $conn = $db->getConnection();

        if (!$conn) {
            $error = 'Database connection failed. Please run <a href="setup.php">setup.php</a> first to initialize the database.';
        } else {
            $stmt = $conn->prepare("SELECT id, username, password, full_name, email, role, rank, unit FROM users WHERE username = ?");
            
            if ($stmt) {
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                if ($user) {
                    // User exists, verify password
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['rank'] = $user['rank'];
                        $_SESSION['unit'] = $user['unit'];
                        $_SESSION['last_activity'] = time();

                        header('Location: ' . BASE_URL . 'index.php');
                        exit();
                    } else {
                        $error = 'Invalid password. Please run <a href="fix_admin_user.php">fix_admin_user.php</a> to reset the password.';
                    }
                } else {
                    $error = 'Username not found. Please run <a href="fix_admin_user.php">fix_admin_user.php</a> to create/update the admin user.';
                }
            } else {
                $error = 'Database query failed. Please run <a href="setup.php">setup.php</a> first.';
            }
        }
    } else {
        $error = 'Please enter both username and password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body class="login-page">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <?php 
                            $logo_png = __DIR__ . '/assets/images/cg12-logo.png';
                            $logo_svg = __DIR__ . '/assets/images/cg12-logo.svg';
                            if (file_exists($logo_png)): ?>
                            <img src="<?php echo BASE_URL; ?>assets/images/cg12-logo.png" alt="CG-12 Logo" class="login-logo mb-3" style="max-width: 150px; height: auto;" onerror="this.style.display='none';">
                            <?php elseif (file_exists($logo_svg)): ?>
                            <img src="<?php echo BASE_URL; ?>assets/images/cg12-logo.svg" alt="CG-12 Logo" class="login-logo mb-3" style="max-width: 150px; height: auto;">
                            <?php else: ?>
                            <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                            <?php endif; ?>
                            <h2 class="mt-2 mb-1"><?php echo APP_NAME; ?></h2>
                            <p class="text-muted mb-1">Philippine Coast Guard</p>
                            <p class="text-muted small">Deputy Chief of Coast Guard Staff for Education and Training (CG-12)</p>
                        </div>
                        
                        <?php
                        // Check if database exists
                        try {
                            $db = new Database();
                            $conn = $db->getConnection();
                            if (!$conn) {
                                echo '<div class="alert alert-warning" role="alert">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    <strong>Database not initialized!</strong><br>
                                    Please run <a href="setup.php" class="alert-link">setup.php</a> first to create the database.
                                </div>';
                            }
                        } catch (Exception $e) {
                            // Ignore
                        }
                        ?>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-person"></i> Username
                                </label>
                                <input type="text" class="form-control" id="username" name="username" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Password
                                </label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </button>
                            </div>
                        </form>
                        
                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                Default: pcgadmin / admin123
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

