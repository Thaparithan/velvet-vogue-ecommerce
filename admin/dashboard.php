<?php
session_start();

// Inactivity timeout check (30 minutes = 1800s) (A-T22)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['last_activity']);
    header("Location: index.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
require_once '../includes/db_connection.php';


try {
    
    $revStmt = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'Completed'");
    $revenue = $revStmt->fetchColumn() ?: 0;

    
    $ordStmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $totalOrders = $ordStmt->fetchColumn();

    
    $prodStmt = $pdo->query("SELECT COUNT(*) FROM products");
    $totalProducts = $prodStmt->fetchColumn();

    
    $userStmt = $pdo->query("SELECT COUNT(*) FROM users");
    $totalUsers = $userStmt->fetchColumn();

    
    $recentStmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
    $recentOrders = $recentStmt->fetchAll();
} catch (PDOException $e) {
    
    $revenue = 0; $totalOrders = 0; $totalProducts = 0; $totalUsers = 0; $recentOrders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Velvet Vogue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-sidebar { min-height: 100vh; background-color: var(--secondary-dark); border-right: 1px solid #333; }
        .nav-link-admin { color: #aaa; padding: 12px 20px; transition: all 0.3s; border-radius: 6px; margin-bottom: 5px; }
        .nav-link-admin:hover, .nav-link-admin.active { background-color: rgba(212, 175, 55, 0.1); color: var(--gold-accent); }
        .stat-card { background-color: var(--secondary-dark); border: 1px solid #333; border-radius: 8px; }
    </style>
</head>
<body class="bg-dark">

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 px-0 admin-sidebar d-flex flex-column">
            <div class="p-4 border-bottom border-secondary text-center">
                <a href="../index.php" class="text-decoration-none" target="_blank">
                    <h5 class="text-uppercase fw-bold text-gold mb-0"><i class="fa-solid fa-gem me-2"></i>Velvet Vogue</h5>
                </a>
                <span class="badge bg-danger mt-2">Admin Panel</span>
            </div>
            <div class="p-3 flex-grow-1">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="dashboard.php"><i class="fa-solid fa-gauge me-2 w-20px"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="products.php"><i class="fa-solid fa-tags me-2"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="categories.php"><i class="fa-solid fa-layer-group me-2"></i> Categories</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="orders.php"><i class="fa-solid fa-cart-shopping me-2"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="users.php"><i class="fa-solid fa-users me-2"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="inquiries.php"><i class="fa-solid fa-envelope me-2"></i> Inquiries</a></li>
                </ul>
            </div>
            <div class="p-3 border-top border-secondary">
                <a href="logout.php" class="btn btn-outline-danger w-100"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 p-0">
            <header class="bg-secondary-dark border-bottom border-secondary p-3 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="mb-0 fw-bold">Dashboard Overview</h5>
                <div class="d-flex align-items-center">
                    <div class="position-relative me-3">
                        <i class="fa-solid fa-bell fs-5 text-muted hover-gold cursor-pointer" data-bs-toggle="dropdown"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark mt-2 shadow">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><a class="dropdown-item small text-muted" href="#">No new notifications</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <div class="d-flex align-items-center cursor-pointer" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=d4af37&color=000" class="rounded-circle me-2" width="35" height="35" alt="Admin">
                            <span class="fw-bold small text-light dropdown-toggle"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark mt-2 shadow">
                            <li><a class="dropdown-item" href="dashboard.php"><i class="fa-solid fa-gauge me-2 text-gold"></i> Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <div class="p-4 p-md-5">
                <div class="row g-4 mb-5">
                    <div class="col-sm-6 col-lg-3">
                        <div class="stat-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-muted mb-0">Total Revenue</h6>
                                <div class="bg-dark p-2 rounded text-success"><i class="fa-solid fa-dollar-sign"></i></div>
                            </div>
                            <h3 class="fw-bold text-gold">Rs. <?php echo number_format($revenue, 2); ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="stat-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-muted mb-0">Total Orders</h6>
                                <div class="bg-dark p-2 rounded text-info"><i class="fa-solid fa-cart-shopping"></i></div>
                            </div>
                            <h3 class="fw-bold"><?php echo $totalOrders; ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="stat-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-muted mb-0">Total Products</h6>
                                <div class="bg-dark p-2 rounded text-warning"><i class="fa-solid fa-tags"></i></div>
                            </div>
                            <h3 class="fw-bold"><?php echo $totalProducts; ?></h3>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="stat-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-muted mb-0">Total Users</h6>
                                <div class="bg-dark p-2 rounded text-primary"><i class="fa-solid fa-users"></i></div>
                            </div>
                            <h3 class="fw-bold"><?php echo $totalUsers; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="stat-card h-100">
                            <div class="d-flex justify-content-between align-items-center p-4 border-bottom border-secondary">
                                <h5 class="fw-bold mb-0">Recent Orders</h5>
                                <a href="orders.php" class="btn btn-sm btn-outline-gold">View All</a>
                            </div>
                            <div class="p-0 table-responsive">
                                <table class="table table-dark table-hover mb-0 align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="ps-4 text-muted fw-normal">Order ID</th>
                                            <th class="text-muted fw-normal">Total</th>
                                            <th class="text-muted fw-normal">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($recentOrders)): ?>
                                            <tr><td colspan="3" class="text-center py-5 text-muted">No recent orders found.</td></tr>
                                        <?php else: ?>
                                            <?php foreach($recentOrders as $order): ?>
                                            <tr>
                                                <td class="ps-4">#<?php echo $order['id']; ?></td>
                                                <td>Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>