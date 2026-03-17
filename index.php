<?php
require_once __DIR__ . '/includes/db.php';

// Fetch the 3 latest published news articles
$stmt = $pdo->prepare("SELECT title, category, excerpt, slug, DATE_FORMAT(published_date, '%b %d, %Y') as date FROM news_articles WHERE status = 'Published' ORDER BY published_date DESC, created_at DESC LIMIT 3");
$stmt->execute();
$latest_news = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If there are less than 3 articles in the DB, we might want to pad with static ones or just show what we have.
// We'll proceed by just showing what is fetched.
?>
<?php
$page_title = 'Building the Institutions that Africa Deserves';
$meta_description = 'SWAD Holdings Ltd is a privately held, family-owned global investment and operating group — headquartered in Lagos, and operating across four continents.';
include 'includes/header.php';
?>

<!-- 1.1 Hero Section -->
<section class="relative h-screen min-h-[700px] flex items-center justify-center bg-navy overflow-hidden home-hero">
    <!-- Animated Topographic Lines Background (Simulated via CSS) -->
    <div class="absolute inset-0 z-0 opacity-5 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCI+PHBhdGggZD0iTTAgMGg0MHY0MEgweiIgZmlsbD0ibm9uZSIvPPHBPHBhdGggZD0iTTIwLjUgMjBMMCAyMCIgc3Ryb2tlPSIjQjg5NzJBIiBzdHJva2Utd2lkdGg9IjEiIG9wYWNpdHk9IjAuMSIvPjwvc3ZnPg==')] bg-repeat animate-[ping_10s_linear_infinite]"></div>
    
    <div class="relative z-10 max-w-[1000px] mx-auto px-6 text-center text-white fade-in-up">
        <!-- Logotype (Visible before scroll) -->
        <div class="text-gold-accent font-serif font-bold text-3xl tracking-wide mb-12">SWAD.</div>
        
        <h1 class="text-hero mb-6">Building the Institutions <br /> that Africa Deserves.</h1>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl mx-auto mb-12 font-light leading-relaxed">
            SWAD Holdings Ltd is a privately held, family-owned global investment and operating group — headquartered in Lagos, and operating across four continents.
        </p>
        
        <a href="subsidiaries.php" class="inline-block bg-gold-accent text-navy px-8 py-4 font-semibold hover:bg-gold-rule transition-colors text-lg tracking-wide rounded-sm shadow-[0_0_20px_rgba(184,151,42,0.3)] hover:shadow-[0_0_30px_rgba(184,151,42,0.5)] transform hover:-translate-y-1">
            Explore the Group
        </a>
    </div>

    <!-- Scroll indicator removed per design request -->
</section>

<!-- 1.2 Group-at-a-Glance Stats Bar -->
<section class="bg-charcoal text-white py-16">
    <div class="max-w-content mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-4 text-center">
            <div class="fade-in-up">
                <div class="text-5xl md:text-6xl font-bold text-gold-accent font-serif mb-2">10</div>
                <div class="text-label text-neutral-warm/80">Wholly Owned Subsidiaries</div>
            </div>
            <div class="fade-in-up" style="transition-delay: 100ms;">
                <div class="text-5xl md:text-6xl font-bold text-gold-accent font-serif mb-2">4</div>
                <div class="text-label text-neutral-warm/80">Global Offices <br class="hidden md:block"/>(Lagos, London, Dubai, New York)</div>
            </div>
            <div class="fade-in-up" style="transition-delay: 200ms;">
                <div class="text-5xl md:text-6xl font-bold text-gold-accent font-serif mb-2">30+</div>
                <div class="text-label text-neutral-warm/80">Industries Addressed Across the Group</div>
            </div>
            <div class="fade-in-up" style="transition-delay: 300ms;">
                <div class="text-5xl md:text-6xl font-bold text-gold-accent font-serif mb-2">1</div>
                <div class="text-label text-neutral-warm/80">Vision — Private & Family-Owned</div>
            </div>
        </div>
    </div>
</section>

