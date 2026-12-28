<?php

require_once 'includes/db_connection.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Dummy data array to match the shop page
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

// Fallback to product 1 if ID doesn't exist
$current_product = isset($dummyProducts[$product_id]) ? $dummyProducts[$product_id] : $dummyProducts[1];

$product = [
    'id' => $product_id,
    'name' => $current_product['name'],
    'price' => $current_product['price'],
    'image' => $current_product['img'],
    'description' => 'A wardrobe essential. Meticulously crafted for perfect fit and comfort. Perfect for elevating your everyday style.',
    'material' => 'Premium Blend',
    'brand' => 'Velvet Exclusive',
    'stock' => 12,
    'rating' => 4.8,
    'reviews_count' => 24
];

// Query real database product if exists
try {
    $pStmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $pStmt->execute([$product_id]);
    $dbProd = $pStmt->fetch();
    if ($dbProd) {
        $product['id'] = $dbProd['id'];
        $product['name'] = $dbProd['name'];
        $product['price'] = $dbProd['price'];
        if (!empty($dbProd['image_url'])) $product['image'] = $dbProd['image_url'];
        if (!empty($dbProd['description'])) $product['description'] = $dbProd['description'];
        if (!empty($dbProd['stock_quantity'])) $product['stock'] = $dbProd['stock_quantity'];
    }
} catch (Exception $e) {}

