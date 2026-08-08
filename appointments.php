<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is a dentist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dentist') {
    header('Location: ../auth/login.php');
    exit();
}

$dentist_id = $_SESSION['user_id'];

// Fetch all appointments for this dentist
try {
    $stmt = $pdo->prepare("
        SELECT a.*, u.name as patient_name 
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        WHERE a.dentist_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time ASC
    ");
    $stmt->execute([$dentist_id]);
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    $appointments = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Tolmon Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

    <div class="container-fluid">
        <div class="row flex-nowrap" style="min-height: 100vh;">
            
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 bg-navy text-white p-3 d-flex flex-column justify-content-between" style="position: sticky; top: 0; height: 100vh;">
                <div>
                    <h4 class="text-center fw-bold mb-4 text-teal"><i class="fas fa-tooth me-2"></i>Tolmon Portal</h4>
                    <ul class="nav flex-column px-2">
                        <li class="nav-item mb-2"><a href="dashboard.php" class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
                        <li class="nav-item mb-2"><a href="appointments.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-calendar-alt me-2"></i> Appointments</a></li>
                    </ul>
                </div>
                
                <!-- Bottom Sign Out Block -->
                <div class="p-3 border-top border-secondary">
                    <div class="small text-light opacity-75 mb-2">Logged in as: <br><strong class="text-white"><?= htmlspecialchars($_SESSION['name'] ?? 'Dentist'); ?></strong></div>
                    <a href="../auth/logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt me-2"></i> Sign out</a>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2 class="fw-bold text-navy mb-4">All Appointments</h2>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Patient Name</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($appointments) > 0): ?>
                                    <?php foreach ($appointments as $app): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($app['appointment_date']); ?></td>
                                            <td><?= htmlspecialchars($app['appointment_time']); ?></td>
                                            <td><?= htmlspecialchars($app['patient_name']); ?></td>
                                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($app['status']); ?></span></td>
                                            <td>
                                                <a href="treatment.php?id=<?= $app['appointment_id']; ?>" class="btn btn-sm btn-teal text-white">Open Chart</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No appointments found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>