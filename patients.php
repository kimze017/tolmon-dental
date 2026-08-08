<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is a receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header('Location: ../auth/login.php');
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_patient'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash('password123', PASSWORD_DEFAULT);
    $allergies = trim($_POST['allergies']);
    $medical_history = trim($_POST['medical_history']);

    try {
        $pdo->beginTransaction();

        // Insert into users table
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'patient')");
        $stmt->execute([$name, $email, $phone, $password]);
        $new_user_id = $pdo->lastInsertId();

        // Insert into patients table
        $stmt2 = $pdo->prepare("INSERT INTO patients (user_id, allergies, medical_history) VALUES (?, ?, ?)");
        $stmt2->execute([$new_user_id, $allergies, $medical_history]);

        $pdo->commit();
        $message = "<div class='alert alert-success'>Patient registered successfully!</div>";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New Patient - Tolmon Reception</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-navy sidebar collapse py-4 bg-dark text-white min-vh-100 d-flex flex-column">
                <h4 class="text-center fw-bold mb-4 text-teal"><i class="fas fa-tooth me-2"></i>Tolmon Portal</h4>
                <ul class="nav flex-column px-2">
                    <li class="nav-item mb-2"><a href="dashboard.php" class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
                    <li class="nav-item mb-2"><a href="queue.php" class="nav-link text-white"><i class="fas fa-list-ol me-2"></i> Daily Queue</a></li>
                    <li class="nav-item mb-2"><a href="patients.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-user-plus me-2"></i> New Patient</a></li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-navy">Register Walk-in Patient</h2>
                </div>

                <?= $message; ?>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white col-lg-8">
                    <form action="patients.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Email Address</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Phone Number *</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Allergies</label>
                            <input type="text" name="allergies" class="form-control" placeholder="e.g. Penicillin">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Medical History</label>
                            <textarea name="medical_history" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" name="register_patient" class="btn btn-teal text-white fw-semibold px-4">Register Patient</button>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>