<?php
require_once 'config/config.php';
requireLogin();

$page_title = 'Profile';

$current_user = getCurrentUser();

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">
            <i class="bi bi-person-circle"></i> My Profile
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Username:</th>
                        <td><?php echo htmlspecialchars($current_user['username']); ?></td>
                    </tr>
                    <tr>
                        <th>Full Name:</th>
                        <td><?php echo htmlspecialchars($current_user['full_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Rank:</th>
                        <td><?php echo htmlspecialchars($current_user['rank']); ?></td>
                    </tr>
                    <tr>
                        <th>Role:</th>
                        <td>
                            <span class="badge bg-primary"><?php echo ucfirst($current_user['role']); ?></span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-outline-primary">
                        <i class="bi bi-speedometer2"></i> Go to Dashboard
                    </a>
                    <a href="<?php echo BASE_URL; ?>training/local.php" class="btn btn-outline-primary">
                        <i class="bi bi-book"></i> View Trainings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

