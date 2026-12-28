<?php
session_start();
$pageTitle = "Contact Us | Velvet Vogue";
require_once 'includes/db_connection.php';

$success_msg = "";
$error_msg = "";

// --- HANDLE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_inquiry'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    // FIXED: Give it a default subject if the user leaves it blank!
    $subject = !empty(trim($_POST['subject'])) ? trim($_POST['subject']) : "General Inquiry";
    $message = trim($_POST['message']);

    if (empty($email)) {
        $error_msg = "Email address is required.";
    } elseif (empty($name) || empty($message)) {
        $error_msg = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        try {
            // FIXED: Added subject to the database insert!
            $stmt = $pdo->prepare("INSERT INTO inquiries (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success_msg = "Thank you! Your message has been sent successfully.";
        } catch (PDOException $e) {
            $error_msg = "DATABASE ERROR: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>
<section class="contact-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="glass-card p-5">
                    <span class="badge bg-warning text-dark px-3 py-2 mb-4 text-uppercase">Get In Touch</span>
                    <h1 class="display-3 fw-bold text-white mb-4">Contact <span class="text-gold">Velvet Vogue</span></h1>
                    <p class="lead text-light opacity-75 lh-lg mb-4">We are here to help you with premium fashion experiences, customer support, and all your inquiries.</p>
                    <a href="shop.php" class="btn btn-gold rounded-pill px-4 py-3 fw-bold">Explore Collection</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small">Contact Information</span>
            <h2 class="display-5 fw-bold mt-3">We’d Love To Hear From You</h2>
            <div class="luxury-divider mx-auto mt-4"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card contact-box p-5 h-100 border border-secondary text-center">
                    <div class="mb-4"><i class="fa-solid fa-location-dot text-gold fa-2x"></i></div>
                    <h4 class="fw-bold mb-3">Our Location</h4>
                    <p class="text-muted lh-lg mb-0">25 Fashion Avenue,<br>Colombo, Sri Lanka</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card contact-box p-5 h-100 border border-secondary text-center">
                    <div class="mb-4"><i class="fa-solid fa-phone text-gold fa-2x"></i></div>
                    <h4 class="fw-bold mb-3">Phone Number</h4>
                    <p class="text-muted lh-lg mb-0">+94 77 123 4567<br>+94 11 234 5678</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card contact-box p-5 h-100 border border-secondary text-center">
                    <div class="mb-4"><i class="fa-solid fa-envelope text-gold fa-2x"></i></div>
                    <h4 class="fw-bold mb-3">Email Address</h4>
                    <p class="text-muted lh-lg mb-0">support@velvetvogue.com<br>contact@velvetvogue.com</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-dark">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="text-gold text-uppercase fw-bold small">Send Message</span>
                <h2 class="display-5 fw-bold mt-3 mb-4">Let’s Talk Fashion</h2>
                <p class="text-muted fs-5 lh-lg mb-4">Have questions about our collections, orders, or collaborations? Send us a message and our team will get back to you quickly.</p>

                <?php if(!empty($success_msg)): ?>
                    <div class="alert alert-success border-0 bg-success text-white py-3 rounded-3 mb-4"><i class="fa-solid fa-circle-check me-2"></i><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if(!empty($error_msg)): ?>
                    <div class="alert alert-danger border-0 bg-danger text-white py-3 rounded-3 mb-4"><i class="fa-solid fa-triangle-exclamation me-2"></i><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form action="contact.php" method="POST">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control py-3" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control py-3" placeholder="Email Address" required>
                        </div>
                        <div class="col-12">
                            <input type="text" name="subject" class="form-control py-3" placeholder="Subject">
                        </div>
                        <div class="col-12">
                            <textarea name="message" class="form-control py-3" rows="6" placeholder="Write your message..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="submit_inquiry" class="btn btn-gold rounded-pill px-5 py-3 fw-bold">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-6">
                <div class="glass-card p-3">
                    <iframe src="https://maps.google.com/maps?q=Colombo&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="text-gold text-uppercase fw-bold small">Frequently Asked Questions</span>
            <h2 class="display-5 fw-bold mt-3">Need Help?</h2>
            <div class="luxury-divider mx-auto mt-4"></div>
        </div>

        <div class="accordion accordion-flush" id="faqAccordion">
            <div class="accordion-item bg-transparent border-secondary">
                <h2 class="accordion-header">
                    <button class="accordion-button bg-dark text-light shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">How long does delivery take?</button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted lh-lg">Standard delivery usually takes 2–4 working days across Sri Lanka.</div>
                </div>
            </div>
            <div class="accordion-item bg-transparent border-secondary">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-dark text-light shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Can I return products?</button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted lh-lg">Yes. Returns are accepted within 14 days if the item remains unused with tags attached.</div>
                </div>
            </div>
            <div class="accordion-item bg-transparent border-secondary">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-dark text-light shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Do you offer cash on delivery?</button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted lh-lg">Yes, Velvet Vogue provides secure Cash on Delivery options for selected regions.</div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>