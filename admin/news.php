<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'News Management';
include 'includes/header.php';

// Pagination and Filtering logic
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

$category_filter = $_GET['category'] ?? 'All';
$status_filter = $_GET['status'] ?? 'All';
$search_query = $_GET['search'] ?? '';

$where_clauses = [];
$params = [];

if ($category_filter !== 'All') {
    $where_clauses[] = "category = ?";
    $params[] = $category_filter;
}
if ($status_filter !== 'All') {
    $where_clauses[] = "status = ?";
    $params[] = $status_filter;
}
if (!empty($search_query)) {
    $where_clauses[] = "title LIKE ?";
    $params[] = "%$search_query%";
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Count total records for pagination
$count_sql = "SELECT COUNT(id) as total FROM news_articles $where_sql";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_rows = $count_stmt->fetch()->total;
$total_pages = ceil($total_rows / $limit);

// Fetch items
$sql = "SELECT id, title, category, status, DATE_FORMAT(created_at, '%b %d, %Y') as date FROM news_articles $where_sql ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$news_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="mb-6 md:mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-serif text-navy mb-2">Newsroom Management</h1>
        <p class="text-neutral-500 text-sm">Create, edit, and publish press releases and announcements.</p>
    </div>

    <a href="news-edit.php?action=add" class="w-full sm:w-auto bg-gold-accent text-navy px-6 py-3 font-semibold hover:bg-gold-rule transition-colors text-sm flex items-center justify-center shadow-md rounded">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Article
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="bg-green-50 text-green-700 border border-green-200 p-4 mb-6 text-sm font-medium rounded-sm">
        <?php echo htmlspecialchars($_GET['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="bg-red-50 text-red-600 border border-red-200 p-4 mb-6 text-sm font-medium rounded-sm">
        <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<!-- Filters / Actions -->
<form method="GET" action="news.php" class="bg-white p-4 shadow-sm border border-neutral-200 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <select name="category" onchange="this.form.submit()" class="border border-gray-300 text-sm px-4 py-2.5 w-full sm:w-auto text-navy focus:outline-none focus:border-gold-accent rounded">
                <option value="All" <?php echo $category_filter === 'All' ? 'selected' : ''; ?>>All Categories</option>
                <option value="Press Release" <?php echo $category_filter === 'Press Release' ? 'selected' : ''; ?>>Press Releases</option>
                <option value="Subsidiary News" <?php echo $category_filter === 'Subsidiary News' ? 'selected' : ''; ?>>Subsidiary News</option>
                <option value="Leadership Perspectives" <?php echo $category_filter === 'Leadership Perspectives' ? 'selected' : ''; ?>>Leadership Perspectives</option>
                <option value="Foundation" <?php echo $category_filter === 'Foundation' ? 'selected' : ''; ?>>Foundation</option>
            </select>
            <select name="status" onchange="this.form.submit()" class="border border-gray-300 text-sm px-4 py-2.5 w-full sm:w-auto text-navy focus:outline-none focus:border-gold-accent rounded">
                <option value="All" <?php echo $status_filter === 'All' ? 'selected' : ''; ?>>All Statuses</option>
                <option value="Published" <?php echo $status_filter === 'Published' ? 'selected' : ''; ?>>Published</option>
                <option value="Draft" <?php echo $status_filter === 'Draft' ? 'selected' : ''; ?>>Draft</option>
            </select>
        </div>
        <div class="relative flex w-full md:w-64">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search titles..." class="border border-gray-300 text-sm px-4 py-2.5 w-full text-navy focus:outline-none focus:border-gold-accent rounded-l pr-2">
            <button type="submit" class="bg-navy text-white px-4 hover:bg-gold-accent hover:text-navy transition-colors rounded-r">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </div>
    </div>
</form>

<!-- Data Table - Desktop View -->
<div class="hidden md:block bg-white shadow-sm border border-neutral-200 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest w-1/2">Article Title</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Category</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Date Published</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest">Status</th>
                <th class="p-4 text-xs font-bold text-navy uppercase tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if (count($news_items) > 0): ?>
                <?php foreach ($news_items as $item): ?>
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="p-4">
                        <p class="font-semibold text-navy text-sm"><?php echo htmlspecialchars($item['title']); ?></p>
                    </td>
                    <td class="p-4">
                        <span class="text-xs font-bold text-gold-accent uppercase tracking-widest bg-gold-accent/10 px-2 py-1 rounded-sm">
                            <?php echo htmlspecialchars($item['category']); ?>
                        </span>
                    </td>
                    <td class="p-4 text-sm text-neutral-500">
                        <?php echo $item['date']; ?>
                    </td>
                    <td class="p-4">
                        <?php if ($item['status'] == 'Published'): ?>
                            <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-sm border border-green-200">Published</span>
                        <?php else: ?>
                            <span class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded-sm border border-orange-200">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-right space-x-3">
                        <a href="news-edit.php?action=edit&id=<?php echo $item['id']; ?>" class="text-neutral-400 hover:text-navy transition-colors text-sm font-semibold">Edit</a>
                        <a href="news-delete.php?id=<?php echo $item['id']; ?>" class="text-neutral-400 hover:text-red-500 transition-colors text-sm font-semibold" onclick="return confirm('Delete this article?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="p-8 text-center text-neutral-500 font-light">No articles found matching your criteria.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-3">
    <?php if (count($news_items) > 0): ?>
        <?php foreach ($news_items as $item): ?>
        <div class="bg-white border border-neutral-200 shadow-sm rounded-lg p-4">
            <div class="flex justify-between items-start mb-3">
                <h3 class="font-semibold text-navy text-base flex-1 pr-3"><?php echo htmlspecialchars($item['title']); ?></h3>
                <div class="flex-shrink-0">
                    <?php if ($item['status'] == 'Published'): ?>
                        <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-sm border border-green-200 whitespace-nowrap">Published</span>
                    <?php else: ?>
                        <span class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded-sm border border-orange-200 whitespace-nowrap">Draft</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="space-y-2 mb-4">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <span class="text-xs font-bold text-gold-accent uppercase tracking-widest bg-gold-accent/10 px-2 py-1 rounded-sm"><?php echo htmlspecialchars($item['category']); ?></span>
                </div>

                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm text-neutral-500"><?php echo $item['date']; ?></span>
                </div>
            </div>

            <div class="pt-3 border-t border-neutral-200 flex gap-2">
                <a href="news-edit.php?action=edit&id=<?php echo $item['id']; ?>" class="flex-1 text-center bg-navy text-white px-4 py-3 font-semibold hover:bg-charcoal transition-colors text-sm rounded">Edit</a>
                <a href="news-delete.php?id=<?php echo $item['id']; ?>" onclick="return confirm('Delete this article?');" class="flex-1 text-center bg-gray-100 text-navy px-4 py-3 font-semibold hover:bg-red-50 hover:text-red-600 transition-colors text-sm rounded">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white border border-neutral-200 shadow-sm rounded-lg p-8 text-center">
            <p class="text-neutral-500 font-light">No articles found matching your criteria.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination UI -->
<?php if ($total_pages > 1): ?>
<div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-neutral-500">
    <p class="text-xs sm:text-sm">Showing page <?php echo $page; ?> of <?php echo $total_pages; ?> (Total: <?php echo $total_rows; ?>)</p>
    <div class="flex gap-2">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&category=<?php echo $category_filter; ?>&status=<?php echo $status_filter; ?>" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 transition-colors">Prev</a>
        <?php else: ?>
            <button class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded opacity-50 cursor-not-allowed" disabled>Prev</button>
        <?php endif; ?>

        <button class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm bg-navy text-white border border-navy rounded"><?php echo $page; ?></button>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?>&category=<?php echo $category_filter; ?>&status=<?php echo $status_filter; ?>" class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded hover:bg-gray-50 transition-colors">Next</a>
        <?php else: ?>
            <button class="px-4 sm:px-3 py-2.5 sm:py-1.5 text-sm border border-gray-300 rounded opacity-50 cursor-not-allowed" disabled>Next</button>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
