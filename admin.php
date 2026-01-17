<?php
/**
 * ============================================
 * ADMIN PAGE (admin.php)
 * ============================================
 * 
 * This page displays all internship applications for admin:
 * 1. Checks if user is admin (session check)
 * 2. Uses INNER JOIN to combine users and applications tables
 * 3. Implements pagination (5 records per page)
 * 4. Provides filters (Role, Experience)
 * 5. Provides search (Name, Email)
 * 6. All queries use prepared statements for security
 */

// Start session to check authentication
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Check if user is admin
// Modify this check based on your admin identification method
// Currently checking by email - you can add a 'role' column to users table instead
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // If not admin, redirect to application form
    header('Location: apply.php');
    exit;
}

// Include database connection
require_once 'db.php';

// ============================================
// GET FILTER AND SEARCH PARAMETERS
// ============================================
$filter_role = $_GET['filter_role'] ?? '';
$filter_experience = $_GET['filter_experience'] ?? '';
$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1)); // Current page number (default: 1)
$records_per_page = 5; // Number of records per page

// ============================================
// BUILD SQL QUERY WITH FILTERS AND SEARCH
// ============================================
// Start building the WHERE clause conditions
$conditions = [];
$params = [];

// Filter by role
if (!empty($filter_role) && in_array($filter_role, ['PHP', 'Video Editor', 'Mobile App'])) {
    $conditions[] = "applications.role = ?";
    $params[] = $filter_role;
}

// Filter by experience
if (!empty($filter_experience) && in_array($filter_experience, ['Beginner', 'Intermediate', 'Advanced'])) {
    $conditions[] = "applications.experience = ?";
    $params[] = $filter_experience;
}

// Search by name or email
if (!empty($search)) {
    $conditions[] = "(users.name LIKE ? OR users.email LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
}

// Build WHERE clause
$where_clause = '';
if (!empty($conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $conditions);
}

// ============================================
// COUNT TOTAL RECORDS (for pagination)
// ============================================
$count_sql = "SELECT COUNT(*) as total 
              FROM applications 
              INNER JOIN users ON users.id = applications.user_id 
              $where_clause";

$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_records = $count_stmt->fetch()['total'];

// Calculate total pages
$total_pages = ceil($total_records / $records_per_page);

// Ensure page number is within valid range
$page = min($page, max(1, $total_pages));

// Calculate OFFSET for pagination
$offset = ($page - 1) * $records_per_page;

// ============================================
// FETCH APPLICATIONS WITH JOIN
// ============================================
// INNER JOIN combines users and applications tables
// This allows us to display user information along with application data
$sql = "SELECT 
            applications.id,
            users.name,
            users.email,
            applications.mobile,
            applications.role,
            applications.experience,
            applications.skills,
            applications.portfolio_link,
            applications.created_at
        FROM applications
        INNER JOIN users ON users.id = applications.user_id
        $where_clause
        ORDER BY applications.created_at DESC
        LIMIT ? OFFSET ?";

// Add LIMIT and OFFSET to parameters
$params[] = $records_per_page;
$params[] = $offset;

