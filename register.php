<?php

require_once 'includes/db_connection.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars(trim($_POST['first_name']));
    $last_name = htmlspecialchars(trim($_POST['last_name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = htmlspecialchars(trim($_POST['phone']));

    if (empty($first_name)) {
        $error = "Name field is required. Please enter your first name.";
    } elseif (empty($last_name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered.";
        } else {
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, phone) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$first_name, $last_name, $email, $hashed_password, $phone])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

$pageTitle = "Register";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card bg-secondary-dark border-0 shadow-lg animate-on-scroll">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Create an Account</h2>
                        <p class="text-muted">Join Velvet Vogue for exclusive offers</p>
                    </div>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <div class="text-center mt-3">
                            <a href="login.php" class="btn btn-gold w-100 rounded-pill">Go to Login</a>
                        </div>
                    <?php else: ?>

                    <form method="POST" action="register.php">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-light">First Name *</label>
                                <input type="text" name="first_name" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label class="form-label text-light">Last Name *</label>
                                <input type="text" name="last_name" class="form-control rounded-pill px-4" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Email Address *</label>
                            <input type="email" name="email" class="form-control rounded-pill px-4" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Phone Number</label>
                            <input type="text" name="phone" class="form-control rounded-pill px-4">
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-light">Password *</label>
                                <input type="password" name="password" class="form-control rounded-pill px-4" required>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label class="form-label text-light">Confirm Password *</label>
                                <input type="password" name="confirm_password" class="form-control rounded-pill px-4" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 rounded-pill py-2 fw-bold">Register</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Already have an account? <a href="login.php" class="text-gold text-decoration-none">Login here</a></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
