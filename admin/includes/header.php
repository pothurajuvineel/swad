<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once __DIR__ . '/../../includes/db.php';

// Authentication Check:
// If the user is NOT on the login page AND they are not logged in, redirect them to login.
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page != 'login.php' && !isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = isset($page_title) ? $page_title : 'Admin Control Panel';
$base_url = '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | SWAD Holdings Ltd' : 'SWAD Admin'; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { DEFAULT: '#1A1A2E' },
                        gold: { DEFAULT: '#B8972A', accent: '#B8972A', rule: '#C9A84C' },
                        charcoal: { DEFAULT: '#2C2C3E' },
                        neutral: { warm: '#F5F0E8' }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-neutral-warm text-navy min-h-screen flex flex-col">
    <!-- Admin Header -->
    <header class="bg-navy text-white shadow-md z-50 sticky top-0">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="dashboard.php" class="text-gold-accent font-serif font-bold text-xl tracking-wide flex items-center">
                SWAD. <span class="text-white/50 text-sm font-sans font-normal ml-3 tracking-widest uppercase">Admin Panel</span>
            </a>
            
            <?php if(basename($_SERVER['PHP_SELF']) != 'login.php'): ?>
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-6 text-sm font-semibold uppercase tracking-widest text-white/70">
                <a href="dashboard.php" class="hover:text-gold-accent transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'text-gold-accent' : ''; ?>">Dashboard</a>
                <a href="news.php" class="hover:text-gold-accent transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'text-gold-accent' : ''; ?>">Newsroom</a>
                <a href="jobs.php" class="hover:text-gold-accent transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'jobs.php' ? 'text-gold-accent' : ''; ?>">Jobs</a>
                <a href="applications.php" class="hover:text-gold-accent transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'applications.php' ? 'text-gold-accent' : ''; ?>">Applications</a>
                <a href="settings.php" class="hover:text-gold-accent transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'text-gold-accent' : ''; ?>">Settings</a>
                <span class="w-px h-4 bg-white/20"></span>
                <a href="logout.php" class="hover:text-red-400 transition-colors">Logout</a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="admin-mobile-btn" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <?php endif; ?>
        </div>
    </header>

    <!-- Admin Mobile Menu Overlay -->
    <?php if(basename($_SERVER['PHP_SELF']) != 'login.php'): ?>
    <div id="admin-mobile-menu" class="fixed inset-0 bg-navy z-40 flex flex-col pt-24 px-6 opacity-0 pointer-events-none transition-opacity duration-300 md:hidden text-white text-lg font-semibold uppercase tracking-widest space-y-6">
        <a href="dashboard.php" class="hover:text-gold-accent <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'text-gold-accent' : ''; ?>">Dashboard</a>
        <a href="news.php" class="hover:text-gold-accent <?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'text-gold-accent' : ''; ?>">Newsroom</a>
        <a href="jobs.php" class="hover:text-gold-accent <?php echo basename($_SERVER['PHP_SELF']) == 'jobs.php' ? 'text-gold-accent' : ''; ?>">Jobs</a>
        <a href="applications.php" class="hover:text-gold-accent <?php echo basename($_SERVER['PHP_SELF']) == 'applications.php' ? 'text-gold-accent' : ''; ?>">Applications</a>
        <a href="settings.php" class="hover:text-gold-accent <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'text-gold-accent' : ''; ?>">Settings</a>
        <div class="pt-6 border-t border-white/20">
            <a href="logout.php" class="text-red-400 hover:text-red-300">Logout</a>
        </div>
    </div>
    <script>
        const adminMobileBtn = document.getElementById('admin-mobile-btn');
        const adminMobileMenu = document.getElementById('admin-mobile-menu');
        
        if (adminMobileBtn && adminMobileMenu) {
            adminMobileBtn.addEventListener('click', () => {
                const isClosed = adminMobileMenu.classList.contains('opacity-0');
                if (isClosed) {
                    adminMobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                    adminMobileMenu.classList.add('opacity-100', 'pointer-events-auto');
                    document.body.style.overflow = 'hidden';
                } else {
                    adminMobileMenu.classList.add('opacity-0', 'pointer-events-none');
                    adminMobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                    document.body.style.overflow = '';
                }
            });
        }
    </script>
    <?php endif; ?>

    <!-- Main Content Area -->
    <main class="flex-grow p-8 max-w-7xl mx-auto w-full">
