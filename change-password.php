<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "CSRF validation failed.";
    } else {
        $current = $_POST['current_password'];
        $new     = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        if ($new !== $confirm) {
            $error = "New passwords do not match.";
        } else {
            $stmt = $pdo->prepare("SELECT password FROM users WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();

            if ($user && password_verify($current, $user['password'])) {
                $new_hash = password_hash($new, PASSWORD_DEFAULT);
                $update = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $update->execute([$new_hash, $_SESSION['user_id']]);
                $success = "Password updated successfully.";
            } else {
                $error = "Incorrect current password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password - Tolmon Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-navy text-white text-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-key me-2 text-teal"></i>Change Password</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error; ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success py-2"><?= $success; ?></div><?php endif; ?>

                    <form action="change-password.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="new_password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-navy w-100 fw-bold py-2">Update Password</button>
                    </form>
                </div>
                <div class="card-footer bg-white text-center py-2 border-0">
                    <a href="../<?= $_SESSION['role']; ?>/dashboard.php" class="text-secondary text-decoration-none small">Return to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>