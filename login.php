<?php

require_once 'includes/db_connection.php';
session_start();


if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            
            session_regenerate_id();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email'] = $user['email'];
            
            header("Location: user/dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}

$pageTitle = "Login";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card bg-secondary-dark border-0 shadow-lg animate-on-scroll">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Welcome Back</h2>
                        <p class="text-muted">Sign in to your Velvet Vogue account</p>
                    </div>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="login.php">
                        <div class="mb-3">
                            <label class="form-label text-light">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-4" required>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label class="form-label text-light">Password</label>
                                <a href="forgot-password.php" class="text-gold text-decoration-none small">Forgot Password?</a>
                            </div>
                            <input type="password" name="password" class="form-control rounded-pill px-4" required>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 rounded-pill py-2 fw-bold">Sign In</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Don't have an account? <a href="register.php" class="text-gold text-decoration-none">Register here</a></p>
                        <p class="text-muted mt-2 mb-0"><a href="admin/index.php" class="text-muted text-decoration-none small">Admin Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
