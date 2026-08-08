<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is a receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header('Location: ../auth/login.php');
    exit();
}

$today = date('Y-m-d');

// Fetch today's queue/appointments
try {
    $stmt = $pdo->prepare("
        SELECT a.*, u.name as patient_name, u.phone, d.name as dentist_name 
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        LEFT JOIN users d ON a.dentist_id = d.user_id
        WHERE a.appointment_date = ?
        ORDER BY a.appointment_time ASC
    ");
    $stmt->execute([$today]);
    $queue_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $queue_items = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Patient Queue - Tolmon Dental Reception</title>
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
                    <li class="nav-item mb-2"><a href="queue.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-list-ol me-2"></i> Daily Queue</a></li>
                    <li class="nav-item mb-2"><a href="patients.php" class="nav-link text-white"><i class="fas fa-user-plus me-2"></i> New Patient</a></li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-navy">Daily Reception Desk Queue</h2>
                        <p class="text-muted mb-0">Schedule for Today: <?= date('l, F j, Y'); ?></p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Time Slot</th>
                                    <th>Patient Name</th>
                                    <th>Phone</th>
                                    <th>Assigned Dentist</th>
                                    <th>Status</th>
                                    <th>Queue Controls</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($queue_items) > 0): ?>
                                    <?php foreach ($queue_items as $item): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($item['appointment_time']); ?></td>
                                            <td><?= htmlspecialchars($item['patient_name']); ?></td>
                                            <td><?= htmlspecialchars($item['phone']); ?></td>
                                            <td><?= htmlspecialchars($item['dentist_name'] ?? 'Unassigned'); ?></td>
                                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($item['status']); ?></span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-success">Check In</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No appointments scheduled for today.</td>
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