<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

require_once '../includes/db_connection.php';

// --- HANDLE DELETE USER ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['user_msg'] = "User #$id removed successfully.";
    }
    header("Location: users.php");
    exit();
}

// --- HANDLE ROLE UPDATE (A-T18) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_role') {
    $id = intval($_POST['user_id']);
    $role = trim($_POST['role']);
    if ($id > 0 && !empty($role)) {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $id]);

        // If promoted to Admin, also ensure they can log into the admin panel!
        if ($role === 'Admin') {
            $userStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $userStmt->execute([$id]);
            $u = $userStmt->fetch();
            if ($u) {
                $username = strtolower(explode('@', $u['email'])[0]);
                $stmtAdmin = $pdo->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)");
                $stmtAdmin->execute([$username, $u['email'], $u['password']]);
            }
        }
        $_SESSION['user_msg'] = "User successfully promoted to '$role'. User can now access admin panel.";
    }
    header("Location: users.php");
    exit();
}

// --- SEARCH & PAGINATION LOGIC ---
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$limit = 10; 
$offset = ($page - 1) * $limit;

$whereClause = "";
$params = [];
if (!empty($searchQuery)) {
    $whereClause = "WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR role LIKE ?";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

// Get total count
$countQuery = "SELECT COUNT(*) FROM users $whereClause";
$stmt = $pdo->prepare($countQuery);
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = ceil($totalItems / $limit);
if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// Fetch Users
$query = "SELECT * FROM users $whereClause ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Velvet Vogue Admin</title>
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
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="orders.php"><i class="fa-solid fa-cart-shopping me-2"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="users.php"><i class="fa-solid fa-users me-2"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="inquiries.php"><i class="fa-solid fa-envelope me-2"></i> Inquiries</a></li>
                </ul>
            </div>
            <div class="p-3 border-top border-secondary">
                <a href="logout.php" class="btn btn-outline-danger w-100"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 p-0">
            <header class="bg-secondary-dark border-bottom border-secondary p-3 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="mb-0 fw-bold">Manage Users</h5>
                <span class="text-gold small"><i class="fa-solid fa-shield-halved me-1"></i> Admin Panel</span>
            </header>

            <div class="p-4 p-md-5">
                <?php if(isset($_SESSION['user_msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4 shadow" id="userSuccessAlert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <?php echo $_SESSION['user_msg']; unset($_SESSION['user_msg']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center p-4 border-bottom border-secondary">
                        <form action="users.php" method="GET" class="d-flex w-50 m-0">
                            <input type="text" name="search" class="form-control bg-dark border-secondary text-light w-75 me-2" placeholder="Search by name, email, or role..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button type="submit" class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
                            <?php if(!empty($searchQuery)): ?><a href="users.php" class="btn btn-link text-danger ms-2">Clear</a><?php endif; ?>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle" id="usersTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-4 text-muted fw-normal">User ID</th>
                                    <th class="text-muted fw-normal">Name</th>
                                    <th class="text-muted fw-normal">Email</th>
                                    <th class="text-muted fw-normal">Registration Date</th>
                                    <th class="text-muted fw-normal">Role</th>
                                    <th class="pe-4 text-muted fw-normal text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($users)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">No users found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($users as $user): ?>
                                    <?php $role = $user['role'] ?? 'Customer'; ?>
                                    <tr id="user-row-<?php echo $user['id']; ?>">
                                        <td class="ps-4 fw-bold">#<?php echo $user['id']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td class="text-muted small"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo ($role === 'Admin') ? 'bg-gold text-dark fw-bold' : 'bg-secondary'; ?> user-role-badge">
                                                <?php echo htmlspecialchars($role); ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <button class="btn btn-sm btn-outline-warning me-1 btn-change-role" onclick="openRoleModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars(addslashes($user['first_name'] . ' ' . $user['last_name'])); ?>', '<?php echo $role; ?>')" title="Change Role / Promote to Admin">
                                                <i class="fa-solid fa-user-shield me-1"></i> Edit Role
                                            </button>
                                            <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user account permanently?');" title="Delete User">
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
                        <span class="text-muted small">Showing <?php echo count($users); ?> of <?php echo $totalItems; ?> entries</span>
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

<!-- Role Modal (A-T18) -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content bg-secondary-dark border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold fw-bold"><i class="fa-solid fa-user-shield me-2"></i>Change Role</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="users.php" method="POST" id="updateRoleForm">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="update_role">
                    <input type="hidden" name="user_id" id="role_user_id" value="">
                    
                    <p class="text-muted small mb-2">User: <strong class="text-light" id="role_user_name"></strong></p>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Select Role</label>
                        <select name="role" id="role_select" class="form-select bg-dark border-secondary text-light">
                            <option value="Customer">Customer</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <div class="alert alert-info py-2 small mb-0">
                        <i class="fa-solid fa-info-circle me-1"></i> Admin role grants full access to admin control panel.
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="submit" class="btn btn-gold text-dark w-100 fw-bold" id="btnSaveRole">Save Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openRoleModal(id, name, currentRole) {
        document.getElementById('role_user_id').value = id;
        document.getElementById('role_user_name').innerText = name;
        document.getElementById('role_select').value = currentRole;
        var modal = new bootstrap.Modal(document.getElementById('roleModal'));
        modal.show();
    }
</script>
</body>
</html>
