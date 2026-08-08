<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = "Thank you! Your message has been received by our Parklands desk.";
}
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h3 class="fw-bold text-navy mb-4"><i class="fa-solid fa-location-dot text-teal me-2"></i>Location Details</h3>
                <p class="mb-3"><strong>Address:</strong> Parklands Avenue, Nairobi, Kenya</p>
                <p class="mb-3"><strong>Telephone:</strong> +254 700 000 111</p>
                <p class="mb-3"><strong>Email:</strong> info@tolmondental.co.ke</p>
                <p class="mb-3"><strong>Hours:</strong> Mon - Sat: 8:00 AM - 5:00 PM</p>
                <hr>
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                    <iframe src="https://maps.google.com/maps?q=Parklands,Nairobi&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h3 class="fw-bold text-navy mb-3">Send Inquiry</h3>
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message; ?></div>
                <?php endif; ?>
                <form action="contact.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Name</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-navy px-4 fw-bold">Submit Query</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>