<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$action = $_GET['action'] ?? 'add';
$article_id = $_GET['id'] ?? 0;

$article = [
    'title' => '',
    'category' => 'Press Release',
    'excerpt' => '',
    'content' => '',
    'status' => 'Draft'
];

// Fetch existing article if editing
if ($action === 'edit' && $article_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM news_articles WHERE id = ?");
    $stmt->execute([$article_id]);
    $fetched_article = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched_article) {
        $article = $fetched_article;
    } else {
        header("Location: news.php?error=Article+not+found");
        exit;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'Press Release';
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? 'Draft';
    
    // Simple slug generator
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));

    if (empty($title)) {
        $error = "Title is required.";
    } else {
        try {
            if ($action === 'edit' && $article_id > 0) {
                // Check if slug exists for a *different* article
                $stmt = $pdo->prepare("SELECT id FROM news_articles WHERE slug = ? AND id != ?");
                $stmt->execute([$slug, $article_id]);
                if ($stmt->fetch()) {
                    $slug = $slug . '-' . time(); // Append timestamp to make unique
                }

                $sql = "UPDATE news_articles SET title=?, slug=?, category=?, excerpt=?, content=?, status=? " . ($status === 'Published' && $article['status'] !== 'Published' ? ", published_date=CURDATE()" : "") . " WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $slug, $category, $excerpt, $content, $status, $article_id]);
                header("Location: news.php?success=Article+updated+successfully");
                exit;
            } else {
                // Check if slug exists
                $stmt = $pdo->prepare("SELECT id FROM news_articles WHERE slug = ?");
                $stmt->execute([$slug]);
                if ($stmt->fetch()) {
                    $slug = $slug . '-' . time(); // Append timestamp to make unique
                }

                $sql = "INSERT INTO news_articles (title, slug, category, excerpt, content, status" . ($status === 'Published' ? ", published_date" : "") . ") VALUES (?, ?, ?, ?, ?, ?" . ($status === 'Published' ? ", CURDATE()" : "") . ")";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $slug, $category, $excerpt, $content, $status]);
                header("Location: news.php?success=Article+created+successfully");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

$page_title = $action === 'edit' ? 'Edit Article' : 'New Article';
include 'includes/header.php';
?>

<div class="mb-6 md:mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-serif text-navy mb-2"><?php echo htmlspecialchars($page_title); ?></h1>
        <p class="text-neutral-500 text-sm">Create or edit robust editorial content.</p>
    </div>
    <a href="news.php" class="text-navy font-semibold hover:text-gold-accent transition-colors text-sm border-b border-navy hover:border-gold-accent pb-0.5 self-start sm:self-auto">
        &larr; Back to Newsroom
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="bg-red-50 text-red-600 border border-red-200 p-4 mb-6 text-sm font-medium rounded-sm">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form action="news-edit.php?action=<?php echo $action; ?><?php echo $article_id ? '&id='.$article_id : ''; ?>" method="POST" class="bg-white p-4 md:p-6 lg:p-8 shadow-sm border border-neutral-200 rounded">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

        <!-- Main Content Column -->
        <div class="lg:col-span-2 space-y-6">
            <div>
                <label for="title" class="block text-sm font-semibold text-navy uppercase tracking-wider mb-2">Article Title</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-lg font-serif">
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-semibold text-navy uppercase tracking-wider mb-2">Excerpt / Summary</label>
                <textarea id="excerpt" name="excerpt" rows="3" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm"><?php echo htmlspecialchars($article['excerpt']); ?></textarea>
                <p class="text-xs text-neutral-400 mt-1">A brief summary of the article for the news grid cards.</p>
            </div>

            <div>
                <label for="content" class="block text-sm font-semibold text-navy uppercase tracking-wider mb-2">Article Content (HTML formatting allowed)</label>
                <textarea id="content" name="content" rows="15" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm font-mono"><?php echo htmlspecialchars($article['content']); ?></textarea>
            </div>
        </div>

        <!-- Sidebar / Meta Column -->
        <div class="space-y-6">
            <div class="bg-gray-50 p-4 md:p-6 border border-gray-200 rounded">
                <h3 class="text-sm font-bold text-navy uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Publishing Settings</h3>

                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-2">Status</label>
                        <select id="status" name="status" class="w-full border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:border-gold-accent rounded">
                            <option value="Draft" <?php echo $article['status'] === 'Draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="Published" <?php echo $article['status'] === 'Published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-2">Category</label>
                        <select id="category" name="category" class="w-full border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:border-gold-accent rounded">
                            <option value="Press Release" <?php echo $article['category'] === 'Press Release' ? 'selected' : ''; ?>>Press Releases</option>
                            <option value="Subsidiary News" <?php echo $article['category'] === 'Subsidiary News' ? 'selected' : ''; ?>>Subsidiary News</option>
                            <option value="Leadership Perspectives" <?php echo $article['category'] === 'Leadership Perspectives' ? 'selected' : ''; ?>>Leadership Perspectives</option>
                            <option value="Foundation" <?php echo $article['category'] === 'Foundation' ? 'selected' : ''; ?>>Foundation</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-gray-200">
                    <button type="submit" class="w-full bg-navy text-white font-semibold uppercase tracking-widest py-3 hover:bg-gold-accent hover:text-navy transition-colors text-sm shadow-md rounded">
                        <?php echo $action === 'edit' ? 'Update Article' : 'Save Article'; ?>
                    </button>

                    <?php if ($action === 'edit'): ?>
                    <a href="news-delete.php?id=<?php echo $article_id; ?>" class="block text-center w-full mt-4 py-2.5 text-xs font-bold uppercase tracking-widest text-red-500 hover:text-red-700 hover:bg-red-50 border border-red-200 rounded transition-colors" onclick="return confirm('Are you sure you want to delete this article? This cannot be undone.');">
                        Delete Article
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    </div>
</form>

<?php include 'includes/footer.php'; ?>
