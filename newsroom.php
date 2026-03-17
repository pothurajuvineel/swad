<?php
require_once __DIR__ . '/includes/db.php';

// Pagination setup
$limit = 6;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Category filtering (for basic frontend implementation)
$category_filter = '';
$params = [];
$cat_query = '';

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category_filter = $_GET['category'];
    $cat_query = " AND category = :category ";
    $params[':category'] = $category_filter;
}

// Fetch total pages
$count_query = "SELECT COUNT(*) FROM news_articles WHERE status = 'Published' $cat_query";
$stmt_count = $pdo->prepare($count_query);
foreach ($params as $key => $val) {
    if (is_int($val)) $stmt_count->bindValue($key, $val, PDO::PARAM_INT);
    else $stmt_count->bindValue($key, $val, PDO::PARAM_STR);
}
$stmt_count->execute();
$total_articles = $stmt_count->fetchColumn();
$total_pages = ceil($total_articles / $limit);

// Fetch articles
$query = "SELECT title, slug, category, excerpt, DATE_FORMAT(published_date, '%M %d, %Y') as formatted_date FROM news_articles WHERE status = 'Published' $cat_query ORDER BY published_date DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($query);

// Bind params again
foreach ($params as $key => $val) {
    if (is_int($val)) $stmt->bindValue($key, $val, PDO::PARAM_INT);
    else $stmt->bindValue($key, $val, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$news_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'News & Insights';
$meta_description = 'Latest announcements, press releases, and perspectives from SWAD Holdings Ltd and its subsidiaries.';
include 'includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-white text-navy overflow-hidden">
    <div class="relative z-10 max-w-content mx-auto px-6 fade-in-up">
        <h1 class="text-hero mb-6">Newsroom.</h1>
        <div class="w-16 h-px bg-gold-rule mb-8"></div>
        <p class="text-xl text-neutral-600 max-w-2xl font-light leading-relaxed">
            Latest announcements, press releases, and perspectives from SWAD Holdings Ltd and its global subsidiaries.
        </p>
    </div>
</section>

<!-- Filter/Tabs -->
<section class="bg-neutral-warm py-6 border-y border-neutral-200 sticky top-20 z-40 shadow-sm">
    <div class="max-w-content mx-auto px-6 flex space-x-8 overflow-x-auto whitespace-nowrap scrollbar-hide text-sm font-semibold uppercase tracking-widest text-neutral-600">
        <a href="newsroom.php" class="<?php echo empty($category_filter) ? 'text-navy border-gold-accent' : 'hover:text-navy border-transparent hover:border-navy'; ?> transition-colors pb-1 border-b-2">All Updates</a>
        <a href="newsroom.php?category=Press Release" class="<?php echo $category_filter === 'Press Release' ? 'text-navy border-gold-accent' : 'hover:text-navy border-transparent hover:border-navy'; ?> transition-colors pb-1 border-b-2">Press Releases</a>
        <a href="newsroom.php?category=Subsidiary News" class="<?php echo $category_filter === 'Subsidiary News' ? 'text-navy border-gold-accent' : 'hover:text-navy border-transparent hover:border-navy'; ?> transition-colors pb-1 border-b-2">Subsidiary News</a>
        <a href="newsroom.php?category=Leadership Perspectives" class="<?php echo $category_filter === 'Leadership Perspectives' ? 'text-navy border-gold-accent' : 'hover:text-navy border-transparent hover:border-navy'; ?> transition-colors pb-1 border-b-2">Leadership Perspectives</a>
        <a href="newsroom.php?category=Foundation" class="<?php echo $category_filter === 'Foundation' ? 'text-navy border-gold-accent' : 'hover:text-navy border-transparent hover:border-navy'; ?> transition-colors pb-1 border-b-2">Foundation</a>
    </div>
</section>

<!-- News Grid -->
<section class="bg-neutral-warm section-padding min-h-screen">
    <div class="max-w-content mx-auto px-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php if (count($news_items) > 0): ?>
                <?php foreach ($news_items as $index => $item): ?>
                <article onclick="window.location.href='news-article.php?article=<?php echo htmlspecialchars($item['slug']); ?>'" class="bg-white fade-in-up flex flex-col h-full shadow-sm group hover:shadow-xl transition-shadow duration-300 cursor-pointer" style="transition-delay: <?php echo ($index % 3) * 100; ?>ms;">
                    <!-- Optional Image Placeholder -->
                    <div class="h-48 bg-navy relative overflow-hidden hidden">
                        <!-- If images are added later -->
                    </div>
                    
                    <div class="p-8 flex flex-col flex-grow">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gold-accent text-xs font-semibold uppercase tracking-widest"><?php echo htmlspecialchars($item['category']); ?></span>
                            <span class="text-neutral-400 text-xs font-serif italic"><?php echo htmlspecialchars($item['formatted_date']); ?></span>
                        </div>
                        <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors" style="font-family: 'Playfair Display', serif;">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </h3>
                        <p class="text-neutral-600 text-sm leading-relaxed font-light mb-6 flex-grow">
                            <?php echo htmlspecialchars($item['excerpt']); ?>
                        </p>
                        <div class="text-navy text-xs font-bold uppercase tracking-widest flex items-center group-hover:text-gold-accent transition-colors">
                            Read Article <svg class="w-3 h-3 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                 <div class="col-span-1 md:col-span-3 text-center py-12 text-neutral-500 font-light italic bg-white border border-neutral-200">
                    No articles found matching this criteria.
                 </div>
            <?php endif; ?>

        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="mt-16 flex justify-center fade-in-up">
            <nav class="flex space-x-2">
                <?php
                // Preserve category filter in pagination
                $query_params = $_GET;
                
                for ($i = 1; $i <= $total_pages; $i++):
                    $query_params['page'] = $i;
                    $url = '?' . http_build_query($query_params);
                    $activeClass = ($i == $page) ? 'bg-navy text-white' : 'bg-white border border-neutral-300 text-navy hover:bg-neutral-100 transition-colors';
                ?>
                    <a href="<?php echo htmlspecialchars($url); ?>" class="px-4 py-2 text-sm font-semibold font-serif <?php echo $activeClass; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </nav>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- Media Contact -->
<section class="bg-navy text-white py-16">
    <div class="max-w-content mx-auto px-6 text-center fade-in-up">
        <h3 class="text-2xl font-serif mb-4 text-gold-accent">Media & Press Enquiries</h3>
        <p class="text-neutral-warm/80 font-light mb-6">For press materials, interview requests, or media assets, please contact Group Corporate Communications.</p>
        <a href="mailto:Info@swadonline.com" class="text-gold-accent font-semibold text-lg hover:text-white transition-colors underline decoration-gold-accent/30 underline-offset-8">Info@swadonline.com</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
