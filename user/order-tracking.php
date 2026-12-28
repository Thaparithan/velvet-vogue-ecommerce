<?php
session_start();
$pageTitle = "Order Tracking | Velvet Vogue";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css"> 
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
                <?php else: ?>
                    <li class="nav-item ms-3">
                        <a class="btn btn-outline-gold rounded-pill px-4 btn-sm" href="../login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5">Track Your Order</h1>
        <p class="text-muted">Enter your order ID to check delivery status.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card bg-secondary-dark border-0 shadow-lg rounded-4">
                <div class="card-body p-5">
                    <form>
                        <div class="mb-4">
                            <label class="form-label text-light">Order ID</label>
                            <input type="text" class="form-control bg-dark border-secondary text-light py-3" placeholder="Enter Order ID">
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3 rounded-pill fw-bold">Track Order</button>
                    </form>
                    <div class="mt-5">
                        <h5 class="fw-bold text-gold mb-4">Order Status</h5>
                        <div class="d-flex justify-content-between text-center">
                            <div>
                                <div class="bg-success rounded-circle mx-auto mb-2" style="width: 18px; height: 18px;"></div>
                                <small class="text-light">Confirmed</small>
                            </div>
                            <div>
                                <div class="bg-success rounded-circle mx-auto mb-2" style="width: 18px; height: 18px;"></div>
                                <small class="text-light">Packed</small>
                            </div>
                            <div>
                                <div class="bg-warning rounded-circle mx-auto mb-2" style="width: 18px; height: 18px;"></div>
                                <small class="text-light">Shipping</small>
                            </div>
                            <div>
                                <div class="bg-secondary rounded-circle mx-auto mb-2" style="width: 18px; height: 18px;"></div>
                                <small class="text-muted">Delivered</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-light pt-5 pb-3 mt-5 border-top border-secondary">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="text-uppercase fw-bold text-gold mb-4"><i class="fa-solid fa-gem me-2"></i>Velvet Vogue</h5>
                <p class="text-muted small pe-lg-4">Discover luxury, modern fashion tailored for you. Experience premium quality, seamless shopping, and trendsetting styles all in one place.</p>
                <div class="social-links mt-3">
                    <a href="javascript:void(0)" class="text-light me-3 hover-gold fs-5 transition-all"><i class="fa-brands fa-instagram"></i></a>
                    <a href="javascript:void(0)" class="text-light me-3 hover-gold fs-5 transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="javascript:void(0)" class="text-light me-3 hover-gold fs-5 transition-all"><i class="fa-brands fa-twitter"></i></a>
                    <a href="javascript:void(0)" class="text-light me-3 hover-gold fs-5 transition-all"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold mb-4">Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="../index.php" class="text-muted text-decoration-none hover-gold transition-all">Home</a></li>
                    <li class="mb-2"><a href="../shop.php" class="text-muted text-decoration-none hover-gold transition-all">Shop</a></li>
                    <li class="mb-2"><a href="../about.php" class="text-muted text-decoration-none hover-gold transition-all">About Us</a></li>
                    <li class="mb-2"><a href="../contact.php" class="text-muted text-decoration-none hover-gold transition-all">Contact</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold mb-4">Customer Care</h6>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="dashboard.php" class="text-muted text-decoration-none hover-gold transition-all">My Account</a></li>
                    <li class="mb-2"><a href="order-tracking.php" class="text-muted text-decoration-none hover-gold transition-all">Order Tracking</a></li>
                    <li class="mb-2"><a href="wishlist.php" class="text-muted text-decoration-none hover-gold transition-all">Wishlist</a></li>
                    <li class="mb-2"><a href="../contact.php" class="text-muted text-decoration-none hover-gold transition-all">FAQ</a></li>
                </ul>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <h6 class="text-uppercase fw-bold mb-4">Newsletter</h6>
                <p class="text-muted small">Subscribe to get special offers, free giveaways, and once-in-a-lifetime deals.</p>
                <form class="mt-3">
                    <div class="input-group mb-3">
                        <input type="email" class="form-control bg-transparent text-light border-secondary" placeholder="Enter your email" aria-label="Enter your email" required>
                        <button class="btn btn-gold" type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="border-secondary mt-5 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="small text-muted mb-0">&copy; <?php echo date('Y'); ?> Velvet Vogue. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <p class="small text-muted mb-0" style="opacity: 0.6; font-size: 0.75rem; letter-spacing: 1px;">Crafted by ZYNOR || THAPARITHAN</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>