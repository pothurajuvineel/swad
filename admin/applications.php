<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Career Applications';
include 'includes/header.php';

// Subsidiaries for filter dropdown
$subs_stmt = $pdo->query("SELECT DISTINCT subsidiary FROM job_postings WHERE subsidiary != '' ORDER BY subsidiary");
$subsidiaries = $subs_stmt->fetchAll(PDO::FETCH_COLUMN);

// Build filters and pagination
$whereClauses = [];
$params = [];

// Filter by job_id (from job view)
if (isset($_GET['job_id']) && is_numeric($_GET['job_id'])) {
    $whereClauses[] = 'a.job_id = ?';
    $params[] = (int)$_GET['job_id'];
}

// Filter by subsidiary
$selected_subs = isset($_GET['subsidiary']) ? trim($_GET['subsidiary']) : '';
if ($selected_subs !== '') {
    $whereClauses[] = 'j.subsidiary = ?';
    $params[] = $selected_subs;
}

// Search query
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($q !== '') {
    $whereClauses[] = "(a.first_name LIKE ? OR a.last_name LIKE ? OR CONCAT(a.first_name, ' ', a.last_name) LIKE ? OR a.email LIKE ? OR a.phone LIKE ? )";
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

// Sorting
$sort = isset($_GET['sort']) && $_GET['sort'] === 'oldest' ? 'ASC' : 'DESC';

$where = count($whereClauses) > 0 ? 'WHERE ' . implode(' AND ', $whereClauses) : '';

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

// total count for pagination (with same filters)
$count_sql = "SELECT COUNT(*) as total FROM job_applications a LEFT JOIN job_postings j ON a.job_id = j.id $where";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_rows = (int)$count_stmt->fetchColumn();
$total_pages = max(1, (int)ceil($total_rows / $limit));

// Fetch current page (inject integer LIMIT/OFFSET safely)
$sql = "SELECT a.*, j.title AS job_title, j.subsidiary AS subsidiary_name, j.type AS employment_type FROM job_applications a LEFT JOIN job_postings j ON a.job_id = j.id $where ORDER BY a.created_at $sort LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="mb-6 md:mb-8 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-serif text-navy mb-2">Career Applications</h1>
        <p class="text-neutral-500 text-sm">Review submitted applications from the Careers page.</p>
    </div>
</div>

<!-- Filters / Actions -->
<form method="GET" action="applications.php" class="bg-white p-4 shadow-sm border border-neutral-200 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <select name="subsidiary" class="border border-gray-300 text-sm px-4 py-2.5 w-full sm:w-auto text-navy focus:outline-none focus:border-gold-accent rounded">
                <option value="">All Subsidiaries</option>
                <?php foreach ($subsidiaries as $sub): ?>
                    <option value="<?php echo htmlspecialchars($sub); ?>" <?php echo ($selected_subs === $sub) ? 'selected' : ''; ?>><?php echo htmlspecialchars($sub); ?></option>
                <?php endforeach; ?>
            </select>

            <select name="sort" class="border border-gray-300 text-sm px-4 py-2.5 w-full sm:w-auto text-navy focus:outline-none focus:border-gold-accent rounded">
                <option value="newest" <?php echo ($sort === 'DESC') ? 'selected' : ''; ?>>Newest First</option>
                <option value="oldest" <?php echo ($sort === 'ASC') ? 'selected' : ''; ?>>Oldest First</option>
            </select>
        </div>

        <div class="relative w-full md:w-64 flex items-center gap-2">
            <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search applicant name, email or phone..." class="border border-gray-300 w-full text-sm px-4 py-2.5 text-navy focus:outline-none focus:border-gold-accent rounded pr-10">
            <button type="submit" class="bg-navy text-white px-4 py-2.5 rounded">Search</button>
        </div>
    </div>
</form>

<!-- Data Table - Desktop View -->
<div class="hidden md:block bg-white shadow-sm border border-neutral-200 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Applicant</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Role / Interest</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Type</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Subsidiary</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Applied On</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach ($applications as $app): ?>
            <tr class="hover:bg-gray-50 transition-colors group">
                <td class="p-4">
                    <?php $displayName = trim(($app['first_name'] ?? '') . ' ' . ($app['last_name'] ?? '')); ?>
                    <p class="font-semibold text-navy text-sm"><?php echo $displayName ?: 'Applicant'; ?></p>
                    <p class="text-xs text-neutral-500 font-medium"><?php echo htmlspecialchars($app['email']); ?></p>
                </td>
                <td class="p-4">
                    <span class="text-sm font-medium text-navy">
                        <?php echo htmlspecialchars($app['job_title'] ?: 'Speculative'); ?>
                    </span>
                </td>

                <td class="p-4 text-sm text-neutral-500">
                    <?php echo htmlspecialchars($app['employment_type'] ?? ''); ?>
                </td>

                <td class="p-4">
                    <span class="text-xs font-bold text-gold-accent uppercase tracking-widest bg-gold-accent/10 px-2 py-1 rounded-sm">
                        <?php echo htmlspecialchars($app['subsidiary_name'] ?: 'Any'); ?>
                    </span>
                </td>
                <td class="p-4 text-sm text-neutral-500">
                    <?php echo isset($app['created_at']) ? date('M d, Y', strtotime($app['created_at'])) : ''; ?>
                </td>
                <td class="p-4 text-right space-x-3">
                    <?php if (!empty($app['cv_file_path']) && file_exists(__DIR__ . '/../uploads/resumes/' . $app['cv_file_path'])): ?>
                        <a href="../uploads/resumes/<?php echo rawurlencode($app['cv_file_path']); ?>" target="_blank" class="text-navy hover:text-gold-accent transition-colors text-sm font-semibold border-b border-transparent hover:border-gold-accent pb-0.5" download>View CV</a>
                    <?php else: ?>
                        <span class="text-xs text-neutral-400">No CV</span>
                    <?php endif; ?>
                    <?php if (!empty($app['email'])): ?>
                        <a href="mailto:<?php echo htmlspecialchars($app['email']); ?>" class="text-neutral-400 hover:text-navy transition-colors text-sm font-semibold">Email</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-3">
    <?php foreach ($applications as $app): ?>
    <div class="bg-white border border-neutral-200 shadow-sm rounded-lg p-4">
        <div class="flex justify-between items-start mb-3">
            <div>
                <?php $displayName = trim(($app['first_name'] ?? '') . ' ' . ($app['last_name'] ?? '')); ?>
                <h3 class="font-semibold text-navy text-base"><?php echo $displayName ?: 'Applicant'; ?></h3>
                <p class="text-sm text-neutral-500 mt-0.5"><?php echo htmlspecialchars($app['email']); ?></p>
            </div>
        </div>

            <div class="space-y-2 mb-4">
                <div class="flex items-start">
                    <svg class="w-4 h-4 mr-2 mt-0.5 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm text-navy font-medium"><?php echo htmlspecialchars($app['job_title'] ?: 'Speculative'); ?></span>
                </div>

                <div class="flex items-start">
                    <svg class="w-4 h-4 mr-2 mt-0.5 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm text-neutral-500"><?php echo htmlspecialchars($app['employment_type'] ?? ''); ?></span>
                </div>

            <div class="flex items-start">
                <svg class="w-4 h-4 mr-2 mt-0.5 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span class="text-xs font-bold text-gold-accent uppercase tracking-widest bg-gold-accent/10 px-2 py-1 rounded-sm"><?php echo htmlspecialchars($app['subsidiary_name'] ?: 'Any'); ?></span>
            </div>

            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm text-neutral-500"><?php echo isset($app['created_at']) ? date('M d, Y', strtotime($app['created_at'])) : ''; ?></span>
            </div>
        </div>

        <div class="pt-3 border-t border-neutral-200 flex gap-2">
            <?php if (!empty($app['cv_file_path']) && file_exists(__DIR__ . '/../uploads/resumes/' . $app['cv_file_path'])): ?>
                <a href="../uploads/resumes/<?php echo rawurlencode($app['cv_file_path']); ?>" target="_blank" class="flex-1 text-center bg-navy text-white px-4 py-3 font-semibold hover:bg-charcoal transition-colors text-sm rounded" download>View CV</a>
            <?php else: ?>
                <button class="flex-1 text-center bg-gray-100 text-navy px-4 py-3 font-semibold text-sm rounded" disabled>No CV</button>
            <?php endif; ?>
            <?php if (!empty($app['email'])): ?>
                <a href="mailto:<?php echo htmlspecialchars($app['email']); ?>" class="flex-1 text-center bg-gray-100 text-navy px-4 py-3 font-semibold hover:bg-gray-200 transition-colors text-sm rounded">Email</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Pagination (UI) -->
<?php if ($total_pages > 1): ?>
<div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-neutral-500">
    <p class="text-xs sm:text-sm">Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_rows); ?> of <?php echo $total_rows; ?> applications</p>
    <div class="flex gap-2">
        <?php
        $query_params = $_GET;
        // Prev
        if ($page > 1) {
            $query_params['page'] = $page - 1;
            echo '<a href="?' . http_build_query($query_params) . '" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 text-navy transition-colors">Prev</a>';
        } else {
            echo '<button disabled class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded opacity-50 cursor-not-allowed">Prev</button>';
        }

        // Pages
        for ($i = 1; $i <= $total_pages; $i++) {
            $query_params['page'] = $i;
            $url = '?' . http_build_query($query_params);
            if ($i == $page) {
                echo '<a href="' . $url . '" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm bg-navy text-white border border-navy rounded">' . $i . '</a>';
            } else {
                $mobile_class = ($i == $page - 1 || $i == $page + 1) ? '' : 'hidden sm:inline-block';
                echo '<a href="' . $url . '" class="' . $mobile_class . ' px-3 py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 text-navy transition-colors">' . $i . '</a>';
            }
        }

        // Next
        if ($page < $total_pages) {
            $query_params['page'] = $page + 1;
            echo '<a href="?' . http_build_query($query_params) . '" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 text-navy transition-colors">Next</a>';
        } else {
            echo '<button disabled class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded opacity-50 cursor-not-allowed">Next</button>';
        }
        ?>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
