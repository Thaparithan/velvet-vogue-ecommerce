<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
require_once '../includes/db_connection.php';

// --- HANDLE ADD / EDIT PRODUCT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    try {
        $name = trim($_POST['name'] ?? '');
        $cat_id = intval($_POST['category_id'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        $desc = trim($_POST['description'] ?? '');
        $image = trim($_POST['image_url'] ?? '');

        // Validation for Price (A-T07)
        if (!isset($_POST['price']) || trim($_POST['price']) === '') {
            $_SESSION['form_error'] = "Price is required";
            header("Location: products.php");
            exit();
        }
        $price = floatval($_POST['price']);

        // Validation for Image File Format (A-T08)
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $fileName = $_FILES['image_file']['name'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed)) {
                $_SESSION['form_error'] = "Only JPG, PNG, WebP files allowed";
                header("Location: products.php");
                exit();
            }
            // If valid upload, move it or set image path
            $targetDir = "../assets/images/products/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $targetFile = $targetDir . time() . '_' . basename($fileName);
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFile)) {
                $image = $targetFile;
            }
        }

        if (empty($image)) {
            $image = "https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1936&auto=format&fit=crop";
        }

        if ($_POST['action'] == 'add' && !empty($name)) {
            $stmt = $pdo->prepare("INSERT INTO products (name, category_id, price, stock_quantity, description, image_url) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $cat_id, $price, $stock, $desc, $image]);
            $_SESSION['success_msg'] = "Product added successfully!";
        } elseif ($_POST['action'] == 'edit' && !empty($name)) {
            $id = intval($_POST['product_id']);
            $stmt = $pdo->prepare("UPDATE products SET name=?, category_id=?, price=?, stock_quantity=?, description=?, image_url=? WHERE id=?");
            $stmt->execute([$name, $cat_id, $price, $stock, $desc, $image, $id]);
            $_SESSION['success_msg'] = "Product updated successfully!";
        }
    } catch(PDOException $e) {
        $_SESSION['db_error'] = "Database Error: " . $e->getMessage();
    }
    header("Location: products.php");
    exit();
}

// --- HANDLE DELETE PRODUCT ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = "Product removed successfully!";
    }
    header("Location: products.php");
    exit();
}

// Fetch categories for the dropdowns
$catStmt = $pdo->query("SELECT * FROM categories");
$categories = $catStmt->fetchAll();

// --- SEARCH LOGIC ---
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$whereClause = "";
$params = [];
if (!empty($searchQuery)) {
    $whereClause = "WHERE products.name LIKE ?";
    $params[] = "%$searchQuery%";
}

