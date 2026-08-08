<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

// Handle form submission for adding stock item
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_stock'])) {
    $item_name = trim($_POST['item_name']);
    $category = trim($_POST['category']);
    $quantity = intval($_POST['quantity']);
    $min_level = intval($_POST['min_level']);
    $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;

    if (!empty($item_name)) {
        try {
            // Try inserting using standard column names
            $stmt = $pdo->prepare("INSERT INTO inventory (item_name, category, quantity, min_level, expiry_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$item_name, $category, $quantity, $min_level, $expiry_date]);
            $message = "<div class='alert alert-success'>Stock item added successfully!</div>";
        } catch (PDOException $e) {
            try {
                // Fallback to minimum_level if min_level column differs
                $stmt = $pdo->prepare("INSERT INTO inventory (item_name, category, quantity, minimum_level, expiry_date) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$item_name, $category, $quantity, $min_level, $expiry_date]);
                $message = "<div class='alert alert-success'>Stock item added successfully!</div>";
            } catch (PDOException $ex) {
                $message = "<div class='alert alert-danger'>Error adding stock: " . $ex->getMessage() . "</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-warning'>Item name cannot be empty.</div>";
    }
}

// Fetch all inventory items safely
try {
    $stmt = $pdo->query("SELECT * FROM inventory ORDER BY item_id DESC");
    $inventory_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $inventory_items = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory & Stock Control - Tolmon Dental Admin</title>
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
                    <li class="nav-item mb-2"><a href="inventory.php" class="nav-link text-white active fw-bold bg-secondary rounded"><i class="fas fa-boxes me-2"></i> Inventory</a></li>
                    <li class="nav-item mb-2"><a href="reports.php" class="nav-link text-white"><i class="fas fa-chart-bar me-2"></i> Reports</a></li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-navy"><i class="fas fa-boxes me-2 text-teal"></i>Inventory & Stock Control</h2>
                    <span class="text-muted">Logged in as Administrator</span>
                </div>

                <?= $message; ?>

                <div class="row g-4">
                    <!-- Add Stock Item Form -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <h5 class="fw-bold text-navy mb-3">Add Stock Item</h5>
                            <form action="inventory.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Item Name *</label>
                                    <input type="text" name="item_name" class="form-control" placeholder="e.g. Composite Resin" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Category *</label>
                                    <select name="category" class="form-select">
                                        <option value="Consumable">Consumable</option>
                                        <option value="Medicine">Medicine</option>
                                        <option value="Instrument">Instrument</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold">Current Qty *</label>
                                        <input type="number" name="quantity" class="form-control" value="10" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold">Alert Level *</label>
                                        <input type="number" name="min_level" class="form-control" value="5" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Expiration Date</label>
                                    <input type="date" name="expiry_date" class="form-control">
                                </div>
                                <button type="submit" name="add_stock" class="btn btn-teal w-100 fw-semibold text-white">Save Stock Item</button>
                            </form>
                        </div>
                    </div>

                    <!-- Inventory Table List -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <h5 class="fw-bold text-navy mb-3">Current Stock Overview</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Quantity</th>
                                            <th>Min Level</th>
                                            <th>Expiry Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($inventory_items) > 0): ?>
                                            <?php foreach ($inventory_items as $item): ?>
                                                <?php 
                                                    // Handle varying column names safely
                                                    $name = $item['item_name'] ?? ($item['name'] ?? 'Unnamed');
                                                    $cat = $item['category'] ?? 'General';
                                                    $qty = intval($item['quantity'] ?? 0);
                                                    $min = intval($item['min_level'] ?? ($item['minimum_level'] ?? 5));
                                                    $expiry = $item['expiry_date'] ?? ($item['expiration_date'] ?? null);
                                                ?>
                                                <tr>
                                                    <td class="fw-bold"><?= htmlspecialchars($name); ?></td>
                                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($cat); ?></span></td>
                                                    <td><?= $qty; ?></td>
                                                    <td><?= $min; ?></td>
                                                    <td><?= $expiry ? htmlspecialchars($expiry) : 'N/A'; ?></td>
                                                    <td>
                                                        <?php if ($qty <= $min): ?>
                                                            <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> Low Stock</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Optimal</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">No inventory items found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>