<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
require_once '../includes/db_connection.php';
$pageTitle = "My Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Velvet Vogue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand text-uppercase fw-bold text-gold" href="../index.php">
            <i class="fa-solid fa-gem me-2"></i> Velvet Vogue
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="../about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="../contact.php">Contact</a></li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <form class="d-flex position-relative" action="../shop.php" method="GET">
                        <input class="form-control rounded-pill pe-5 search-input bg-transparent text-light"
                               type="search" placeholder="Search..." name="q" required>
                        <button class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-gold" type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="../cart.php">
                        <i class="fa-solid fa-shopping-cart fs-5 text-light hover-gold"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold text-dark cart-count">
                            <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?>
                        </span>
                    </a>
                </li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center hover-gold text-light" href="#" data-bs-toggle="dropdown">
                            <i class="fa-regular fa-user fs-5 me-1"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <li><a class="dropdown-item" href="dashboard.php"><i class="fa-solid fa-chart-line me-2 text-gold"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="order-tracking.php"><i class="fa-solid fa-truck-fast me-2 text-gold"></i>Track Order</a></li>
                            <li><a class="dropdown-item" href="wishlist.php"><i class="fa-solid fa-heart me-2 text-gold"></i>Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../logout.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5 my-3">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card bg-secondary-dark border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <div class="bg-gold text-dark rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-3" style="width: 80px; height: 80px;">
                            <?php echo substr($_SESSION['user_name'], 0, 1); ?>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
                    <p class="text-muted small mb-4"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                    
                    <div class="list-group list-group-flush text-start">
                        <a href="dashboard.php" class="list-group-item list-group-item-action bg-transparent text-gold fw-bold border-secondary px-0">
                            <i class="fa-solid fa-chart-line me-2"></i> Dashboard Overview
                        </a>
                        <a href="order-tracking.php" class="list-group-item list-group-item-action bg-transparent text-light border-secondary px-0 hover-gold">
                            <i class="fa-solid fa-truck-fast me-2"></i> Track Order
                        </a>
                        <a href="wishlist.php" class="list-group-item list-group-item-action bg-transparent text-light border-secondary px-0 hover-gold">
                            <i class="fa-solid fa-heart me-2"></i> Wishlist
                        </a>
                        <a href="../logout.php" class="list-group-item list-group-item-action bg-transparent text-danger border-secondary px-0 border-bottom-0 mt-2">
                            <i class="fa-solid fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-9">
            <h3 class="fw-bold mb-4">Dashboard Overview</h3>
            
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card bg-dark border border-secondary shadow-sm h-100">
                        <div class="card-body p-4 text-center">
                            <i class="fa-solid fa-box text-gold fs-1 mb-3"></i>
                            <h4 class="fw-bold">0</h4>
                            <p class="text-muted mb-0">Total Orders</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-dark border border-secondary shadow-sm h-100">
                        <div class="card-body p-4 text-center">
                            <i class="fa-solid fa-heart text-gold fs-1 mb-3"></i>
                            <h4 class="fw-bold">
                                <?php echo isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : '0'; ?>
                            </h4>
                            <p class="text-muted mb-0">Wishlist Items</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-dark border border-secondary shadow-sm h-100">
                        <div class="card-body p-4 text-center">
                            <i class="fa-solid fa-cart-shopping text-gold fs-1 mb-3"></i>
                            <h4 class="fw-bold">
                                <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : '0'; ?>
                            </h4>
                            <p class="text-muted mb-0">Items in Cart</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card bg-secondary-dark border-0 shadow-sm">
                <div class="card-header bg-transparent border-secondary p-4">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                </div>
                <div class="card-body p-4">
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-box-open fs-1 mb-3 opacity-50"></i>
                        <p>You haven't placed any orders yet.</p>
                        <a href="../shop.php" class="btn btn-outline-gold mt-2">Start Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>