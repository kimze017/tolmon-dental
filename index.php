<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section id="hero" class="bg-navy text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Your Smile, Our Priority</h1>
                <p class="lead mb-4 text-light opacity-75">Providing compassionate, world-class dental services in Parklands, Nairobi. From general cleanings to cosmetic surgery, experience premium care.</p>
                <div class="d-flex gap-3">
                    <a href="auth/login.php" class="btn btn-teal btn-lg rounded-3 px-4 fw-semibold">Book Appointment</a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg rounded-3 px-4">Contact Us</a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=800&q=80" alt="Modern Dental Equipment" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section id="services" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-navy">Comprehensive Dental Care</h2>
            <p class="text-muted">Explore specialized treatments crafted for long-term oral health.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center shadow-sm border-0">
                    <div class="my-3"><i class="fa-solid fa-teeth-open fa-3x text-teal"></i></div>
                    <h5 class="fw-bold text-navy">Orthodontics</h5>
                    <p class="text-muted small">Braces, aligners, and bite corrections tailored for teens and adults.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center shadow-sm border-0">
                    <div class="my-3"><i class="fa-solid fa-wand-magic-sparkles fa-3x text-teal"></i></div>
                    <h5 class="fw-bold text-navy">Teeth Whitening</h5>
                    <p class="text-muted small">Professional laser whitening delivering immediate brilliant outcomes safely.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center shadow-sm border-0">
                    <div class="my-3"><i class="fa-solid fa-user-nurse fa-3x text-teal"></i></div>
                    <h5 class="fw-bold text-navy">Pediatric Dentistry</h5>
                    <p class="text-muted small">Gentle, preventive dental treatment in a child-friendly environment.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-navy">What Our Patients Say</h2>
            <p class="text-muted">Read feedback from individuals who trust us with their smiles.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm border-0 bg-white">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-muted small fst-italic">"The best dental experience I've had in Nairobi! Dr. Sarah and the team at Parklands made me feel completely at ease during my procedure."</p>
                    <h6 class="fw-bold text-navy mt-auto mb-0">- Amina Mwangi</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm border-0 bg-white">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-muted small fst-italic">"Very clean environment, professional staff, and quick appointment booking through their portal. Highly recommend Tolmon Dental!"</p>
                    <h6 class="fw-bold text-navy mt-auto mb-0">- David Ochieng</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm border-0 bg-white">
                    <div class="text-warning mb-3">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-muted small fst-italic">"Top-tier orthodontic care. My braces adjustment appointments are always smooth and punctual. Excellent clinic location."</p>
                    <h6 class="fw-bold text-navy mt-auto mb-0">- Fatma Juma</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>