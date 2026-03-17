<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Job Postings';
include 'includes/header.php';

// Pagination setup
$limit = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// View filters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$subsidiary_filter = isset($_GET['subsidiary']) ? $_GET['subsidiary'] : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$where_clauses = [];
$params = [];

if ($status_filter) {
    $where_clauses[] = "status = :status";
    $params[':status'] = $status_filter;
}
if ($subsidiary_filter) {
    $where_clauses[] = "subsidiary = :subsidiary";
    $params[':subsidiary'] = $subsidiary_filter;
}
if ($search_query) {
    $where_clauses[] = "title LIKE :search";
    $params[':search'] = '%' . $search_query . '%';
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Get total count
$count_sql = "SELECT COUNT(*) FROM job_postings $where_sql";
$stmt_count = $pdo->prepare($count_sql);
foreach ($params as $key => $val) {
    $stmt_count->bindValue($key, $val);
}
$stmt_count->execute();
$total_jobs = $stmt_count->fetchColumn();
$total_pages = ceil($total_jobs / $limit);

// Fetch jobs with applicant count
$sql = "
    SELECT j.*, 
    (SELECT COUNT(*) FROM job_applications a WHERE a.job_id = j.id) as applicants 
    FROM job_postings j
    $where_sql 
    ORDER BY j.created_at DESC 
    LIMIT :limit OFFSET :offset
";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch unique subsidiaries for filter dropdown
$sub_stmt = $pdo->query("SELECT DISTINCT subsidiary FROM job_postings WHERE subsidiary != '' ORDER BY subsidiary");
$subsidiaries = $sub_stmt->fetchAll(PDO::FETCH_COLUMN);

// Handle status messages
$success_msg = isset($_GET['success']) ? $_GET['success'] : '';
$error_msg = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="mb-6 md:mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-serif text-navy mb-2">Job Postings</h1>
        <p class="text-neutral-500 text-sm">Manage open opportunities across the group.</p>
    </div>

    <a href="job-edit.php" class="w-full sm:w-auto bg-gold-accent text-navy px-6 py-3 font-semibold hover:bg-gold-rule transition-colors text-sm flex items-center justify-center shadow-md rounded">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Job Post
    </a>
</div>

<?php if ($success_msg): ?>
    <div class="bg-green-50 text-green-700 p-4 mb-6 border-l-4 border-green-500 text-sm">
        <?php echo htmlspecialchars($success_msg); ?>
    </div>
<?php endif; ?>

<?php if ($error_msg): ?>
    <div class="bg-red-50 text-red-700 p-4 mb-6 border-l-4 border-red-500 text-sm">
        <?php echo htmlspecialchars($error_msg); ?>
    </div>
<?php endif; ?>

<!-- Filters / Actions -->
<div class="bg-white p-4 shadow-sm border border-neutral-200 mb-6">
    <form method="GET" action="jobs.php" class="flex flex-col gap-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex flex-col sm:flex-row gap-3">
                <select name="subsidiary" class="border border-gray-300 text-sm px-4 py-2.5 w-full sm:w-auto text-navy focus:outline-none focus:border-gold-accent rounded" onchange="this.form.submit()">
                    <option value="">All Subsidiaries</option>
                    <?php foreach($subsidiaries as $sub): ?>
                        <option value="<?php echo htmlspecialchars($sub); ?>" <?php echo $subsidiary_filter === $sub ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sub); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="status" class="border border-gray-300 text-sm px-4 py-2.5 w-full sm:w-auto text-navy focus:outline-none focus:border-gold-accent rounded" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="Active" <?php echo $status_filter === 'Active' ? 'selected' : ''; ?>>Active</option>
                    <option value="Draft" <?php echo $status_filter === 'Draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="Closed" <?php echo $status_filter === 'Closed' ? 'selected' : ''; ?>>Closed</option>
                </select>
            </div>
            <div class="flex gap-2 w-full md:w-auto">
                <div class="relative flex-1 md:flex-initial md:w-64">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search job titles..." class="border border-gray-300 text-sm px-4 py-2.5 w-full text-navy focus:outline-none focus:border-gold-accent rounded pr-10">
                    <button type="submit" class="absolute right-0 top-0 h-full px-3 hover:bg-gray-50 rounded-r">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
                <?php if($search_query || $status_filter || $subsidiary_filter): ?>
                    <a href="jobs.php" class="px-4 py-2.5 text-sm text-gray-500 hover:text-navy hover:bg-gray-50 border border-gray-300 rounded flex items-center">Clear</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</div>

