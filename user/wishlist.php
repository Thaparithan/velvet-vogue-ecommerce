<?php
session_start();
$pageTitle = "Wishlist | Velvet Vogue";

// Dummy data array to match the shop products
$dummyProducts = [
    1 => ['name' => 'Classic Black Blazer', 'price' => 15000, 'img' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1936&auto=format&fit=crop'],
    2 => ['name' => 'Elegant Silk Dress', 'price' => 18500, 'img' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?q=80&w=1983&auto=format&fit=crop'],
    3 => ['name' => 'Urban Denim Jacket', 'price' => 12000, 'img' => 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?q=80&w=1887&auto=format&fit=crop'],
    4 => ['name' => 'Leather Crossbody Bag', 'price' => 8500, 'img' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=2069&auto=format&fit=crop'],
    5 => ['name' => 'White Essential Tee', 'price' => 3500, 'img' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=1780&auto=format&fit=crop'],
    6 => ['name' => 'Slim Fit Chinos', 'price' => 7500, 'img' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?q=80&w=1897&auto=format&fit=crop'],
    7 => ['name' => 'Vintage Sunglasses', 'price' => 4200, 'img' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2080&auto=format&fit=crop'],
    8 => ['name' => 'Leather Ankle Boots', 'price' => 22000, 'img' => 'https://images.unsplash.com/photo-1608667508764-33cf0726b13a?q=80&w=2080&auto=format&fit=crop']
];

$wishlistCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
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
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold display-5 mb-2">My Wishlist</h1>
            <p class="text-muted mb-0">Your favorite luxury collections.</p>
        </div>
        <span class="badge bg-gold text-dark px-4 py-3 fs-6"><?php echo $wishlistCount; ?> Items</span>
    </div>
    
    <div class="row g-4">
        <?php if ($wishlistCount == 0): ?>
            <div class="col-12 text-center py-5">
                <i class="fa-regular fa-heart fs-1 text-muted mb-3 opacity-50"></i>
                <h4 class="text-muted">Your wishlist is empty.</h4>
                <a href="../shop.php" class="btn btn-outline-gold mt-3">Explore Collection</a>
            </div>
        <?php else: ?>
            <?php foreach ($_SESSION['wishlist'] as $pid): ?>
                <?php if(isset($dummyProducts[$pid])): $prod = $dummyProducts[$pid]; ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card bg-secondary-dark border-0 shadow-lg h-100 rounded-4 overflow-hidden">
                        <img src="<?php echo $prod['img']; ?>" class="card-img-top" alt="<?php echo $prod['name']; ?>" style="height: 350px; object-fit: cover;">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-2"><?php echo $prod['name']; ?></h4>
                            <h5 class="text-gold fw-bold mb-4">Rs. <?php echo number_format($prod['price'], 2); ?></h5>
                            <div class="d-flex gap-2">
                                <a href="../cart_action.php?action=add&id=<?php echo $pid; ?>" class="btn btn-gold rounded-pill flex-fill">Add to Cart</a>
                                <a href="../wishlist_action.php?action=remove&id=<?php echo $pid; ?>" class="btn btn-outline-danger rounded-pill"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer class="bg-dark text-light pt-5 pb-3 mt-5 border-top border-secondary">
    <div class="container text-center">
        <p class="small text-muted mb-0">&copy; <?php echo date('Y'); ?> Velvet Vogue. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>