<!-- 1.3 Group Identity Statement -->
<section class="bg-neutral-warm section-padding overflow-hidden">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <!-- Left Text 60% -->
            <div class="lg:w-[60%] fade-in-up">
                <span class="text-label text-gold-accent mb-4 block">WHO WE ARE</span>
                <h2 class="text-h1 mb-8" style="font-family: 'Playfair Display', serif;">A Conglomerate Built on Patient Capital.</h2>
                
                <div class="space-y-6 text-body">
                    <p>
                        SWAD Holdings Ltd is the apex holding company of a diversified group of ten wholly owned subsidiaries, each independently headquartered in Nigeria and focused on a distinct sector. We deploy patient, permanent capital — never constrained by quarterly horizons or public market pressures — to build enduring institutions that create lasting value across Africa and the world.
                    </p>
                    <p>
                        Founded and chaired by Onyekachi Chinaecherem Ezinwoke, the group spans digital infrastructure, energy, financial services, logistics, real estate, telecommunications, agriculture, mining, and investment. We are not a fund. We are not a venture vehicle. We are a builder — with a multi-decade horizon and the discipline to match.
                    </p>
                </div>
            </div>

            <!-- Right Visual 40% -->
            <div class="lg:w-[40%] flex justify-center lg:justify-end fade-in-up">
                <!-- Abstract African Continent Line Art in Gold -->
                <svg width="300" height="350" viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-80">
                    <path d="M40 10 C 20 20, 10 40, 5 60 C 0 80, 20 100, 40 110 C 60 120, 80 100, 90 80 C 100 60, 80 30, 60 10 C 50 0, 40 10, 40 10 Z" stroke="#B8972A" stroke-width="0.5" fill="none" stroke-dasharray="2 1"/>
                    <path d="M42 12 C 22 22, 12 42, 7 62 C 2 82, 22 102, 42 112 C 62 122, 82 102, 92 82 C 102 62, 82 32, 62 12 C 52 2, 42 12, 42 12 Z" stroke="#1A1A2E" stroke-width="0.2" fill="none" class="animate-pulse" />
                     <!-- Abstract dots representing global offices -->
                    <circle cx="20" cy="50" r="2" fill="#B8972A" /> <!-- Lagos -->
                    <circle cx="35" cy="20" r="2" fill="#B8972A" /> <!-- London approx -->
                    <circle cx="70" cy="40" r="2" fill="#B8972A" /> <!-- Dubai approx -->
                    <circle cx="5" cy="30" r="2" fill="#B8972A" /> <!-- NY approx -->
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- 1.4 Subsidiaries Overview Grid -->
<section class="bg-navy text-white section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="text-center mb-16 fade-in-up">
            <span class="text-label text-gold-accent block mb-4">OUR SUBSIDIARIES</span>
            <h2 class="text-h1 text-white" style="font-family: 'Playfair Display', serif;">Ten Companies. One Vision.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 lg:grid-cols-[repeat(2,minmax(0,1fr))] gap-6">
            <?php
            $subsidiaries = [
                ['name' => 'SWAD Digital Solutions', 'sector' => 'Technology & Cloud Infrastructure', 'desc' => "Building Africa's digital backbone: cloud compute, enterprise AI, consumer platforms, and IT hardware.", 'url' => 'subsidiaries/digital.php'],
                ['name' => 'SWAD Energy', 'sector' => 'Energy', 'desc' => 'Integrated energy operations spanning E&P, gas processing, power generation, petroleum product trading, fuel retail, and off-grid distributed energy.', 'url' => 'subsidiaries/energy.php'],
                ['name' => 'SWAD Integrated Logistics', 'sector' => 'Logistics & Supply Chain', 'desc' => 'Bonded terminals, cold-chain warehousing, multimodal transport, and procurement services across Africa.', 'url' => 'subsidiaries/logistics.php'],
                ['name' => 'SWAD Developments', 'sector' => 'Real Estate & Hospitality', 'desc' => 'Commercial, residential, mixed-use developments and premium hospitality assets.', 'url' => 'subsidiaries/developments.php'],
                ['name' => 'SWAD Financial Services', 'sector' => 'Financial Services', 'desc' => 'Payments, digital banking, asset management, structured credit, insurance, and crypto OTC.', 'url' => 'subsidiaries/financial-services.php'],
                ['name' => 'SWAD InfraTel', 'sector' => 'Telecommunications & Infrastructure', 'desc' => 'Cell towers, fibre optic networks, data centres, and mobile network operations.', 'url' => 'subsidiaries/infratel.php'],
                ['name' => 'SWAD Agro International', 'sector' => 'Agriculture & Food', 'desc' => 'Frozen protein, food processing, farming, and global soft commodity trading.', 'url' => 'subsidiaries/agro.php'],
                ['name' => 'SWAD Global Resources', 'sector' => 'Mining & Metals', 'desc' => 'Gold, lithium, cobalt, copper, coal, and nickel: exploration, extraction, processing, and trading.', 'url' => 'subsidiaries/global-resources.php'],
                ['name' => 'SWAD Capital', 'sector' => 'Investment', 'desc' => 'Equity investments, venture capital, strategic stakes, and fund-of-funds across private and public markets.', 'url' => 'subsidiaries/capital.php'],
                ['name' => 'SWAD Enterprises', 'sector' => 'Infrastructure Concessions', 'desc' => 'Airports, tolling, waste management, water systems, and integrated urban city zones.', 'url' => 'subsidiaries/enterprises.php']
            ];

            foreach ($subsidiaries as $index => $sub) {
                // Determine layout logic so it creates a 5x2 grid
                echo '<a href="' . $base_url . $sub['url'] . '" class="block bg-charcoal p-8 gold-border-lift group fade-in-up" style="transition-delay: ' . ($index % 2 * 100) . 'ms;">';
                echo '  <span class="text-label text-gold-accent block mb-3">' . $sub['sector'] . '</span>';
                echo '  <h3 class="text-xl md:text-2xl font-semibold mb-4 text-white group-hover:text-gold-accent transition-colors">' . $sub['name'] . '</h3>';
                echo '  <p class="text-neutral-warm/70 text-sm leading-relaxed mb-6 h-14 overflow-hidden">' . $sub['desc'] . '</p>';
                echo '  <div class="flex items-center text-gold-accent text-sm font-semibold uppercase tracking-wider group-hover:translate-x-2 transition-transform">';
                echo '      Explore Subsidiary <span class="ml-2">→</span>';
                echo '  </div>';
                echo '</a>';
            }
            ?>
        </div>
    </div>
