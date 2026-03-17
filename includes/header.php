<?php
// Base URL configuration for relative paths
$base_url = '/';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | SWAD Holdings Ltd' : 'SWAD Holdings Ltd'; ?></title>
    <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : 'SWAD Holdings Ltd is a privately held, family-owned global investment and operating group — headquartered in Lagos, and operating across four continents.'; ?>">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . ' | SWAD Holdings Ltd' : 'SWAD Holdings Ltd'; ?>">
    <meta property="og:description" content="<?php echo isset($meta_description) ? $meta_description : 'SWAD Holdings Ltd is a privately held, family-owned global investment and operating group — headquartered in Lagos, and operating across four continents.'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?php echo $base_url; ?>images/og-image.jpg">
    <link rel="icon" href="<?php echo $base_url; ?>images/favicon.png" type="image/png">
    
    <!-- Google Fonts: Inter and Canela (using Playfair Display as a widely available highly professional serif alternatively, or custom Canela if licensed) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Using Playfair Display as a stand-in for Canela/Freight Display, and Inter for Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            DEFAULT: '#1A1A2E',
                            deep: '#1A1A2E'
                        },
                        gold: {
                            DEFAULT: '#B8972A',
                            accent: '#B8972A',
                            rule: '#C9A84C'
                        },
                        charcoal: {
                            DEFAULT: '#2C2C3E',
                            secondary: '#2C2C3E'
                        },
                        neutral: {
                            warm: '#F5F0E8'
                        },
                        text: {
                            primary: '#1A1A2E',
                            body: '#333333'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'Neue Haas Grotesk', 'Arial', 'Helvetica', 'sans-serif'],
                        serif: ['Canela', 'Playfair Display', 'Freight Display', 'serif'],
                        display: ['Canela', 'Playfair Display', 'Freight Display', 'serif'],
                    },
                    maxWidth: {
                        'content': '1280px',
                    },
                    spacing: {
                        'gutter': '24px',
                        'section': '120px',
                    },
                    transitionDuration: {
                        'fast': '200ms',
                        'slow': '300ms',
                    }
                }
            }
        }
    </script>
    
    <!-- Custom CSS Base Rules -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333333;
            background-color: #F5F0E8; /* Default background */
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, .font-display {
            font-family: 'Playfair Display', serif; /* Canela fallback */
            color: #1A1A2E;
        }
        
        .section-padding {
            padding-top: 120px;
            padding-bottom: 120px;
        }

        .gold-border-lift:hover {
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.1);
            border-color: #B8972A;
            border-left-width: 2px;
            border-right-width: 2px;
            border-top-width: 2px;
            border-bottom-width: 2px;
        }
        
        .gold-border-lift {
            border-left: 2px solid #B8972A;
            transition: all 200ms ease;
        }

        /* Gold Rule Divider */
        .gold-rule {
            height: 1px;
            background-color: #C9A84C;
            width: 100%;
            margin-top: 80px;
            margin-bottom: 80px;
        }

        /* Sticky Nav Scroll State */
        .nav-scrolled {
            background-color: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #B8972A;
        }
        
        /* Typography overrides based on spec */
        .text-hero {
            font-size: clamp(40px, 5vw, 80px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }
        
        /* Hero-specific contrast improvements */
        .home-hero .text-hero {
            color: #ffffff !important;
            text-shadow: 0 8px 30px rgba(0,0,0,0.6);
        }
        .text-h1 {
            font-family: 'Inter', sans-serif;
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 600;
            line-height: 1.2;
        }
        
        .text-h2 {
            font-family: 'Inter', sans-serif;
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 500;
            line-height: 1.3;
        }
        
        .text-body {
            font-size: clamp(16px, 1.2vw, 18px);
            line-height: 1.7;
        }
        
        .text-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.15em;
        }
        
        .text-nav {
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        /* Animation Classes */
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        
        .fade-in-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-neutral-warm">

<!-- Sticky Navigation -->
<nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-navy text-white text-nav px-6">
    <div class="max-w-content mx-auto h-20 flex items-center justify-between w-full">
        
        <!-- Logotype -->
        <a href="<?php echo $base_url; ?>index.php" class="flex items-center flex-shrink-0 mr-8 lg:mr-12" aria-label="SWAD Holdings">
            <img src="<?php echo $base_url; ?>images/logo.webp" alt="SWAD Holdings logo" class="h-10 sm:h-12 w-auto">
        </a>

        <!-- Desktop Navigation Actions -->
        <div class="hidden lg:flex items-center space-x-8">
            <a href="<?php echo $base_url; ?>about.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">About</a>
            <a href="<?php echo $base_url; ?>group-structure.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Group</a>
            
            <!-- Subsidiaries Mega Menu Trigger -->
            <div class="relative group h-20 flex items-center">
                <a href="<?php echo $base_url; ?>subsidiaries.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent group-hover:border-gold-accent">Subsidiaries</a>
                
                <!-- Mega Menu Dropdown -->
                <div class="absolute top-20 left-1/2 -translate-x-1/2 w-[600px] bg-white text-text-primary shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border-t-2 border-gold-accent p-8 grid grid-cols-2 gap-x-8 gap-y-4">
                    <a href="<?php echo $base_url; ?>subsidiaries/digital.php" class="hover:text-gold-accent text-sm font-medium">SWAD Digital Solutions</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/energy.php" class="hover:text-gold-accent text-sm font-medium">SWAD Energy</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/logistics.php" class="hover:text-gold-accent text-sm font-medium">SWAD Integrated Logistics</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/developments.php" class="hover:text-gold-accent text-sm font-medium">SWAD Developments</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/financial-services.php" class="hover:text-gold-accent text-sm font-medium">SWAD Financial Services</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/infratel.php" class="hover:text-gold-accent text-sm font-medium">SWAD InfraTel</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/agro.php" class="hover:text-gold-accent text-sm font-medium">SWAD Agro International</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/global-resources.php" class="hover:text-gold-accent text-sm font-medium">SWAD Global Resources</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/capital.php" class="hover:text-gold-accent text-sm font-medium">SWAD Capital</a>
                    <a href="<?php echo $base_url; ?>subsidiaries/enterprises.php" class="hover:text-gold-accent text-sm font-medium">SWAD Enterprises</a>
                </div>
            </div>

            <a href="<?php echo $base_url; ?>strategy.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Strategy</a>
            <a href="<?php echo $base_url; ?>governance.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Governance</a>
            <a href="<?php echo $base_url; ?>foundation.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Foundation</a>
            <a href="<?php echo $base_url; ?>newsroom.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Newsroom</a>
            <a href="<?php echo $base_url; ?>careers.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Careers</a>
            <a href="<?php echo $base_url; ?>contact.php" class="hover:text-gold-accent transition-colors py-2 border-b-2 border-transparent hover:border-gold-accent">Contact</a>
        </div>

        <!-- CTA Button -->
        <div class="hidden lg:block ml-8 flex-shrink-0">
            <a href="<?php echo $base_url; ?>subsidiaries.php" class="bg-gold-accent text-navy px-6 py-3 font-semibold hover:bg-gold-rule transition-colors text-sm">
                Explore the Group
            </a>
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" class="lg:hidden text-white focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

    <!-- Mobile Full Screen Overlay Menu -->
    <div id="mobile-menu" class="fixed inset-0 bg-navy z-40 flex flex-col pt-24 px-6 opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="flex flex-col space-y-6 text-lg">
            <a href="<?php echo $base_url; ?>about.php" class="hover:text-gold-accent">About</a>
            <a href="<?php echo $base_url; ?>group-structure.php" class="hover:text-gold-accent">Group Structure</a>
            <a href="<?php echo $base_url; ?>subsidiaries.php" class="hover:text-gold-accent text-gold-accent">Subsidiaries Overview</a>
            <a href="<?php echo $base_url; ?>strategy.php" class="hover:text-gold-accent">Strategy</a>
            <a href="<?php echo $base_url; ?>governance.php" class="hover:text-gold-accent">Governance</a>
            <a href="<?php echo $base_url; ?>foundation.php" class="hover:text-gold-accent">Foundation</a>
            <a href="<?php echo $base_url; ?>newsroom.php" class="hover:text-gold-accent">Newsroom</a>
            <a href="<?php echo $base_url; ?>careers.php" class="hover:text-gold-accent">Careers</a>
            <a href="<?php echo $base_url; ?>contact.php" class="hover:text-gold-accent">Contact</a>
            <div class="pt-6">
                <a href="<?php echo $base_url; ?>subsidiaries.php" class="inline-block w-full text-center bg-gold-accent text-navy px-6 py-4 font-semibold">
                    Explore the Group
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Main Wrapper -->
<main class="min-h-screen">
