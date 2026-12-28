<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

require_once '../includes/db_connection.php';

// --- HANDLE DELETE ORDER ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['order_msg'] = "Order #$id removed successfully.";
    }
    header("Location: orders.php");
    exit();
}

// --- HANDLE UPDATE STATUS (A-T15) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $id = intval($_POST['order_id']);
    $status = trim($_POST['status']);
    if ($id > 0 && !empty($status)) {
        // First modify enum if needed in mysql, but we can update to Confirmed
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $_SESSION['order_msg'] = "Order #$id status successfully updated to '$status'.";
        } catch(PDOException $e) {
            // In case enum needs modification
            $pdo->query("ALTER TABLE orders MODIFY COLUMN status VARCHAR(50) DEFAULT 'Pending'");
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $_SESSION['order_msg'] = "Order #$id status successfully updated to '$status'.";
        }
    }
    header("Location: orders.php");
    exit();
}

// --- SEARCH & FILTER LOGIC (A-T16) ---
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$statusFilter = isset($_GET['status_filter']) ? trim($_GET['status_filter']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$limit = 10; 
$offset = ($page - 1) * $limit;

$whereConditions = [];
$params = [];

if (!empty($searchQuery)) {
    $whereConditions[] = "(orders.id LIKE ? OR orders.status LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

if (!empty($statusFilter)) {
    $whereConditions[] = "orders.status = ?";
    $params[] = $statusFilter;
}

$whereClause = "";
if (!empty($whereConditions)) {
    $whereClause = "WHERE " . implode(" AND ", $whereConditions);
}

// Get total count
$countQuery = "SELECT COUNT(*) FROM orders $whereClause";
$stmt = $pdo->prepare($countQuery);
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = ceil($totalItems / $limit);
if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// Fetch orders with customer name and date
$query = "SELECT orders.*, CONCAT(users.first_name, ' ', users.last_name) AS customer_name 
          FROM orders 
          LEFT JOIN users ON orders.user_id = users.id 
          $whereClause ORDER BY orders.id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders | Velvet Vogue Admin</title>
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
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="products.php"><i class="fa-solid fa-tags me-2"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="categories.php"><i class="fa-solid fa-layer-group me-2"></i> Categories</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="orders.php"><i class="fa-solid fa-cart-shopping me-2"></i> Orders</a></li>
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
                <h5 class="mb-0 fw-bold">Manage Orders</h5>
                <span class="text-gold small"><i class="fa-solid fa-shield-halved me-1"></i> Admin Panel</span>
            </header>

            <div class="p-4 p-md-5">
                <?php if(isset($_SESSION['order_msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4 shadow" id="orderSuccessAlert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <?php echo $_SESSION['order_msg']; unset($_SESSION['order_msg']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="stat-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-4 border-bottom border-secondary gap-3">
                        <form action="orders.php" method="GET" class="d-flex w-50 m-0">
                            <?php if(!empty($statusFilter)): ?>
                                <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($statusFilter); ?>">
                            <?php endif; ?>
                            <input type="text" name="search" class="form-control bg-dark border-secondary text-light w-75 me-2" placeholder="Search by Order ID or Status..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button type="submit" class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
                            <?php if(!empty($searchQuery) || !empty($statusFilter)): ?><a href="orders.php" class="btn btn-link text-danger ms-2">Reset</a><?php endif; ?>
                        </form>

                        <!-- Status Filter Dropdown / Buttons (A-T16) -->
                        <div class="d-flex align-items-center gap-2">
                            <label class="text-muted small me-1">Filter by Status:</label>
                            <form action="orders.php" method="GET" id="statusFilterForm" class="m-0">
                                <?php if(!empty($searchQuery)): ?>
                                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>">
                                <?php endif; ?>
                                <select name="status_filter" id="status_filter_select" class="form-select form-select-sm bg-dark border-secondary text-light" onchange="this.form.submit()">
                                    <option value="" <?php if(empty($statusFilter)) echo 'selected'; ?>>All Orders</option>
                                    <option value="Pending" <?php if($statusFilter == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Confirmed" <?php if($statusFilter == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                                    <option value="Processing" <?php if($statusFilter == 'Processing') echo 'selected'; ?>>Processing</option>
                                    <option value="Delivered" <?php if($statusFilter == 'Delivered') echo 'selected'; ?>>Delivered</option>
                                    <option value="Cancelled" <?php if($statusFilter == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle" id="ordersTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-4 text-muted fw-normal">Order ID</th>
                                    <th class="text-muted fw-normal">Customer Name</th>
                                    <th class="text-muted fw-normal">Date</th>
                                    <th class="text-muted fw-normal">Total</th>
                                    <th class="text-muted fw-normal">Status</th>
                                    <th class="pe-4 text-muted fw-normal text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($orders)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">No orders found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($orders as $order): ?>
                                    <tr id="order-row-<?php echo $order['id']; ?>">
                                        <td class="ps-4 fw-bold">#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['customer_name'] ?? 'User ID: ' . $order['user_id']); ?></td>
                                        <td class="text-muted small"><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></td>
                                        <td class="text-gold fw-bold">Rs. <?php echo number_format($order['total_amount'] ?? 0, 2); ?></td>
                                        <td>
                                            <?php 
                                             $badgeClass = 'bg-secondary';
                                             $status = $order['status'] ?? 'Pending';
                                             if($status == 'Completed' || $status == 'Delivered') $badgeClass = 'bg-success';
                                             if($status == 'Confirmed') $badgeClass = 'bg-info text-dark';
                                             if($status == 'Pending') $badgeClass = 'bg-warning text-dark';
                                             if($status == 'Processing') $badgeClass = 'bg-primary';
                                             if($status == 'Cancelled') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?> order-status-badge"><?php echo htmlspecialchars($status); ?></span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <button class="btn btn-sm btn-outline-info me-1 btn-update-status" onclick="openStatusModal(<?php echo $order['id']; ?>, '<?php echo $status; ?>')" title="Update Status">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                            </button>
                                            <a href="orders.php?delete=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this order?');" title="Delete Order">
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
                        <span class="text-muted small">Showing <?php echo count($orders); ?> of <?php echo $totalItems; ?> entries</span>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link bg-dark border-secondary text-light" href="?page=<?php echo $page-1; ?>&status_filter=<?php echo urlencode($statusFilter); ?>">Previous</a>
                                </li>
                                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <a class="page-link <?php echo ($i == $page) ? 'bg-gold border-gold text-dark' : 'bg-dark border-secondary text-light'; ?>" href="?page=<?php echo $i; ?>&status_filter=<?php echo urlencode($statusFilter); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    <a class="page-link bg-dark border-secondary text-light" href="?page=<?php echo $page+1; ?>&status_filter=<?php echo urlencode($statusFilter); ?>">Next</a>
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

<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content bg-secondary-dark border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-info fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>Update Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="orders.php" method="POST" id="updateStatusForm">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" id="status_order_id" value="">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Order Status</label>
                        <select name="status" id="status_dropdown" class="form-select bg-dark border-secondary text-light">
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Processing">Processing</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="submit" class="btn btn-info text-dark w-100 fw-bold" id="btnSaveStatus">Save Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openStatusModal(id, currentStatus) {
        document.getElementById('status_order_id').value = id;
        document.getElementById('status_dropdown').value = currentStatus;
        var modal = new bootstrap.Modal(document.getElementById('statusModal'));
        modal.show();
    }
</script>
</body>
</html>