$pageTitle = $product['name'];
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5 my-3">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-gold text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="shop.php" class="text-gold text-decoration-none">Shop</a></li>
            <li class="breadcrumb-item active text-light" aria-current="page"><?php echo $product['name']; ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        
        <div class="col-lg-6">
            <div class="position-sticky" style="top: 100px;">
                <div class="card bg-secondary-dark border-0 rounded-3 overflow-hidden mb-3">
                    <img id="mainProductImage" src="<?php echo $product['image']; ?>" class="img-fluid w-100" alt="<?php echo $product['name']; ?>" style="aspect-ratio: 3/4; object-fit: cover;">
                </div>
                <div class="row g-2">
                    <div class="col-3">
                        <img src="<?php echo $product['image']; ?>" class="img-fluid rounded cursor-pointer opacity-100 border border-gold" alt="Thumb 1" onclick="document.getElementById('mainProductImage').src=this.src;">
                    </div>
                    <div class="col-3">
                        <img src="https://images.unsplash.com/photo-1592878904946-b3cd8ae243d0?q=80&w=1780&auto=format&fit=crop" class="img-fluid rounded cursor-pointer opacity-75 hover-opacity-100" alt="Thumb 2" onclick="document.getElementById('mainProductImage').src=this.src;">
                    </div>
                    <div class="col-3">
                        <img src="https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?q=80&w=1780&auto=format&fit=crop" class="img-fluid rounded cursor-pointer opacity-75 hover-opacity-100" alt="Thumb 3" onclick="document.getElementById('mainProductImage').src=this.src;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <h1 class="fw-bold mb-2"><?php echo $product['name']; ?></h1>
            <div class="d-flex align-items-center mb-3">
                <div class="text-gold me-2">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <span class="text-muted small">(<?php echo $product['reviews_count']; ?> customer reviews)</span>
            </div>
            
            <h3 class="fw-bold text-gold mb-4">Rs. <?php echo number_format($product['price'], 2); ?></h3>
            
            <p class="text-muted mb-4 lh-lg"><?php echo $product['description']; ?></p>

            <form action="cart_action.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="mb-4">
                    <h6 class="fw-bold text-light mb-3">Color</h6>
                    <div class="d-flex gap-2">
                        <div class="color-swatch active-swatch border border-secondary rounded-circle" 
                             style="width: 35px; height: 35px; background-color: #000; cursor: pointer;"
                             data-image="<?php echo $product['image']; ?>"
                             data-target="mainProductImage"
                             onclick="document.getElementById('selected_color').value='Black'">
                        </div>
                        <div class="color-swatch border border-secondary rounded-circle" 
                             style="width: 35px; height: 35px; background-color: #800000; cursor: pointer;"
                             data-image="https://images.unsplash.com/photo-1592878904946-b3cd8ae243d0?q=80&w=1780&auto=format&fit=crop"
                             data-target="mainProductImage"
                             onclick="document.getElementById('selected_color').value='Red'">
                        </div>
                        <div class="color-swatch border border-secondary rounded-circle" 
                             style="width: 35px; height: 35px; background-color: #fff; cursor: pointer;"
                             data-image="https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?q=80&w=1780&auto=format&fit=crop"
                             data-target="mainProductImage"
                             onclick="document.getElementById('selected_color').value='White'">
                        </div>
                    </div>
                    <input type="hidden" name="color" id="selected_color" value="Black">
                    <style>
                        .active-swatch { box-shadow: 0 0 0 2px var(--primary-black), 0 0 0 4px var(--gold-accent); }
                    </style>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold text-light mb-3">Size</h6>
                        <a href="#" class="text-gold small text-decoration-none">Size Guide</a>
                    </div>
                    <style>
                        .btn-check:checked + .btn {
                            background-color: var(--gold-accent) !important;
                            border-color: var(--gold-accent) !important;
                            color: #000 !important;
                            font-weight: bold;
                            box-shadow: 0 0 10px rgba(212, 175, 55, 0.4);
                        }
                    </style>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="size" id="sizeS" value="S" autocomplete="off">
                        <label class="btn btn-outline-secondary text-light" for="sizeS">S</label>

                        <input type="radio" class="btn-check" name="size" id="sizeM" value="M" autocomplete="off" checked>
                        <label class="btn btn-outline-secondary text-light" for="sizeM">M</label>

                        <input type="radio" class="btn-check" name="size" id="sizeL" value="L" autocomplete="off">
                        <label class="btn btn-outline-secondary text-light" for="sizeL">L</label>

                        <input type="radio" class="btn-check" name="size" id="sizeXL" value="XL" autocomplete="off">
                        <label class="btn btn-outline-secondary text-light" for="sizeXL">XL</label>
                    </div>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-md-4">
                        <div class="input-group">
                            <button class="btn btn-outline-secondary px-3" type="button" onclick="var q=document.getElementById('qty'); if(q.value>1) q.value--;">-</button>
                            <input type="text" class="form-control text-center bg-dark text-light border-secondary" id="qty" name="quantity" value="1" readonly>
                            <button class="btn btn-outline-secondary px-3" type="button" onclick="document.getElementById('qty').value++;">+</button>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-gold w-100 rounded-pill py-2 fw-bold text-uppercase d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-cart-shopping me-2"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </form>

            <div class="card bg-transparent border-secondary mb-4">
                <div class="card-body">
                    <ul class="list-unstyled mb-0 text-muted small">
                        <li class="mb-2"><strong class="text-light me-2">Availability:</strong> <?php echo $product['stock'] > 0 ? '<span class="text-success">In Stock ('.$product['stock'].')</span>' : '<span class="text-danger">Out of Stock</span>'; ?></li>
                        <li class="mb-2"><strong class="text-light me-2">Material:</strong> <?php echo $product['material']; ?></li>
                        <li><strong class="text-light me-2">Brand:</strong> <?php echo $product['brand']; ?></li>
                    </ul>
                </div>
            </div>
            
            <div class="accordion accordion-flush bg-transparent" id="productAccordion">
                <div class="accordion-item bg-transparent border-secondary">
                    <h2 class="accordion-header">
                        <button class="accordion-button bg-transparent text-light shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShipping">
                            Shipping & Returns
                        </button>
                    </h2>
                    <div id="collapseShipping" class="accordion-collapse collapse show" data-bs-parent="#productAccordion">
                        <div class="accordion-body text-muted small lh-lg">
                            We offer free island-wide delivery in Sri Lanka for orders above Rs. 10,000. Standard delivery takes 2-4 working days. Returns are accepted within 14 days of delivery provided the item is unworn and has original tags attached.
                        </div>
                    </div>
                </div>
                <div class="accordion-item bg-transparent border-secondary">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-light shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReviews">
                            Reviews (<?php echo $product['reviews_count']; ?>)
                        </button>
                    </h2>
                    <div id="collapseReviews" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                        <div class="accordion-body text-muted">
                            <p class="fst-italic">"Excellent quality and perfect fit! Highly recommended." - Kamal D.</p>
                            <hr class="border-secondary">
                            <p class="fst-italic">"The material is premium and the delivery was very fast." - Sarah M.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>