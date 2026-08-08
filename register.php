<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Security token mismatch. Please submit again.";
    } else {
        $full_name  = sanitize($_POST['full_name']);
        $email      = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $phone      = sanitize($_POST['phone']);
        $gender     = sanitize($_POST['gender']);
        $dob        = sanitize($_POST['dob']);
        $address    = sanitize($_POST['address']);
        $allergies  = sanitize($_POST['allergies']);
        $password   = $_POST['password'];

        if (!$email || empty($full_name) || empty($password)) {
            $error = "Please fill in all required fields with valid details.";
        } else {
            // Check for existing account
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "An account with this email address already exists.";
            } else {
                try {
                    $pdo->beginTransaction();

                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmtUser = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'patient')");
                    $stmtUser->execute([$full_name, $email, $phone, $hashed_password]);
                    $user_id = $pdo->lastInsertId();

                    $stmtPatient = $pdo->prepare("INSERT INTO patients (user_id, gender, dob, address, allergies) VALUES (?, ?, ?, ?, ?)");
                    $stmtPatient->execute([$user_id, $gender, $dob, $address, $allergies]);

                    $pdo->commit();
                    $success = "Registration successful! You can now <a href='login.php' class='alert-link'>Sign In</a>.";
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = "Registration failed. Please try again later.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration - Tolmon Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-navy text-white text-center py-3">
                    <h4 class="mb-0 fw-bold"><i class="fa-solid fa-user-plus me-2 text-teal"></i>Patient Registration</h4>
                    <small class="text-light opacity-75">Create your Tolmon Dental portal account</small>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error; ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success py-2"><?= $success; ?></div><?php endif; ?>

                    <form action="register.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required placeholder="Jane Doe">
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <input type="email" name="email" class="form-control" required placeholder="jane@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number *</label>
                                <input type="text" name="phone" class="form-control" required placeholder="+254 700 000000">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Gender *</label>
                                <select name="gender" class="form-select" required>
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date of Birth *</label>
                                <input type="date" name="dob" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Residential Address</label>
                            <input type="text" name="address" class="form-control" placeholder="Parklands, Nairobi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Known Allergies (Optional)</label>
                            <textarea name="allergies" class="form-control" rows="2" placeholder="e.g. Penicillin, Latex..."></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password *</label>
                            <input type="password" name="password" class="form-control" minlength="6" required placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-teal w-100 py-2 fw-bold shadow-sm">Complete Account Registration</button>
                    </form>
                </div>
                <div class="card-footer bg-white text-center py-3 border-0">
                    <small class="text-muted">Already registered? <a href="login.php" class="text-navy text-decoration-none fw-bold">Sign in here</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>