</section>

<!-- 1.5 Our Approach Section -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <h2 class="text-h1 mb-16 text-center fade-in-up" style="font-family: 'Playfair Display', serif;">How We Build.</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Principle 1 -->
            <div class="fade-in-up">
                <div class="w-12 h-12 rounded-full border border-gold-accent flex items-center justify-center mb-6">
                    <svg class="w-5 h-5 text-gold-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-semibold mb-4 text-navy">Patient Capital</h3>
                <p class="text-body text-neutral-800">
                    We measure success in decades, not quarters. Every investment decision is made with a multigenerational horizon — whether we are entering a new sector or deepening our position in an established one. Patience is not a constraint on our ambition; it is the source of it.
                </p>
            </div>

            <!-- Principle 2 -->
            <div class="fade-in-up" style="transition-delay: 100ms;">
                <div class="w-12 h-12 rounded-full border border-gold-accent flex items-center justify-center mb-6">
                    <svg class="w-5 h-5 text-gold-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-xl font-semibold mb-4 text-navy">Operational Excellence</h3>
                <p class="text-body text-neutral-800">
                    Each subsidiary is governed by an independent board, managed by professional executives, and held to the highest standards of financial reporting and compliance. We build institutions — not projects.
                </p>
            </div>

            <!-- Principle 3 -->
            <div class="fade-in-up" style="transition-delay: 200ms;">
                <div class="w-12 h-12 rounded-full border border-gold-accent flex items-center justify-center mb-6">
                    <svg class="w-5 h-5 text-gold-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-semibold mb-4 text-navy">Africa-Anchored, Globally Integrated</h3>
                <p class="text-body text-neutral-800">
                    Our headquarters is Lagos. Our ambition is the world. Every business we build is designed to become a category leader on the African continent and a competitive force in global markets in time.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 1.6 SWAD Foundation Teaser -->
<section class="relative section-padding bg-navy text-white text-center">
    <!-- Simulated Image Background -->
    <div class="absolute inset-0 z-0 bg-charcoal opacity-40 mix-blend-multiply"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-navy via-navy/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-6 fade-in-up">
        <h2 class="text-h1 mb-6 text-gold-accent" style="font-family: 'Playfair Display', serif;">Beyond Commerce. Towards Legacy.</h2>
        <p class="text-xl text-neutral-warm/90 leading-relaxed mb-10 font-light">
            The SWAD Foundation is the philanthropic expression of the group's belief that commercial success carries a corresponding obligation — to the communities that host our businesses, and the generations who will inherit what we build. Focused on global health, education, social justice, innovation, arts and culture, and community service.
        </p>
        <a href="<?php echo $base_url; ?>foundation.php" class="inline-block border border-gold-accent text-gold-accent px-8 py-4 font-semibold hover:bg-gold-accent hover:text-navy transition-colors text-sm uppercase tracking-widest">
            Learn About the Foundation
        </a>
    </div>
</section>

<!-- 1.7 Latest News & Updates -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="text-center mb-16 fade-in-up">
            <span class="text-label text-gold-accent block mb-4">LATEST FROM SWAD</span>
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">News & Announcements.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <?php if (count($latest_news) > 0): ?>
                <?php foreach ($latest_news as $index => $news): ?>
                <!-- Dynamic News Card -->
                <div class="bg-white p-8 gold-border-lift group fade-in-up flex flex-col h-full shadow-sm" style="transition-delay: <?php echo $index * 100; ?>ms;">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs text-neutral-500 font-serif italic"><?php echo $news['date']; ?></span>
                        <span class="text-label text-gold-accent bg-gold-accent/10 px-2 py-1"><?php echo htmlspecialchars($news['category']); ?></span>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors leading-snug">
                        <?php echo htmlspecialchars($news['title']); ?>
                    </h3>
                    <p class="text-body text-neutral-600 mb-6 flex-grow line-clamp-3">
                        <?php echo htmlspecialchars($news['excerpt']); ?>
                    </p>
                    <a href="<?php echo $base_url; ?>news-article.php?article=<?php echo $news['slug']; ?>" class="text-navy font-semibold text-sm uppercase tracking-wide border-b-2 border-gold-accent inline-block self-start pb-1 group-hover:pr-2 transition-all">Read More <span class="text-gold-accent ml-1">→</span></a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-1 md:col-span-3 text-center py-12 text-neutral-500 font-light italic bg-white border border-neutral-200">
                    No recent announcements available.
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center fade-in-up">
            <a href="<?php echo $base_url; ?>newsroom.php" class="inline-block bg-navy text-white px-8 py-4 font-semibold hover:bg-charcoal transition-colors text-sm uppercase tracking-widest shadow-md">
                View All News
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
