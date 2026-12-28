<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

require_once '../includes/db_connection.php';

// --- HANDLE ADD CATEGORY ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = trim($_POST['category_name']);
    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            $_SESSION['cat_success'] = "Category '$name' added successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $_SESSION['cat_error'] = "Category '$name' already exists.";
            } else {
                $_SESSION['cat_error'] = "Database error: " . $e->getMessage();
            }
        }
    }
    header("Location: categories.php");
    exit();
}

// --- HANDLE EDIT CATEGORY ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = intval($_POST['category_id']);
    $name = trim($_POST['category_name']);
    if (!empty($name) && $id > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            $_SESSION['cat_success'] = "Category updated successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $_SESSION['cat_error'] = "Category '$name' already exists.";
            } else {
                $_SESSION['cat_error'] = "Database error: " . $e->getMessage();
            }
        }
    }
    header("Location: categories.php");
    exit();
}

// --- HANDLE DELETE CATEGORY ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        // Check if category has associated products (A-T13)
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $checkStmt->execute([$id]);
        $prodCount = $checkStmt->fetchColumn();

        if ($prodCount > 0) {
            $_SESSION['cat_error'] = "Cannot delete — category has products";
        } else {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['cat_success'] = "Category deleted successfully!";
        }
    }
    header("Location: categories.php");
    exit();
}

// --- SEARCH & PAGINATION LOGIC ---
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$limit = 5; // Show 5 categories per page
$offset = ($page - 1) * $limit;

$whereClause = "";
$params = [];
if (!empty($searchQuery)) {
    $whereClause = "WHERE name LIKE ?";
    $params[] = "%$searchQuery%";
}

// Get total count for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) FROM categories $whereClause");
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = ceil($totalItems / $limit);
if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// Fetch categories for the current page
$stmt = $pdo->prepare("SELECT * FROM categories $whereClause ORDER BY id DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | Velvet Vogue Admin</title>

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
                <h5 class="text-uppercase fw-bold text-gold mb-0">
                    <i class="fa-solid fa-gem me-2"></i>Velvet Vogue
                </h5>
            </div>
            <div class="p-3 flex-grow-1">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="products.php"><i class="fa-solid fa-tags me-2"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="categories.php"><i class="fa-solid fa-layer-group me-2"></i> Categories</a></li>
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
                <h5 class="mb-0 fw-bold">Manage Categories</h5>
                <div class="d-flex align-items-center">
                    <div class="position-relative me-3">
                        <i class="fa-solid fa-bell fs-5 text-muted hover-gold cursor-pointer" data-bs-toggle="dropdown"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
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
                <?php if(isset($_SESSION['cat_error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-4 shadow" id="catErrorAlert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        <?php echo $_SESSION['cat_error']; unset($_SESSION['cat_error']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['cat_success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4 shadow" id="catSuccessAlert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <?php echo $_SESSION['cat_success']; unset($_SESSION['cat_success']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center p-4 border-bottom border-secondary">
                        <form action="categories.php" method="GET" class="d-flex w-50 m-0">
                            <input type="text" name="search" class="form-control bg-dark border-secondary text-light w-50 me-2" placeholder="Search categories..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button type="submit" class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
                            <?php if(!empty($searchQuery)): ?>
                                <a href="categories.php" class="btn btn-link text-danger ms-2">Clear</a>
                            <?php endif; ?>
                        </form>
                        
                        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="fa-solid fa-plus me-2"></i>Add Category
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-4 text-muted fw-normal">ID</th>
                                    <th class="text-muted fw-normal">Category Name</th>
                                    <th class="pe-4 text-muted fw-normal text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($categories)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No categories found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($categories as $cat): ?>
                                    <tr>
                                        <td class="ps-4"><?php echo $cat['id']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($cat['name']); ?></td>
                                        <td class="pe-4 text-end">
                                            <button class="btn btn-sm btn-outline-info me-1" onclick="openEditModal(<?php echo $cat['id']; ?>, '<?php echo addslashes(htmlspecialchars($cat['name'])); ?>')">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this category?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if($totalPages > 1): ?>
                    <div class="p-3 border-top border-secondary d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Showing <?php echo count($categories); ?> of <?php echo $totalItems; ?> entries</span>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link bg-dark border-secondary text-light" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($searchQuery); ?>">Previous</a>
                                </li>
                                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <a class="page-link <?php echo ($i == $page) ? 'bg-gold border-gold text-dark' : 'bg-dark border-secondary text-light'; ?>" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($searchQuery); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link bg-dark border-secondary text-light" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($searchQuery); ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-secondary-dark border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold fw-bold">Add New Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="categories.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Category Name</label>
                        <input type="text" name="category_name" class="form-control bg-dark border-secondary text-light" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-secondary-dark border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-info fw-bold">Edit Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="categories.php" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="category_id" id="edit_category_id" value="">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Category Name</label>
                        <input type="text" name="category_name" id="edit_category_name" class="form-control bg-dark border-secondary text-light" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info text-dark fw-bold">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Simple script to pass data into the Edit Modal when the button is clicked
    function openEditModal(id, name) {
        document.getElementById('edit_category_id').value = id;
        document.getElementById('edit_category_name').value = name;
        var editModal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
        editModal.show();
    }
</script>
</body>
</html>