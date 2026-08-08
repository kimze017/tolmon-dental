<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_access(['dentist']);

$appointment_id = isset($_GET['appointment_id']) ? (int)$_GET['appointment_id'] : 0;
$error = '';
$success = '';

// Retrieve Appointment and Patient Context
$stmt = $pdo->prepare("
    SELECT a.*, p.patient_id, u.full_name AS patient_name, p.allergies, p.medical_history 
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.patient_id 
    JOIN users u ON p.user_id = u.user_id 
    WHERE a.appointment_id = ?
");
$stmt->execute([$appointment_id]);
$appt = $stmt->fetch();

if (!$appt) {
    die("Invalid Appointment Identifier.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "CSRF Token validation failed.";
    } else {
        $diagnosis      = sanitize($_POST['diagnosis']);
        $treatment_plan = sanitize($_POST['treatment_plan']);
        $cost           = (float)$_POST['cost'];
        $medicine_name  = sanitize($_POST['medicine_name'] ?? '');
        $dosage         = sanitize($_POST['dosage'] ?? '');
        $instructions   = sanitize($_POST['instructions'] ?? '');
        $xray_filename  = null;

        // Diagnostic File Upload Handler
        if (isset($_FILES['xray_image']) && $_FILES['xray_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            $file_info = pathinfo($_FILES['xray_image']['name']);
            $ext = strtolower($file_info['extension']);

            if (in_array($ext, $allowed_exts, true)) {
                $target_dir = "../assets/images/xrays/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }
                $xray_filename = 'xray_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                move_uploaded_file($_FILES['xray_image']['tmp_name'], $target_dir . $xray_filename);
            } else {
                $error = "Invalid diagnostic file format. Only JPG, PNG, and WEBP formats allowed.";
            }
        }

        if (!$error) {
            try {
                $pdo->beginTransaction();

                // Save Treatment Record
                $stmtTx = $pdo->prepare("INSERT INTO treatments (appointment_id, diagnosis, treatment_plan, cost, xray_image) VALUES (?, ?, ?, ?, ?)");
                $stmtTx->execute([$appointment_id, $diagnosis, $treatment_plan, $cost, $xray_filename]);
                $treatment_id = $pdo->lastInsertId();

                // Issue Prescription if populated
                if (!empty($medicine_name)) {
                    $stmtRx = $pdo->prepare("INSERT INTO prescriptions (treatment_id, medicine_name, dosage, instructions) VALUES (?, ?, ?, ?)");
                    $stmtRx->execute([$treatment_id, $medicine_name, $dosage, $instructions]);
                }

                // Update Appointment Status to Completed
                $stmtAppt = $pdo->prepare("UPDATE appointments SET status = 'Completed' WHERE appointment_id = ?");
                $stmtAppt->execute([$appointment_id]);

                $pdo->commit();
                $success = "Treatment record and prescription saved successfully.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Database operation failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Treatment Module - Tolmon Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light py-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-navy mb-0"><i class="fa-solid fa-notes-medical text-teal me-2"></i>Record Clinical Encounter</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Dashboard</a>
    </div>

    <?php if ($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= $success; ?></div><?php endif; ?>

    <div class="row g-4">
        <!-- Patient Overview Sidebar -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">
                <h5 class="fw-bold text-navy border-bottom pb-2">Patient Details</h5>
                <p class="mb-1"><strong>Name:</strong> <?= sanitize($appt['patient_name']); ?></p>
                <p class="mb-1"><strong>Visit Reason:</strong> <?= sanitize($appt['reason']); ?></p>
                <div class="alert alert-warning py-2 mt-3 mb-0 fs-6">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                    <strong>Allergies:</strong> <?= sanitize($appt['allergies'] ?: 'None Reported'); ?>
                </div>
            </div>
        </div>

        <!-- Treatment Form -->
        <div class="col-md-8">
            <div class="card p-4 shadow-sm border-0">
                <form action="treatment.php?appointment_id=<?= $appointment_id; ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Clinical Diagnosis *</label>
                        <textarea name="diagnosis" class="form-control" rows="3" required placeholder="Describe clinical findings, tooth numbers affected..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Treatment Performed / Plan *</label>
                        <textarea name="treatment_plan" class="form-control" rows="3" required placeholder="Root canal therapy, composite filling, extraction details..."></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Treatment Cost (KES) *</label>
                            <input type="number" step="0.01" name="cost" class="form-control" required placeholder="5000.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Attach X-Ray / Diagnostic Image</label>
                            <input type="file" name="xray_image" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <h5 class="fw-bold text-navy border-bottom pb-2 mt-4">Medication Prescription</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Medicine Name</label>
                            <input type="text" name="medicine_name" class="form-control" placeholder="e.g. Amoxicillin 500mg">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dosage</label>
                            <input type="text" name="dosage" class="form-control" placeholder="e.g. 1 capsule every 8 hours">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Prescription Instructions</label>
                        <input type="text" name="instructions" class="form-control" placeholder="Take after meals for 5 days. Complete full course.">
                    </div>

                    <button type="submit" class="btn btn-teal w-100 fw-bold py-2"><i class="fa-solid fa-floppy-disk me-2"></i>Finalize & Save Encounter</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>