<?php
// index.php
require_once 'includes/db_connection.php';
$pageTitle = "Home";
include 'includes/header.php';
include 'includes/navbar.php';


$heroImage = "https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=2070&auto=format&fit=crop";
$catMen = "https://images.unsplash.com/photo-1617137968427-85924c800a22?q=80&w=1887&auto=format&fit=crop";
$catWomen = "https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070&auto=format&fit=crop";
$catAccessories = "https://images.unsplash.com/photo-1523170335258-f5ed11844a49?q=80&w=1887&auto=format&fit=crop";
?>

<section class="hero-banner" style="background-image: url('<?php echo $heroImage; ?>');">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-1">
        <div class="row">
            <div class="col-lg-8 col-md-10 animate-on-scroll">
                <span class="text-gold fw-bold tracking-widest text-uppercase mb-2 d-block">New Collection 2026</span>
                <h1 class="display-3 fw-bold text-white mb-4">Elegance meets <br>Modern Style</h1>
                <p class="lead text-light mb-5 fs-5 opacity-75">Discover the latest trends in luxury fashion. Perfectly curated collections for the modern aesthetic.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="shop.php" class="btn btn-gold btn-lg rounded-pill px-5">Shop Now</a>
                    <a href="shop.php?category=Women" class="btn btn-outline-light btn-lg rounded-pill px-5">Women's</a>
                    <a href="shop.php?category=Men" class="btn btn-outline-light btn-lg rounded-pill px-5">Men's</a>
                    <a href="shop.php?category=Accessories" class="btn btn-outline-light btn-lg rounded-pill px-5">Accessories</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-dark">
    <div class="container py-5">
        <div class="text-center mb-5 animate-on-scroll">
            <h2 class="display-6 fw-bold">Shop by Category</h2>
            <div class="mx-auto mt-3 bg-gold" style="height: 3px; width: 60px;"></div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 animate-on-scroll">
                <a href="shop.php?category=Men" class="text-decoration-none">
                    <div class="category-card">
                        <img src="<?php echo $catMen; ?>" alt="Men's Fashion">
                        <div class="category-overlay">
                            <span class="category-title">Men</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 animate-on-scroll" style="animation-delay: 0.2s;">
                <a href="shop.php?category=Women" class="text-decoration-none">
                    <div class="category-card">
                        <img src="<?php echo $catWomen; ?>" alt="Women's Fashion">
                        <div class="category-overlay">
                            <span class="category-title">Women</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 animate-on-scroll" style="animation-delay: 0.4s;">
                <a href="shop.php?category=Accessories" class="text-decoration-none">
                    <div class="category-card">
                        <img src="<?php echo $catAccessories; ?>" alt="Accessories">
                        <div class="category-overlay">
                            <span class="category-title">Accessories</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>


<section class="py-5 bg-secondary-dark">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-end mb-5 animate-on-scroll">
            <div>
                <h2 class="display-6 fw-bold mb-0">Trending Now</h2>
                <div class="mt-3 bg-gold" style="height: 3px; width: 60px;"></div>
            </div>
            <a href="shop.php" class="text-gold text-decoration-none fw-semibold">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            <?php
            
            $dummyProducts = [
                ['id' => 1, 'name' => 'Classic Black Blazer', 'price' => 15000, 'img' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1936&auto=format&fit=crop'],
                ['id' => 2, 'name' => 'Elegant Silk Dress', 'price' => 18500, 'img' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?q=80&w=1983&auto=format&fit=crop'],
                ['id' => 3, 'name' => 'Urban Denim Jacket', 'price' => 12000, 'img' => 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?q=80&w=1887&auto=format&fit=crop'],
                ['id' => 4, 'name' => 'Leather Crossbody Bag', 'price' => 8500, 'img' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=2069&auto=format&fit=crop']
            ];
            
            foreach ($dummyProducts as $index => $prod): 
            ?>
            <div class="col-lg-3 col-md-6 animate-on-scroll" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                <div class="product-card h-100">
                    <div class="product-img-wrapper">
                        <?php if($index == 0) echo '<span class="product-badge badge-new">New</span>'; ?>
                        <img src="<?php echo $prod['img']; ?>" alt="<?php echo $prod['name']; ?>">
                        <div class="product-action">
                            <a href="wishlist_action.php?action=add&id=<?php echo $prod['id']; ?>" class="action-btn" title="Add to Wishlist">
                                <i class="fa-solid fa-heart text-dark"></i>
                            </a>
                            <a href="product.php?id=<?php echo $prod['id']; ?>" class="action-btn" title="View Details">
                                <i class="fa-regular fa-eye text-dark"></i>
                            </a>
                            <a href="cart_action.php?action=add&id=<?php echo $prod['id']; ?>" class="action-btn" title="Add to Cart">
                                <i class="fa-solid fa-cart-shopping text-dark"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-4 text-center">
                        <h5 class="mb-2"><a href="product.php?id=<?php echo $prod['id']; ?>" class="text-light text-decoration-none hover-gold"><?php echo $prod['name']; ?></a></h5>
                        <p class="text-gold fw-bold mb-0">Rs. <?php echo number_format($prod['price'], 2); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<section class="py-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1445205170230-053b83016050?q=80&w=2071&auto=format&fit=crop') center/cover fixed;">
    <div class="container py-5 my-5 text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8 animate-on-scroll">
                <h2 class="display-4 fw-bold text-white mb-3">Summer Clearance Sale</h2>
                <p class="lead text-light mb-4">Up to 50% off on selected items. Limited time offer.</p>
                <a href="shop.php?sale=true" class="btn btn-gold btn-lg rounded-pill px-5">Shop The Sale</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>