// Execute query with prepared statement
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Applications</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        h2 {
            color: #333;
        }
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            margin-left: 15px;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
        .filters {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .filter-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        .filter-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .skills-cell {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }
        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #667eea;
        }
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        .pagination .current {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .pagination .disabled {
            color: #ccc;
            cursor: not-allowed;
        }
        .stats {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #333;
        }
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Admin - View Applications</h2>
            <div class="nav-links">
                <a href="apply.php">Application Form</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats">
            <strong>Total Applications:</strong> <?php echo $total_records; ?> | 
            <strong>Page:</strong> <?php echo $page; ?> of <?php echo $total_pages; ?>
        </div>

        <!-- Filters and Search -->
        <div class="filters">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="filter_role">Filter by Role:</label>
                        <select id="filter_role" name="filter_role">
                            <option value="">All Roles</option>
                            <option value="PHP" <?php echo $filter_role === 'PHP' ? 'selected' : ''; ?>>PHP Developer</option>
                            <option value="Video Editor" <?php echo $filter_role === 'Video Editor' ? 'selected' : ''; ?>>Video Editor</option>
                            <option value="Mobile App" <?php echo $filter_role === 'Mobile App' ? 'selected' : ''; ?>>Mobile App Developer</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="filter_experience">Filter by Experience:</label>
                        <select id="filter_experience" name="filter_experience">
                            <option value="">All Levels</option>
                            <option value="Beginner" <?php echo $filter_experience === 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                            <option value="Intermediate" <?php echo $filter_experience === 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                            <option value="Advanced" <?php echo $filter_experience === 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="search">Search (Name/Email):</label>
                        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Enter name or email">
                    </div>
                </div>
                <div class="filter-row">
                    <button type="submit" class="btn">Apply Filters</button>
                    <a href="admin.php" class="btn btn-secondary">Clear Filters</a>
                </div>
                <!-- Keep page number in URL when filtering -->
                <?php if ($page > 1): ?>
                    <input type="hidden" name="page" value="1">
                <?php endif; ?>
            </form>
        </div>

        <!-- Applications Table -->
        <?php if (empty($applications)): ?>
            <div class="no-results">
                <p>No applications found.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Role</th>
                        <th>Experience</th>
                        <th>Skills</th>
                        <th>Portfolio Link</th>
                        <th>Applied Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['id']); ?></td>
                            <td><?php echo htmlspecialchars($app['name']); ?></td>
                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                            <td><?php echo htmlspecialchars($app['mobile']); ?></td>
                            <td><?php echo htmlspecialchars($app['role']); ?></td>
                            <td><?php echo htmlspecialchars($app['experience']); ?></td>
                            <td class="skills-cell" title="<?php echo htmlspecialchars($app['skills']); ?>">
                                <?php echo htmlspecialchars($app['skills']); ?>
                            </td>
                            <td>
                                <a href="<?php echo htmlspecialchars($app['portfolio_link']); ?>" target="_blank" rel="noopener noreferrer">
                                    View Portfolio
                                </a>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($app['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <!-- Previous button -->
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo !empty($filter_role) ? '&filter_role=' . urlencode($filter_role) : ''; ?><?php echo !empty($filter_experience) ? '&filter_experience=' . urlencode($filter_experience) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Previous</a>
                    <?php else: ?>
                        <span class="disabled">Previous</span>
                    <?php endif; ?>

                    <!-- Page numbers -->
                    <?php
                    // Show page numbers (show max 5 page numbers)
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    if ($start_page > 1) {
                        echo '<a href="?page=1' . (!empty($filter_role) ? '&filter_role=' . urlencode($filter_role) : '') . (!empty($filter_experience) ? '&filter_experience=' . urlencode($filter_experience) : '') . (!empty($search) ? '&search=' . urlencode($search) : '') . '">1</a>';
                        if ($start_page > 2) echo '<span>...</span>';
                    }
                    
                    for ($i = $start_page; $i <= $end_page; $i++) {
                        if ($i == $page) {
                            echo '<span class="current">' . $i . '</span>';
                        } else {
                            echo '<a href="?page=' . $i . (!empty($filter_role) ? '&filter_role=' . urlencode($filter_role) : '') . (!empty($filter_experience) ? '&filter_experience=' . urlencode($filter_experience) : '') . (!empty($search) ? '&search=' . urlencode($search) : '') . '">' . $i . '</a>';
                        }
                    }
                    
                    if ($end_page < $total_pages) {
                        if ($end_page < $total_pages - 1) echo '<span>...</span>';
                        echo '<a href="?page=' . $total_pages . (!empty($filter_role) ? '&filter_role=' . urlencode($filter_role) : '') . (!empty($filter_experience) ? '&filter_experience=' . urlencode($filter_experience) : '') . (!empty($search) ? '&search=' . urlencode($search) : '') . '">' . $total_pages . '</a>';
                    }
                    ?>

                    <!-- Next button -->
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo !empty($filter_role) ? '&filter_role=' . urlencode($filter_role) : ''; ?><?php echo !empty($filter_experience) ? '&filter_experience=' . urlencode($filter_experience) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Next</a>
                    <?php else: ?>
                        <span class="disabled">Next</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
