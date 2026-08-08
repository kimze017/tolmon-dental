<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

// Fetch basic statistics for reporting
try {
    $total_patients = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
    $total_appointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    $total_inventory = $pdo->query("SELECT COUNT(*) FROM inventory")->fetchColumn();
} catch (PDOException $e) {
    $total_patients = 0;
    $total_appointments = 0;
    $total_inventory = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Tolmon Dental Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-navy sidebar collapse py-4 bg-dark text-white min-vh-100">
                <h4 class="text-center fw-bold mb-4 text-teal"><i class="fas fa-tooth me-2"></i>Tolmon Admin</h4>
                <ul class="nav flex-column px-2">
                    <li class="nav-item mb-2"><a href="dashboard.php" class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
                    <li class="nav-item mb-2"><a href="patients.php" class="nav-link text-white"><i class="fas fa-users me-2"></i> Patients</a></li>
                    <li class="nav-item mb-2"><a href="inventory.php" class="nav-link text-white"><i class="fas fa-boxes me-2"></i> Inventory</a></li>
                    <li class="nav-item mb-2"><a href="reports.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-chart-bar me-2"></i> Reports</a></li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-navy">System Reports & Summary</h2>
                    <button onclick="window.print();" class="btn btn-teal btn-sm"><i class="fas fa-print me-2"></i>Print Report</button>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
                            <h6 class="text-muted mb-2">Total Registered Patients</h6>
                            <h2 class="fw-bold text-navy"><?= $total_patients; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
                            <h6 class="text-muted mb-2">Total Appointments</h6>
                            <h2 class="fw-bold text-teal"><?= $total_appointments; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center">
                            <h6 class="text-muted mb-2">Inventory Items Tracked</h6>
                            <h2 class="fw-bold text-primary"><?= $total_inventory; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-navy mb-3">Clinic Overview Summary</h5>
                    <p class="text-muted">This report compiles real-time system metrics for Tolmon Dental Clinic located in Parklands, Nairobi. Use the print button above to export or save this report for your documentation review.</p>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>