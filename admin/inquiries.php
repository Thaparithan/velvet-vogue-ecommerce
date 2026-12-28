<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

require_once '../includes/db_connection.php';

// --- HANDLE DELETE INQUIRY ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['inquiry_msg'] = "Inquiry #$id removed successfully.";
    }
    header("Location: inquiries.php");
    exit();
}

// --- HANDLE MARK AS RESOLVED (A-T20) ---
if (isset($_GET['mark_resolved'])) {
    $id = intval($_GET['mark_resolved']);
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE inquiries SET status = 'Resolved' WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['inquiry_msg'] = "Inquiry #$id has been marked as Resolved.";
    }
    header("Location: inquiries.php");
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
    $whereClause = "WHERE name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ? OR status LIKE ?";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

// Get total count
try {
    $countQuery = "SELECT COUNT(*) FROM inquiries $whereClause";
    $stmt = $pdo->prepare($countQuery);
    $stmt->execute($params);
    $totalItems = $stmt->fetchColumn();
    $totalPages = ceil($totalItems / $limit);
    if ($page > $totalPages && $totalPages > 0) {
        $page = $totalPages;
        $offset = ($page - 1) * $limit;
    }

    // Fetch inquiries (A-T19: name, email, subject, message, date)
    $query = "SELECT * FROM inquiries $whereClause ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $inquiries = $stmt->fetchAll();
} catch (PDOException $e) {
    $inquiries = [];
    $totalItems = 0;
    $totalPages = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Inquiries | Velvet Vogue Admin</title>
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
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="users.php"><i class="fa-solid fa-users me-2"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="inquiries.php"><i class="fa-solid fa-envelope me-2"></i> Inquiries</a></li>
                </ul>
            </div>
            <div class="p-3 border-top border-secondary">
                <a href="logout.php" class="btn btn-outline-danger w-100"><i class="fa-solid fa-sign-out-alt me-2"></i> Logout</a>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 p-0">
            <header class="bg-secondary-dark border-bottom border-secondary p-3 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="mb-0 fw-bold">Customer Support Inquiries</h5>
                <span class="text-gold small"><i class="fa-solid fa-shield-halved me-1"></i> Admin Panel</span>
            </header>

            <div class="p-4 p-md-5">
                <?php if(isset($_SESSION['inquiry_msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4 shadow" id="inquirySuccessAlert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <?php echo $_SESSION['inquiry_msg']; unset($_SESSION['inquiry_msg']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center p-4 border-bottom border-secondary">
                        <form action="inquiries.php" method="GET" class="d-flex w-50 m-0">
                            <input type="text" name="search" class="form-control bg-dark border-secondary text-light w-75 me-2" placeholder="Search inquiries..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button type="submit" class="btn btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
                            <?php if(!empty($searchQuery)): ?><a href="inquiries.php" class="btn btn-link text-danger ms-2">Clear</a><?php endif; ?>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0 align-middle" id="inquiriesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-4 text-muted fw-normal">ID</th>
                                    <th class="text-muted fw-normal">Customer Name</th>
                                    <th class="text-muted fw-normal">Email</th>
                                    <th class="text-muted fw-normal">Subject</th>
                                    <th class="text-muted fw-normal">Message</th>
                                    <th class="text-muted fw-normal">Date</th>
                                    <th class="text-muted fw-normal">Status</th>
                                    <th class="pe-4 text-muted fw-normal text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($inquiries)): ?>
                                    <tr><td colspan="8" class="text-center py-4 text-muted">No inquiries found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($inquiries as $inq): ?>
                                    <?php 
                                        $status = $inq['status'] ?? 'Open'; 
                                        $badgeClass = ($status === 'Resolved') ? 'bg-success' : 'bg-warning text-dark';
                                    ?>
                                    <tr id="inquiry-row-<?php echo $inq['id']; ?>">
                                        <td class="ps-4 fw-bold">#<?php echo $inq['id']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($inq['name'] ?? 'Guest'); ?></td>
                                        <td class="small text-muted"><?php echo htmlspecialchars($inq['email'] ?? 'N/A'); ?></td>
                                        <td class="text-gold small"><?php echo htmlspecialchars($inq['subject'] ?? 'General Inquiry'); ?></td>
                                        <td>
                                            <?php 
                                            $msg = $inq['message'] ?? '';
                                            echo htmlspecialchars(mb_substr($msg, 0, 35)) . (mb_strlen($msg) > 35 ? '...' : ''); 
                                            ?>
                                        </td>
                                        <td class="text-muted small"><?php echo date('Y-m-d', strtotime($inq['created_at'] ?? 'now')); ?></td>
                                        <td>
                                            <span class="badge <?php echo $badgeClass; ?> inquiry-status-badge">
                                                <?php echo htmlspecialchars($status); ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <?php if($status !== 'Resolved'): ?>
                                                <a href="inquiries.php?mark_resolved=<?php echo $inq['id']; ?>" class="btn btn-sm btn-outline-success me-1 btn-resolve-inquiry" title="Mark as Resolved">
                                                    <i class="fa-solid fa-check me-1"></i> Mark as Resolved
                                                </a>
                                            <?php else: ?>
                                                <span class="text-success small me-2"><i class="fa-solid fa-circle-check"></i> Resolved</span>
                                            <?php endif; ?>
                                            <a href="inquiries.php?delete=<?php echo $inq['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this inquiry?');" title="Delete Inquiry">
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
                        <span class="text-muted small">Showing <?php echo count($inquiries); ?> of <?php echo $totalItems; ?> entries</span>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
