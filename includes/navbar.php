<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand text-uppercase fw-bold text-gold" href="index.php">
            <i class="fa-solid fa-gem me-2"></i>
            Velvet Vogue
        </a>
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"
                       href="index.php">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'shop.php') ? 'active' : ''; ?>"
                       href="shop.php" id="navProductsLink">
                        Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>"
                       href="about.php">
                        About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>"
                       href="contact.php">
                        Contact
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <form class="d-flex position-relative" action="shop.php" method="GET">
                        <input class="form-control rounded-pill pe-5 search-input bg-transparent text-light"
                               type="search"
                               placeholder="Search..."
                               name="q"
                               aria-label="Search"
                               required>
                        <button class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-gold"
                                type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </form>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative"
                       href="cart.php">
                        <i class="fa-solid fa-shopping-cart fs-5 text-light hover-gold"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold text-dark cart-count">
                            <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?>
                        </span>
                    </a>
                </li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center hover-gold text-light"
                           href="#"
                           id="navbarDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <i class="fa-regular fa-user fs-5 me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark"
                            aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="user/dashboard.php">
                                    <i class="fa-solid fa-chart-line me-2 text-gold"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="user/order-tracking.php">
                                    <i class="fa-solid fa-truck-fast me-2 text-gold"></i>Track Order
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="user/wishlist.php">
                                    <i class="fa-solid fa-heart me-2 text-gold"></i>Wishlist
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="logout.php">
                                    <i class="fa-solid fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-3">
                        <a class="btn btn-outline-gold rounded-pill px-4 btn-sm"
                           href="login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>