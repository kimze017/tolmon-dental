<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_access(['patient']);

$message = '';
$error = '';

// Retrieve patient record linked to logged-in user
$stmt = $pdo->prepare("SELECT patient_id FROM patients WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$patient = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "CSRF Token Validation Failed.";
    } else {
        $dentist_id = (int)$_POST['dentist_id'];
        $date = sanitize($_POST['appointment_date']);
        $time = sanitize($_POST['appointment_time']);
        $reason = sanitize($_POST['reason']);

        // Check if doctor is already booked at that time slot
        $check = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE dentist_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'Cancelled'");
        $check->execute([$dentist_id, $date, $time]);
        
        if ($check->fetchColumn() > 0) {
            $error = "Selected Dentist is unavailable at this date and time slot.";
        } else {
            $insert = $pdo->prepare("INSERT INTO appointments (patient_id, dentist_id, appointment_date, appointment_time, reason, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
            if ($insert->execute([$patient['patient_id'], $dentist_id, $date, $time, $reason])) {
                $message = "Your appointment request has been submitted successfully!";
            } else {
                $error = "Booking failed due to a system error.";
            }
        }
    }
}

// Fetch list of active dentists
$dentists = $pdo->query("SELECT d.dentist_id, u.full_name, d.specialization FROM dentists d JOIN users u ON d.user_id = u.user_id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment - Tolmon Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-4 shadow-sm border-0">
                <h3 class="fw-bold text-navy mb-3"><i class="fa-solid fa-calendar-plus text-teal me-2"></i>Book an Appointment</h3>
                <p class="text-muted">Schedule your visit with our specialized dental team at Parklands, Nairobi.</p>
                <hr>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <form action="book-appointment.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                    <div class="mb-3">
                        <label for="dentist_id" class="form-label fw-semibold">Select Practitioner</label>
                        <select name="dentist_id" id="dentist_id" class="form-select" required>
                            <option value="">-- Choose Dentist --</option>
                            <?php foreach ($dentists as $d): ?>
                                <option value="<?= $d['dentist_id']; ?>">
                                    <?= sanitize($d['full_name']); ?> (<?= sanitize($d['specialization']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="appointment_date" class="form-label fw-semibold">Preferred Date</label>
                            <input type="date" name="appointment_date" id="appointment_date" class="form-control" min="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label fw-semibold">Preferred Time Slot</label>
                            <select name="appointment_time" id="appointment_time" class="form-select" required>
                                <option value="09:00:00">09:00 AM</option>
                                <option value="10:30:00">10:30 AM</option>
                                <option value="12:00:00">12:00 PM</option>
                                <option value="14:00:00">02:00 PM</option>
                                <option value="15:30:00">03:30 PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="reason" class="form-label fw-semibold">Reason for Visit / Primary Symptoms</label>
                        <textarea name="reason" id="reason" rows="3" class="form-control" placeholder="Describe your dental concern..." required></textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Return to Portal</a>
                        <button type="submit" class="btn btn-navy px-4">Confirm Appointment Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>