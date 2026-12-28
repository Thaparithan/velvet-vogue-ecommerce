<?php
session_start();
require_once '../includes/db_connection.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$is_customer_redirect = false;

if (isset($_GET['timeout'])) {
    $error = "Session expired. Please log in again.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // First check admins table by username or email
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();

        if ($admin && (password_verify($password, $admin['password']) || $password === $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['last_activity'] = time();
            header("Location: dashboard.php");
            exit();
        } else {
            // Check if this is a customer attempting to login to admin panel (A-T03)
            $stmtUser = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmtUser->execute([$username]);
            $customer = $stmtUser->fetch();

            if ($customer && (password_verify($password, $customer['password']) || $password === $customer['password'])) {
                // Customer account verified, deny admin access and redirect to customer page
                $error = "Access denied: Customer account detected. Redirecting to customer page...";
                $is_customer_redirect = true;
            } else {
                $error = "Invalid credentials.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Velvet Vogue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <?php if($is_customer_redirect): ?>
    <meta http-equiv="refresh" content="3;url=../index.php">
    <?php endif; ?>
</head>
<body class="bg-black d-flex align-items-center justify-content-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <h2 class="text-uppercase fw-bold text-gold mb-0"><i class="fa-solid fa-gem me-2"></i>Velvet Vogue</h2>
                <p class="text-muted mt-2">Admin Control Panel</p>
            </div>
            
            <div class="card bg-secondary-dark border-0 shadow-lg p-4 rounded-4">
                <?php if(!empty($error)): ?>
                    <div class="alert <?php echo $is_customer_redirect ? 'alert-warning' : 'alert-danger'; ?> py-2 text-center small" id="loginAlert">
                        <i class="fa-solid <?php echo $is_customer_redirect ? 'fa-triangle-exclamation' : 'fa-circle-exclamation'; ?> me-1"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Username or Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-muted"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="username" class="form-control bg-dark border-secondary text-light" placeholder="admin@velvetvogue.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control bg-dark border-secondary text-light" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 fw-bold">Sign In</button>
                    <div class="mt-3">
                        <a href="../index.php" class="btn btn-outline-light w-100 fw-bold">
                        <i class="fa-solid fa-arrow-left me-2"></i> Back to User Page </a>
                    </div>
                </form>
            </div>  
            <div class="text-center mt-4">
                <p class="small text-muted mb-0" style="opacity: 0.6; letter-spacing: 1px;">Crafted by ZYNOR || THAPARITHAN</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