// Fetch Products with category names
$query = "SELECT products.*, categories.name as category_name 
          FROM products 
          LEFT JOIN categories ON products.category_id = categories.id 
          $whereClause ORDER BY products.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Velvet Vogue Admin</title>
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
                <h5 class="text-uppercase fw-bold text-gold mb-0"><i class="fa-solid fa-gem me-2"></i>Velvet Vogue</h5>
            </div>
            <div class="p-3 flex-grow-1">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="products.php"><i class="fa-solid fa-tags me-2"></i> Products</a></li>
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
                <h5 class="mb-0 fw-bold">Manage Products</h5>
                <span class="text-gold small"><i class="fa-solid fa-shield-halved me-1"></i> Admin Panel</span>
            </header>

            <div class="p-4 p-md-5">
                <?php if(isset($_SESSION['form_error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-4 shadow" id="formErrorAlert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <?php echo $_SESSION['form_error']; unset($_SESSION['form_error']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['success_msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4 shadow" id="formSuccessAlert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['db_error'])): ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['db_error']; unset($_SESSION['db_error']); ?></div>
                <?php endif; ?>

                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center p-4 border-bottom border-secondary">
                        <form action="products.php" method="GET" class="d-flex w-50 m-0">
                            <input type="text" name="search" class="form-control bg-dark border-secondary text-light w-75 me-2" placeholder="Search products..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button type="submit" class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
                            <?php if(!empty($searchQuery)): ?><a href="products.php" class="btn btn-link text-danger ms-2">Clear</a><?php endif; ?>
                        </form>
                        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addProductModal" id="btnAddProduct"><i class="fa-solid fa-plus me-2"></i>Add Product</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-4 text-muted fw-normal">Image</th>
                                    <th class="text-muted fw-normal">Product Name</th>
                                    <th class="text-muted fw-normal">Category</th>
                                    <th class="text-muted fw-normal">Price</th>
                                    <th class="text-muted fw-normal">Stock</th>
                                    <th class="pe-4 text-muted fw-normal text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($products)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">No products found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($products as $prod): ?>
                                    <tr id="product-row-<?php echo $prod['id']; ?>">
                                        <td class="ps-4 py-3">
                                            <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" class="rounded bg-dark border border-secondary" width="40" height="40" style="object-fit: cover;">
                                        </td>
                                        <td class="fw-bold product-name-cell"><?php echo htmlspecialchars($prod['name']); ?></td>
                                        <td><?php echo htmlspecialchars($prod['category_name'] ?? 'Uncategorized'); ?></td>
                                        <td class="product-price-cell">Rs. <?php echo number_format($prod['price'], 2); ?></td>
                                        <td><span class="badge bg-success"><?php echo $prod['stock_quantity']; ?> in stock</span></td>
                                        <td class="pe-4 text-end">
                                            <button class="btn btn-sm btn-outline-warning me-1 btn-edit-product" onclick="openEditProductModal(<?php echo htmlspecialchars(json_encode($prod)); ?>)" title="Edit Product">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <a href="products.php?delete=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-product" onclick="return confirm('Delete this product?');" title="Delete Product">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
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

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-secondary-dark border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold fw-bold"><i class="fa-solid fa-plus-circle me-2"></i>Add New Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="products.php" method="POST" enctype="multipart/form-data" id="addProductForm">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="add">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small text-muted">Product Name *</label>
                            <input type="text" name="name" id="add_prod_name" class="form-control bg-dark border-secondary text-light" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Category *</label>
                            <select name="category_id" id="add_prod_cat" class="form-select bg-dark border-secondary text-light" required>
                                <option value="">Select a category...</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Price (Rs.) *</label>
                            <input type="number" step="0.01" name="price" id="add_prod_price" class="form-control bg-dark border-secondary text-light">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Stock Qty *</label>
                            <input type="number" name="stock" id="add_prod_stock" class="form-control bg-dark border-secondary text-light" value="10" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Available Sizes</label>
                            <input type="text" name="sizes" id="add_prod_sizes" class="form-control bg-dark border-secondary text-light" placeholder="S, M, L, XL" value="S, M, L, XL">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Colour</label>
                            <input type="text" name="colour" id="add_prod_colour" class="form-control bg-dark border-secondary text-light" placeholder="e.g. Black, Emerald, Red" value="Black">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Upload Product Image (JPG, PNG, WebP)</label>
                            <input type="file" name="image_file" id="add_prod_image_file" class="form-control bg-dark border-secondary text-light" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Or Image URL</label>
                            <input type="url" name="image_url" id="add_prod_image_url" class="form-control bg-dark border-secondary text-light" placeholder="https://images.unsplash.com/...">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small text-muted">Description</label>
                            <textarea name="description" id="add_prod_desc" class="form-control bg-dark border-secondary text-light" rows="3" placeholder="Detailed product description..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold fw-bold" id="btnSaveProduct">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-secondary-dark border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="products.php" method="POST" id="editProductForm">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="product_id" id="edit_prod_id">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small text-muted">Product Name</label>
                            <input type="text" name="name" id="edit_prod_name" class="form-control bg-dark border-secondary text-light" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Category</label>
                            <select name="category_id" id="edit_prod_cat" class="form-select bg-dark border-secondary text-light" required>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Price (Rs.) *</label>
                            <input type="number" step="0.01" name="price" id="edit_prod_price" class="form-control bg-dark border-secondary text-light" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Stock Qty</label>
                            <input type="number" name="stock" id="edit_prod_stock" class="form-control bg-dark border-secondary text-light" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small text-muted">Image URL</label>
                            <input type="url" name="image_url" id="edit_prod_image_url" class="form-control bg-dark border-secondary text-light" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small text-muted">Description</label>
                            <textarea name="description" id="edit_prod_desc" class="form-control bg-dark border-secondary text-light" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold fw-bold" id="btnUpdateProduct">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openEditProductModal(prod) {
    document.getElementById('edit_prod_id').value = prod.id;
    document.getElementById('edit_prod_name').value = prod.name;
    document.getElementById('edit_prod_cat').value = prod.category_id;
    document.getElementById('edit_prod_price').value = prod.price;
    document.getElementById('edit_prod_stock').value = prod.stock_quantity;
    document.getElementById('edit_prod_image_url').value = prod.image_url;
    document.getElementById('edit_prod_desc').value = prod.description || '';
    
    var modal = new bootstrap.Modal(document.getElementById('editProductModal'));
    modal.show();
}
</script>
</body>
</html>
