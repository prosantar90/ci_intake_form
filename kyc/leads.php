<?php
require_once 'config/config.php';
// 1. Pagination Configuration
$limit = 10; // Leads per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 2. Handle Status Filter (from your existing logic)
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'All';

// 3. Count total records for the specific filter (needed for pagination math)
if ($status_filter == 'All') {
    $count_sql = "SELECT COUNT(*) as total FROM kyc_submissions";
} else {
    $count_sql = "SELECT COUNT(*) as total FROM kyc_submissions WHERE status = '$status_filter'";
}
$total_results = $conn->query($count_sql)->fetch_assoc()['total'];
$total_pages = ceil($total_results / $limit);

// 4. The Final Query: Combines Filter + Sort + Pagination
if ($status_filter == 'All') {
    $sql = "SELECT * FROM kyc_submissions 
            ORDER BY submitted_at DESC 
            LIMIT $limit OFFSET $offset";
} else {
    $sql = "SELECT * FROM kyc_submissions 
            WHERE status = '$status_filter' 
            ORDER BY submitted_at DESC 
            LIMIT $limit OFFSET $offset";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conceptions India | Project Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="assets/css/leads.css" rel="stylesheet">
</head>
<body>
<a href="index.php" class="fab-add" title="Add New Lead">+</a>
<div class="header">
    <h2 style="font-weight: 300;">Leads</h2>
    <!--<span style="font-size: 20px;">🔍</span>-->
    <div class="search-wrapper">
        <input type="text" id="searchInput" placeholder="Search leads..." onkeyup="filterLeads()">
        <span class="search-icon" onclick="toggleSearch()">🔍</span>
    </div>
</div>

<div class="tabs">
    <a href="?status=All" class="tab <?= $status_filter == 'All' ? 'active' : '' ?>">All</a>
    <a href="?status=Pending" class="tab <?= $status_filter == 'Pending' ? 'active' : '' ?>">Pending</a>
    <a href="?status=Completed" class="tab <?= $status_filter == 'Completed' ? 'active' : '' ?>">Completed</a>
    <a href="?status=Cancelled" class="tab <?= $status_filter == 'Cancelled' ? 'active' : '' ?>">Cancelled</a>
</div>

<div class="lead-list">
<?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="lead-card">
                <div class="icon-box">🏠</div>
                <div class="info">
                    <h3><?= htmlspecialchars($row['project_name'] ?: 'No Project Name') ?></h3>
                    <p><?= htmlspecialchars($row['client_name']) ?> | <?= htmlspecialchars($row['project_location']) ?></p>
                    <p style="color: var(--accent);">Budget: <?= htmlspecialchars($row['budget']) ?></p>
                    <div class="status status-<?= $row['status'] ?>">Status: <?= $row['status'] ?></div>
                </div>
                <div class="menu-container">
                    <div class="dots" onclick="toggleMenu(event, 'menu-<?= $row['id'] ?>')">⋮</div>
                    <div id="menu-<?= $row['id'] ?>" class="popup-menu">
                        <a href="view_lead.php?ld_id=<?= $row['id'] ?>">👁 View</a>
                        <a href="index.php?ld_id=<?= $row['id'] ?>">✏️ Edit</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

        <div class="pagination-container">
            <?php if($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&status=<?= $status_filter ?>" class="pag-btn">PREV</a>
            <?php endif; ?>
        
            <div class="page-numbers">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>&status=<?= $status_filter ?>" class="pag-link <?= ($i == $page) ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        
            <?php if($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?>&status=<?= $status_filter ?>" class="pag-btn">NEXT</a>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <p style="text-align:center; color:#555; margin-top:50px;">No leads found.</p>
    <?php endif; ?>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>