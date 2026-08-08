<?php
$role = $_SESSION['role'] ?? '';
$activePage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white" style="width: 250px;">
    <a href="#" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fa-solid fa-tooth fa-2x text-teal me-2"></i>
        <span class="fs-4 fw-bold">Tolmon Portal</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= $activePage === 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-line me-2"></i>Dashboard
            </a>
        </li>

        <?php if ($role === 'admin'): ?>
            <li><a href="patients.php" class="nav-link <?= $activePage === 'patients.php' ? 'active' : ''; ?>"><i class="fa-solid fa-users me-2"></i>Patients</a></li>
            <li><a href="inventory.php" class="nav-link <?= $activePage === 'inventory.php' ? 'active' : ''; ?>"><i class="fa-solid fa-boxes-stacked me-2"></i>Inventory</a></li>
            <li><a href="reports.php" class="nav-link <?= $activePage === 'reports.php' ? 'active' : ''; ?>"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Reports</a></li>
        <?php elseif ($role === 'receptionist'): ?>
            <li><a href="queue.php" class="nav-link <?= $activePage === 'queue.php' ? 'active' : ''; ?>"><i class="fa-solid fa-list-check me-2"></i>Daily Queue</a></li>
            <li><a href="../auth/register.php" class="nav-link"><i class="fa-solid fa-user-plus me-2"></i>New Patient</a></li>
        <?php elseif ($role === 'dentist'): ?>
            <li><a href="dashboard.php" class="nav-link <?= $activePage === 'dashboard.php' ? 'active' : ''; ?>"><i class="fa-solid fa-calendar-day me-2"></i>Appointments</a></li>
        <?php elseif ($role === 'patient'): ?>
            <li><a href="book-appointment.php" class="nav-link <?= $activePage === 'book-appointment.php' ? 'active' : ''; ?>"><i class="fa-solid fa-calendar-plus me-2"></i>Book Visit</a></li>
            <li><a href="medical-history.php" class="nav-link <?= $activePage === 'medical-history.php' ? 'active' : ''; ?>"><i class="fa-solid fa-notes-medical me-2"></i>My Records</a></li>
        <?php endif; ?>

        <li><a href="../auth/change-password.php" class="nav-link <?= $activePage === 'change-password.php' ? 'active' : ''; ?>"><i class="fa-solid fa-key me-2"></i>Password</a></li>
    </ul>
    <hr>
    <div>
        <span class="d-block mb-2 text-light small">Logged as: <strong><?= sanitize($_SESSION['full_name'] ?? ''); ?></strong></span>
        <a href="../auth/logout.php" class="btn btn-outline-light btn-sm w-100"><i class="fa-solid fa-right-from-bracket me-1"></i> Sign out</a>
    </div>
</div>