<!-- Data Table - Desktop View -->
<div class="hidden md:block bg-white shadow-sm border border-neutral-200 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Job Title</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Subsidiary & Location</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Type</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest text-center">Applicants</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Status</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if (count($jobs) > 0): ?>
                <?php foreach ($jobs as $job): ?>
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="p-4">
                        <p class="font-semibold text-navy text-sm"><?php echo htmlspecialchars($job['title']); ?></p>
                        <p class="text-xs text-neutral-400 mt-1">Ref: #SWAD-<?php echo str_pad($job['id'], 4, '0', STR_PAD_LEFT); ?></p>
                    </td>
                    <td class="p-4">
                        <p class="text-xs font-bold text-gold-accent uppercase tracking-widest mb-1"><?php echo htmlspecialchars($job['subsidiary']); ?></p>
                        <p class="text-xs text-neutral-500 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <?php echo htmlspecialchars($job['location']); ?>
                        </p>
                    </td>
                    <td class="p-4 text-sm text-neutral-500">
                        <?php echo htmlspecialchars($job['type']); ?>
                    </td>
                    <td class="p-4 text-center">
                        <a href="applications.php?job_id=<?php echo $job['id']; ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-full <?php echo $job['applicants'] > 0 ? 'bg-navy flex text-white' : 'bg-gray-100 text-gray-400 hover:text-navy'; ?> text-xs font-bold hover:bg-gold-accent hover:text-navy transition-colors" title="View <?php echo $job['applicants']; ?> Applications">
                            <?php echo $job['applicants']; ?>
                        </a>
                    </td>
                    <td class="p-4">
                        <?php if ($job['status'] == 'Active'): ?>
                            <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-sm border border-green-200">Active</span>
                        <?php elseif ($job['status'] == 'Draft'): ?>
                            <span class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded-sm border border-orange-200">Draft</span>
                        <?php else: ?>
                            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-sm border border-gray-200">Closed</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-right space-x-3">
                        <a href="job-edit.php?id=<?php echo $job['id']; ?>" class="text-neutral-400 hover:text-navy transition-colors text-sm font-semibold">Edit</a>
                        <a href="job-delete.php?id=<?php echo $job['id']; ?>" onclick="return confirm('Are you sure you want to delete this job posting? This cannot be undone.');" class="text-neutral-400 hover:text-red-500 transition-colors text-sm font-semibold">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="p-8 text-center text-neutral-500 italic">No job postings found. <a href="job-edit.php" class="text-gold-accent hover:underline">Create one</a>.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-3">
    <?php if (count($jobs) > 0): ?>
        <?php foreach ($jobs as $job): ?>
        <div class="bg-white border border-neutral-200 shadow-sm rounded-lg p-4">
            <div class="flex justify-between items-start mb-3">
                <div class="flex-1">
                    <h3 class="font-semibold text-navy text-base mb-1"><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p class="text-xs text-neutral-400">Ref: #SWAD-<?php echo str_pad($job['id'], 4, '0', STR_PAD_LEFT); ?></p>
                </div>
                <div class="ml-3">
                    <?php if ($job['status'] == 'Active'): ?>
                        <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-sm border border-green-200 whitespace-nowrap">Active</span>
                    <?php elseif ($job['status'] == 'Draft'): ?>
                        <span class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded-sm border border-orange-200 whitespace-nowrap">Draft</span>
                    <?php else: ?>
                        <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-sm border border-gray-200 whitespace-nowrap">Closed</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="space-y-2 mb-4">
                <div class="flex items-start">
                    <svg class="w-4 h-4 mr-2 mt-0.5 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="text-xs font-bold text-gold-accent uppercase tracking-widest bg-gold-accent/10 px-2 py-1 rounded-sm"><?php echo htmlspecialchars($job['subsidiary']); ?></span>
                </div>

                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-sm text-neutral-500"><?php echo htmlspecialchars($job['location']); ?></span>
                </div>

                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm text-neutral-500"><?php echo htmlspecialchars($job['type']); ?></span>
                </div>

                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <a href="applications.php?job_id=<?php echo $job['id']; ?>" class="text-sm font-semibold <?php echo $job['applicants'] > 0 ? 'text-navy hover:text-gold-accent' : 'text-neutral-400'; ?>">
                        <?php echo $job['applicants']; ?> Applicant<?php echo $job['applicants'] != 1 ? 's' : ''; ?>
                    </a>
                </div>
            </div>

            <div class="pt-3 border-t border-neutral-200 flex gap-2">
                <a href="job-edit.php?id=<?php echo $job['id']; ?>" class="flex-1 text-center bg-navy text-white px-4 py-3 font-semibold hover:bg-charcoal transition-colors text-sm rounded">Edit</a>
                <a href="job-delete.php?id=<?php echo $job['id']; ?>" onclick="return confirm('Are you sure you want to delete this job posting? This cannot be undone.');" class="flex-1 text-center bg-gray-100 text-navy px-4 py-3 font-semibold hover:bg-red-50 hover:text-red-600 transition-colors text-sm rounded">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white border border-neutral-200 shadow-sm rounded-lg p-8 text-center">
            <p class="text-neutral-500 italic">No job postings found. <a href="job-edit.php" class="text-gold-accent hover:underline font-semibold">Create one</a>.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-neutral-500">
    <p class="text-xs sm:text-sm">Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_jobs); ?> of <?php echo $total_jobs; ?> entries</p>
    <div class="flex gap-2">
        <?php
        $query_params = $_GET;

        // Prev button
        if ($page > 1) {
            $query_params['page'] = $page - 1;
            echo '<a href="?' . http_build_query($query_params) . '" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 text-navy transition-colors">Prev</a>';
        } else {
            echo '<button disabled class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded opacity-50 cursor-not-allowed">Prev</button>';
        }

        // Page numbers (show current on mobile, all on desktop)
        for ($i = 1; $i <= $total_pages; $i++) {
            $query_params['page'] = $i;
            $url = '?' . http_build_query($query_params);
            if ($i == $page) {
                echo '<a href="' . $url . '" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm bg-navy text-white border border-navy rounded">' . $i . '</a>';
            } else {
                // Hide extra pages on mobile
                $mobile_class = ($i == $page - 1 || $i == $page + 1) ? '' : 'hidden sm:inline-block';
                echo '<a href="' . $url . '" class="' . $mobile_class . ' px-3 py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 text-navy transition-colors">' . $i . '</a>';
            }
        }

        // Next button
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
