<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Dashboard Overview';

// Initialize with defaults
$published_news_count = 0;
$messages_count = 0;
$applications_count = 0;
$active_jobs_count = 0;

// Fetch dynamic data from database
if (isset($pdo)) {
    try {
        // Get count of published news articles
        $news_stmt = $pdo->query("SELECT COUNT(*) FROM news_articles WHERE status = 'Published'");
        $published_news_count = (int)$news_stmt->fetchColumn();

        // Get count of active job postings
        $jobs_stmt = $pdo->query("SELECT COUNT(*) FROM job_postings WHERE status = 'Active'");
        $active_jobs_count = (int)$jobs_stmt->fetchColumn();

        // Get count of career applications (check if table exists)
        try {
            $applications_stmt = $pdo->query("SELECT COUNT(*) FROM job_applications");
            $applications_count = (int)$applications_stmt->fetchColumn();
        } catch (PDOException $e) {
            // Table might not exist yet or is empty
            $applications_count = 0;
        }

        // Get count of contact form messages (check if table exists)
        try {
            $messages_stmt = $pdo->query("SELECT COUNT(*) FROM contact_submissions");
            $messages_count = (int)$messages_stmt->fetchColumn();
        } catch (PDOException $e) {
            // Table might not exist yet
            $messages_count = 0;
        }

    } catch (PDOException $e) {
        // Keep default values if database queries fail
        error_log("Dashboard query error: " . $e->getMessage());
    }
}

include 'includes/header.php';
?>

<div class="mb-6 md:mb-8">
    <h1 class="text-2xl md:text-3xl font-serif text-navy mb-2">Welcome, Admin</h1>
    <p class="text-neutral-500 text-sm">Here is an overview of the SWAD Holdings website activity.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8 md:mb-12">
    <!-- Stat Card 1 -->
    <div class="bg-white p-4 md:p-6 shadow-sm border-l-4 border-navy flex items-center justify-between rounded-r">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-500 mb-1">Published News</h3>
            <div class="text-3xl md:text-4xl font-serif text-navy"><?php echo $published_news_count; ?></div>
        </div>
        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-navy/5 flex items-center justify-center text-navy flex-shrink-0">
            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="bg-white p-4 md:p-6 shadow-sm border-l-4 border-gold-accent flex items-center justify-between rounded-r">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-500 mb-1">Contact Messages</h3>
            <div class="text-3xl md:text-4xl font-serif text-navy"><?php echo $messages_count; ?></div>
        </div>
        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-gold-accent/10 flex items-center justify-center text-gold-accent flex-shrink-0">
            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="bg-white p-4 md:p-6 shadow-sm border-l-4 border-charcoal flex items-center justify-between rounded-r">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-500 mb-1">Career Applications</h3>
            <div class="text-3xl md:text-4xl font-serif text-navy"><?php echo $applications_count; ?></div>
        </div>
        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-charcoal/5 flex items-center justify-center text-charcoal flex-shrink-0">
            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="bg-white p-4 md:p-6 shadow-sm border-l-4 border-green-500 flex items-center justify-between rounded-r">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-neutral-500 mb-1">Active Jobs</h3>
            <div class="text-3xl md:text-4xl font-serif text-navy"><?php echo $active_jobs_count; ?></div>
        </div>
        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-green-500/10 flex items-center justify-center text-green-600 flex-shrink-0">
            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-4 md:p-6 lg:p-8 shadow-sm border border-neutral-200 rounded">
        <h2 class="text-lg md:text-xl font-serif text-navy mb-4 md:mb-6">Quick Actions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
            <a href="news.php" class="block w-full text-center border border-gray-300 py-3 text-sm font-semibold uppercase tracking-widest text-navy hover:bg-navy hover:text-white transition-colors rounded">Manage News Articles</a>
            <a href="jobs.php" class="block w-full text-center border border-gray-300 py-3 text-sm font-semibold uppercase tracking-widest text-navy hover:bg-navy hover:text-white transition-colors rounded">Manage Job Postings</a>
            <a href="applications.php" class="block w-full text-center border border-gray-300 py-3 text-sm font-semibold uppercase tracking-widest text-navy hover:bg-navy hover:text-white transition-colors rounded">View Applications</a>
            <a href="settings.php" class="block w-full text-center border border-gray-300 py-3 text-sm font-semibold uppercase tracking-widest text-navy hover:bg-navy hover:text-white transition-colors rounded">Update Credentials</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
