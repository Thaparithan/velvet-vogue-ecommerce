<?php
// shop.php
require_once 'includes/db_connection.php';
$pageTitle = "Shop Collection";
include 'includes/header.php';
include 'includes/navbar.php';

// Initialize filter variables
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$max_price = (isset($_GET['max_price']) && $_GET['max_price'] !== '') ? floatval($_GET['max_price']) : 50000;
if (isset($_GET['price_preset']) && $_GET['price_preset'] !== '') {
    $max_price = floatval($_GET['price_preset']);
}
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';

$allCategories = [];
$filteredProducts = [];
$db_error = "";

try {
    // Fetch all REAL categories for the sidebar
    $catStmt = $pdo->query("SELECT * FROM categories");
    $allCategories = $catStmt->fetchAll();

    // --- FETCH REAL PRODUCTS FROM DATABASE ---
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.price <= :max_price";
    $params = [':max_price' => $max_price];

    if (!empty($category_filter)) {
        $sql .= " AND c.name = :cat";
        $params[':cat'] = $category_filter;
    }

    if (!empty($searchQuery)) {
        $sql .= " AND p.name LIKE :search";
        $params[':search'] = "%$searchQuery%";
    }

    if ($sort === 'price_low') {
        $sql .= " ORDER BY p.price ASC";
    } elseif ($sort === 'price_high') {
        $sql .= " ORDER BY p.price DESC";
    } else {
        $sql .= " ORDER BY p.id DESC"; // latest
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $filteredProducts = $stmt->fetchAll();

} catch (PDOException $e) {
    // CATCH THE ERROR SO WE CAN FIX IT!
    $db_error = "DATABASE ERROR: " . $e->getMessage();
}

// --- PAGINATION LOGIC ---
$itemsPerPage = 6;
$totalItems = count($filteredProducts);
$totalPages = ceil($totalItems / $itemsPerPage);

$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($currentPage < 1) $currentPage = 1;
if ($currentPage > $totalPages && $totalPages > 0) $currentPage = $totalPages;

$startIndex = ($currentPage - 1) * $itemsPerPage;
$pagedProducts = array_slice($filteredProducts, $startIndex, $itemsPerPage);

function getPageUrl($pageNum) {
    $params = $_GET;
    $params['page'] = $pageNum;
    return 'shop.php?' . http_build_query($params);
}
?>

<style>
    .list-view-active .product-grid-item { width: 100% !important; }
    .list-view-active .product-card { display: flex; flex-direction: row; align-items: center; text-align: left !important; }
    .list-view-active .product-img-wrapper { width: 300px; height: 100%; flex-shrink: 0; }
    .list-view-active .product-card .p-4 { text-align: left !important; flex-grow: 1; display: flex; flex-direction: column; justify-content: center; }
    .list-view-active .product-card .d-flex.justify-content-center { justify-content: flex-start !important; }
    @media (max-width: 768px) {
        .list-view-active .product-card { flex-direction: column; }
        .list-view-active .product-img-wrapper { width: 100%; }
    }
</style>

<div class="container py-5">
    
    <?php if(!empty($db_error)): ?>
        <div class="alert alert-danger fw-bold py-4 fs-5 mb-5 shadow border-danger">
            <i class="fa-solid fa-triangle-exclamation me-2 fs-3"></i>
            <?php echo $db_error; ?>
        </div>
    <?php endif; ?>

    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="display-6 fw-bold mb-0">
                <?php 
                if (!empty($searchQuery)) {
                    echo "Search Results for '" . htmlspecialchars($searchQuery) . "'";
                } elseif (!empty($category_filter)) {
                    echo htmlspecialchars($category_filter) . " Collection";
                } else {
                    echo "Shop Collection";
                }
                ?>
            </h2>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <p class="text-muted mb-0">Showing <?php echo count($pagedProducts); ?> of <?php echo $totalItems; ?> products</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-5">
            <div class="card bg-secondary-dark border-0 shadow-sm sticky-top" style="top: 100px; z-index: 1;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 text-gold"><i class="fa-solid fa-filter me-2"></i>Filters</h5>
                    
                    <form action="shop.php" method="GET">
                        <?php if(!empty($searchQuery)): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>"><?php endif; ?>
                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">

                        <div class="mb-4">
                            <h6 class="fw-bold text-light mb-3">Categories</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="category" value="" id="catAll" <?php if(empty($category_filter)) echo 'checked'; ?>>
                                <label class="form-check-label text-muted" for="catAll">All Categories</label>
                            </div>
                            <?php foreach($allCategories as $cat): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="category" value="<?php echo htmlspecialchars($cat['name']); ?>" id="cat_<?php echo $cat['id']; ?>" <?php if($category_filter == $cat['name']) echo 'checked'; ?>>
                                <label class="form-check-label text-muted" for="cat_<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-light mb-3">Price Range</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="price_preset" id="priceAll" value="50000" <?php if($max_price >= 50000) echo 'checked'; ?> onchange="document.getElementById('priceRange').value=50000; document.getElementById('priceVal').innerText='50000';">
                                <label class="form-check-label text-muted" for="priceAll">All Prices</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="price_preset" id="priceUnder50" value="50" <?php if($max_price <= 50) echo 'checked'; ?> onchange="document.getElementById('priceRange').value=50; document.getElementById('priceVal').innerText='50';">
                                <label class="form-check-label text-muted" for="priceUnder50">Under $50</label>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-muted small">Max Price (Rs. / $)</label>
                                <input type="range" class="form-range" name="max_price" min="0" max="50000" step="10" id="priceRange" value="<?php echo $max_price; ?>" oninput="document.getElementById('priceVal').innerText = this.value">
                                <div class="d-flex justify-content-between text-muted small mt-1">
                                    <span>$0</span>
                                    <span>Up to $<span id="priceVal"><?php echo $max_price; ?></span></span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 rounded-pill">Apply Filters</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center bg-secondary-dark p-3 rounded mb-4">
                <div>
                    <button id="btnGrid" class="btn btn-sm btn-outline-light me-2"><i class="fa-solid fa-grid-2 me-1"></i> Grid</button>
                    <button id="btnList" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-list me-1"></i> List</button>
                </div>
                
                <form action="shop.php" method="GET" class="d-flex align-items-center m-0">
                    <?php if(!empty($searchQuery)): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>"><?php endif; ?>
                    <?php if(!empty($category_filter)): ?><input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>"><?php endif; ?>
                    <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">

                    <label class="text-nowrap me-2 mb-0 small">Sort By:</label>
                    <select name="sort" class="form-select form-select-sm bg-dark border-secondary text-light w-auto" onchange="this.form.submit()">
                        <option value="latest" <?php if($sort == 'latest') echo 'selected'; ?>>Latest Arrivals</option>
                        <option value="price_low" <?php if($sort == 'price_low') echo 'selected'; ?>>Price: Low to High</option>
                        <option value="price_high" <?php if($sort == 'price_high') echo 'selected'; ?>>Price: High to Low</option>
                    </select>
                </form>
            </div>

            <div class="row g-4" id="productWrapper">
                <?php if (empty($pagedProducts) && empty($db_error)): ?>
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-box-open fs-1 text-muted mb-3 opacity-50"></i>
                        <h4 class="text-muted mb-3">No products found.</h4>
                        <a href="shop.php" class="btn btn-outline-gold mt-2">Clear Filters</a>
                    </div>
                <?php elseif (!empty($pagedProducts)): ?>
                    <?php foreach ($pagedProducts as $prod): ?>
                    <div class="col-md-4 col-sm-6 animate-on-scroll product-grid-item">
                        <div class="product-card h-100">
                            <div class="product-img-wrapper">
                                <img src="<?php echo htmlspecialchars($prod['image_url'] ?? ''); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" style="background-color:#111;">
                                <div class="product-action">
                                    <a href="wishlist_action.php?action=add&id=<?php echo $prod['id']; ?>" class="action-btn" title="Add to Wishlist"><i class="fa-solid fa-heart text-dark"></i></a>
                                    <a href="product.php?id=<?php echo $prod['id']; ?>" class="action-btn" title="View Details"><i class="fa-regular fa-eye text-dark"></i></a>
                                    <a href="cart_action.php?action=add&id=<?php echo $prod['id']; ?>" class="action-btn" title="Add to Cart"><i class="fa-solid fa-cart-shopping text-dark"></i></a>
                                </div>
                            </div>
                            <div class="p-4 text-center">
                                <p class="text-muted small mb-1"><?php echo htmlspecialchars($prod['category_name'] ?? 'Uncategorized'); ?></p>
                                <h5 class="mb-2 fs-6"><a href="product.php?id=<?php echo $prod['id']; ?>" class="text-light text-decoration-none hover-gold"><?php echo htmlspecialchars($prod['name']); ?></a></h5>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <span class="text-gold fw-bold">Rs. <?php echo number_format($prod['price'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5" aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link bg-dark border-secondary <?php echo ($currentPage <= 1) ? 'text-muted' : 'text-light'; ?>" href="<?php echo getPageUrl($currentPage - 1); ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                        <a class="page-link <?php echo ($i == $currentPage) ? 'bg-gold border-gold text-dark' : 'bg-dark border-secondary text-light'; ?>" href="<?php echo getPageUrl($i); ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                        <a class="page-link bg-dark border-secondary <?php echo ($currentPage >= $totalPages) ? 'text-muted' : 'text-light'; ?>" href="<?php echo getPageUrl($currentPage + 1); ?>">Next</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnGrid = document.getElementById('btnGrid');
    const btnList = document.getElementById('btnList');
    const wrapper = document.getElementById('productWrapper');

    if(btnList && btnGrid && wrapper) {
        btnList.addEventListener('click', function() {
            wrapper.classList.add('list-view-active');
            btnList.classList.replace('btn-outline-secondary', 'btn-outline-light');
            btnGrid.classList.replace('btn-outline-light', 'btn-outline-secondary');
        });

        btnGrid.addEventListener('click', function() {
            wrapper.classList.remove('list-view-active');
            btnGrid.classList.replace('btn-outline-secondary', 'btn-outline-light');
            btnList.classList.replace('btn-outline-light', 'btn-outline-secondary');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>