<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is a receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header('Location: ../auth/login.php');
    exit();
}

$today = date('Y-m-d');

// Fetch stats for today (Total Scheduled, Awaiting Check-in, Completed)
try {
    // Total Scheduled Today
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ?");
    $stmt->execute([$today]);
    $total_scheduled = $stmt->fetchColumn();

    // Awaiting Check-in
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status = 'Scheduled'");
    $stmt->execute([$today]);
    $awaiting = $stmt->fetchColumn();

    // Visits Completed
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status = 'Completed'");
    $stmt->execute([$today]);
    $completed = $stmt->fetchColumn();
} catch (PDOException $e) {
    $total_scheduled = 0;
    $awaiting = 0;
    $completed = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard - Tolmon Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

    <div class="container-fluid">
        <div class="row flex-nowrap" style="min-height: 100vh;">
            
            <!-- Sidebar using bg-navy to match the rest of the portal theme -->
            <nav class="col-md-3 col-lg-2 bg-navy text-white p-3 d-flex flex-column justify-content-between" style="position: sticky; top: 0; height: 100vh;">
                <div>
                    <h4 class="text-center fw-bold mb-4 text-teal"><i class="fas fa-tooth me-2"></i>Tolmon Portal</h4>
                    <ul class="nav flex-column px-2">
                        <li class="nav-item mb-2"><a href="dashboard.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-home me-2"></i> Dashboard</a></li>
                        <li class="nav-item mb-2"><a href="queue.php" class="nav-link text-white"><i class="fas fa-list-ol me-2"></i> Daily Queue</a></li>
                        <li class="nav-item mb-2"><a href="patients.php" class="nav-link text-white"><i class="fas fa-user-plus me-2"></i> New Patient</a></li>
                    </ul>
                </div>
                
                <!-- Bottom Sign Out Block -->
                <div class="p-3 border-top border-secondary">
                    <div class="small text-light opacity-75 mb-2">Logged in as: <br><strong class="text-white"><?= htmlspecialchars($_SESSION['name'] ?? 'Receptionist'); ?></strong></div>
                    <a href="../auth/logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt me-2"></i> Sign out</a>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2 class="fw-bold text-navy mb-4">Reception Desk Overview</h2>

                <!-- Stat Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                            <h6 class="text-muted fw-bold mb-2">Total Scheduled Today</h6>
                            <h3 class="fw-bold text-navy mb-0"><?= $total_scheduled; ?></h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                            <h6 class="text-muted fw-bold mb-2">Awaiting Check-in</h6>
                            <h3 class="fw-bold text-warning mb-0"><?= $awaiting; ?></h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                            <h6 class="text-muted fw-bold mb-2">Visits Completed</h6>
                            <h3 class="fw-bold text-success mb-0"><?= $completed; ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3">
                    <a href="queue.php" class="btn btn-teal text-white fw-semibold px-4 py-2"><i class="fas fa-list-ol me-2"></i> Open Daily Queue</a>
                    <a href="patients.php" class="btn btn-dark fw-semibold px-4 py-2"><i class="fas fa-user-plus me-2"></i> Register Walk-in Patient</a>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>