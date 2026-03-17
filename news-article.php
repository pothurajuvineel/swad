<?php
require_once __DIR__ . '/includes/db.php';

if (!isset($_GET['article']) || empty($_GET['article'])) {
    header('Location: newsroom.php');
    exit;
}

$slug = $_GET['article'];

$stmt = $pdo->prepare("SELECT title, category, content, DATE_FORMAT(published_date, '%M %d, %Y') as formatted_date, excerpt, status FROM news_articles WHERE slug = ?");
$stmt->execute([$slug]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article || $article['status'] !== 'Published') {
    // If not found or not published, redirect or show 404
    header('Location: newsroom.php');
    exit;
}

$page_title = $article['title'];
$meta_description = htmlspecialchars($article['excerpt']);
include 'includes/header.php';
?>

<!-- Article Header -->
<section class="relative pt-40 pb-20 bg-white text-navy overflow-hidden">
    <div class="max-w-prose mx-auto px-6 fade-in-up">
        <div class="flex items-center space-x-4 mb-6 text-sm">
            <a href="newsroom.php" class="text-neutral-500 hover:text-navy transition-colors font-semibold uppercase tracking-widest flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Newsroom
            </a>
            <span class="text-neutral-300">/</span>
            <span class="text-gold-accent font-semibold uppercase tracking-widest"><?php echo htmlspecialchars($article['category']); ?></span>
        </div>
        
        <h1 class="text-4xl md:text-5xl font-serif text-navy mb-8 leading-tight">
            <?php echo htmlspecialchars($article['title']); ?>
        </h1>
        
        <div class="flex items-center space-x-4 text-neutral-500 font-serif italic mb-12">
            <span><?php echo htmlspecialchars($article['formatted_date']); ?></span>
            <span class="w-1 h-1 bg-neutral-300 rounded-full"></span>
            <span>SWAD Corporate Communications</span>
        </div>
        
        <div class="w-full h-px bg-gold-rule/50"></div>
    </div>
</section>

<!-- Article Content -->
<section class="bg-white pb-32">
    <div class="max-w-prose mx-auto px-6 fade-in-up">
        
        <!-- Optional Featured Image -->
        <div class="w-full aspect-video bg-navy mb-16 hidden">
            <!-- Inject image here if added to schema -->
        </div>

        <div class="prose prose-lg prose-navy max-w-none">
            <!-- Ensure content from TinyMCE/DB is safely output, but allowing HTML -->
            <?php 
                // We're trusting the content coming from the DB here because it was sanitized via CMS.
                // In a stricter environment, use HTMLPurifier.
                echo $article['content']; 
            ?>
        </div>
        
        <div class="mt-20 pt-10 border-t border-neutral-200">
            <h3 class="text-xl font-serif text-navy mb-4">Share this article</h3>
            <div class="flex space-x-4">
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="w-10 h-10 rounded-full border border-neutral-300 flex items-center justify-center text-neutral-500 hover:border-navy hover:text-navy transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($article['title']); ?>" target="_blank" class="w-10 h-10 rounded-full border border-neutral-300 flex items-center justify-center text-neutral-500 hover:border-navy hover:text-navy transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Additional CMS specific styling -->
<style>
/* Prose overrides for TinyMCE content formatting */
.prose-navy p { color: theme('colors.neutral.600'); line-height: 1.8; font-weight: 300; }
.prose-navy h2 { font-family: 'Playfair Display', serif; color: theme('colors.navy.DEFAULT'); font-weight: 700; border-bottom: 1px solid theme('colors.gold.rule'); padding-bottom: 0.5rem; margin-top: 3rem; }
.prose-navy h3 { font-family: 'Playfair Display', serif; color: theme('colors.navy.DEFAULT'); font-weight: 600; margin-top: 2rem; }
.prose-navy a { color: theme('colors.gold.accent'); text-decoration: none; font-weight: 600; }
.prose-navy a:hover { color: theme('colors.navy.DEFAULT'); }
.prose-navy blockquote { font-family: 'Playfair Display', serif; font-style: italic; border-left-color: theme('colors.gold.accent'); background-color: theme('colors.neutral.warm'); padding: 1.5rem; border-radius: 0 0.5rem 0.5rem 0; width: 110%; margin-left: -5%; color: theme('colors.navy.DEFAULT'); font-size: 1.25rem; }
.prose-navy ul { list-style-type: none; padding-left: 0; }
.prose-navy ul li { position: relative; padding-left: 1.5rem; margin-bottom: 0.5rem; color: theme('colors.neutral.600'); }
.prose-navy ul li::before { content: '•'; position: absolute; left: 0; color: theme('colors.gold.accent'); font-weight: bold; }
</style>

<?php include 'includes/footer.php'; ?>
