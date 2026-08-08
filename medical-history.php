<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is a patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../auth/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch patient ID and medical records / treatment notes from appointments
try {
    // Get patient_id first
    $stmt = $pdo->prepare("SELECT patient_id, medical_history FROM patients WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $patient = $stmt->fetch();
    
    $patient_id = $patient['patient_id'] ?? null;
    $general_history = $patient['medical_history'] ?? 'None recorded';

    // Fetch past completed appointments with dentist notes
    $appointments = [];
    if ($patient_id) {
        $app_stmt = $pdo->prepare("
            SELECT a.*, u.name as dentist_name 
            FROM appointments a
            JOIN users u ON a.dentist_id = u.user_id
            WHERE a.patient_id = ?
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ");
        $app_stmt->execute([$patient_id]);
        $appointments = $app_stmt->fetchAll();
    }
} catch (PDOException $e) {
    collectibles: $appointments = [];
    $general_history = 'Error loading records.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Records - Tolmon Dental</title>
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
                        <li class="nav-item mb-2"><a href="book-appointment.php" class="nav-link text-white"><i class="fas fa-calendar-plus me-2"></i> Book Visit</a></li>
                        <li class="nav-item mb-2"><a href="medical-history.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-notes-medical me-2"></i> My Records</a></li>
                        <li class="nav-item mb-2"><a href="password.php" class="nav-link text-white"><i class="fas fa-key me-2"></i> Password</a></li>
                    </ul>
                </div>
                
                <!-- Bottom Sign Out Block -->
                <div class="p-3 border-top border-secondary">
                    <div class="small text-light opacity-75 mb-2">Logged in as: <br><strong class="text-white"><?= htmlspecialchars($_SESSION['name'] ?? 'Patient'); ?></strong></div>
                    <a href="../auth/logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt me-2"></i> Sign out</a>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2 class="fw-bold text-navy mb-4">My Medical & Treatment Records</h2>

                <!-- General Medical History Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold text-navy mb-3"><i class="fas fa-file-medical me-2"></i>General Medical History</h5>
                    <p class="text-muted mb-0"><?= htmlspecialchars($general_history); ?></p>
                </div>

                <!-- Treatment History Table -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-navy mb-3"><i class="fas fa-history me-2"></i>Visit History & Dentist Notes</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Dentist</th>
                                    <th>Status</th>
                                    <th>Treatment Notes / Prescription</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($appointments) > 0): ?>
                                    <?php foreach ($appointments as $app): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($app['appointment_date'] . ' ' . $app['appointment_time']); ?></td>
                                            <td>Dr. <?= htmlspecialchars($app['dentist_name']); ?></td>
                                            <td>
                                                <span class="badge bg-<?= $app['status'] === 'Completed' ? 'success' : 'info'; ?>">
                                                    <?= htmlspecialchars($app['status']); ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($app['notes'] ?? 'No notes recorded yet.'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No appointment or medical records found.</td>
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