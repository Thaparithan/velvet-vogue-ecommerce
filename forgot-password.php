<?php

require_once 'includes/db_connection.php';
$pageTitle = "Forgot Password";
include 'includes/header.php';
include 'includes/navbar.php';

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    
    $message = "If an account with that email exists, an OTP has been sent to it.";
}
?>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-secondary-dark border-0 shadow-lg animate-on-scroll">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-lock fs-1 text-gold mb-3"></i>
                        <h2 class="fw-bold">Password Recovery</h2>
                        <p class="text-muted">Enter your email to receive a verification code</p>
                    </div>
                    
                    <?php if(!empty($message)): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="forgot-password.php">
                        <div class="mb-4">
                            <label class="form-label text-light">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-4" required>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 rounded-pill py-2 fw-bold">Send OTP</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="login.php" class="text-gold text-decoration-none"><i class="fa-solid fa-arrow-left me-2"></i>Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
