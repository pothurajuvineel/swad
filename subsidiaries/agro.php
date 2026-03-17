<?php
$base_url = '../';
$page_title = 'SWAD Agro International Ltd';
$meta_description = "Feeding the Continent. Trading the World.";
include '../includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden min-h-[60vh]">
    <div class="absolute inset-0 z-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1595825833427-020ceb2a4773?q=80&w=2670&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-navy via-navy/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-content mx-auto px-6 w-full fade-in-up">
        <span class="text-label text-gold-accent block mb-6">SWAD AGRO INTERNATIONAL LTD</span>
        <h1 class="text-hero mb-6 text-white max-w-4xl leading-tight">Feeding the Continent. <br/> <span class="text-gold-accent">Trading the World.</span></h1>
        <div class="w-16 h-px bg-gold-rule mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl font-light leading-relaxed">
            SWAD Agro International Ltd is the group's agriculture and food business, spanning frozen protein cold-chain distribution, food production and processing, farming operations, and global soft commodity trading.
        </p>
    </div>
</section>

<!-- What We Do -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="fade-in-up mb-16 text-center">
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">Operations.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm">
                <h3 class="text-xl font-bold text-navy mb-4">Frozen Protein</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Sourcing, importing, and distributing frozen fish, beef, poultry, and lamb through a cold-chain network serving consumers and institutional buyers across Nigeria and Africa.</p>
            </div>
            
            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 50ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Food Production & Processing</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Rice milling, flour processing, sugar refining, and vegetable oil production serving domestic food markets.</p>
            </div>

            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 100ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Farming</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Large-scale livestock and crop farming operations contributing to domestic food production and supply chain integration.</p>
            </div>

            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 150ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Agro Trading</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Global sourcing, trading, and distribution of grains, edible oils, and soft commodities, with a trading desk serving institutional buyers across Africa.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Approach & Contact -->
<section class="bg-navy text-white section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="lg:w-1/2 fade-in-up">
                <h2 class="text-h1 mb-6 text-gold-accent" style="font-family: 'Playfair Display', serif;">Our Approach.</h2>
                <div class="w-16 h-px bg-gold-rule mb-8"></div>
                <p class="text-lg leading-relaxed text-neutral-warm/80 font-light mb-10">
                    Food security is one of Africa's most urgent structural challenges — and one of its most significant commercial opportunities. SWAD Agro International is building an integrated agribusiness platform that connects global supply with African demand, reduces post-harvest losses, strengthens cold-chain infrastructure, and builds domestic food processing capacity. We approach agriculture as an industry, not a development project.
                </p>
                
                <div class="mt-8 pt-6 border-t border-white/10">
                    <h3 class="text-lg font-serif mb-4 font-semibold text-white">Partnership Enquiries</h3>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gold-accent mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <a href="mailto:Info@swadonline.com" class="text-gold-accent font-semibold hover:text-white transition-colors break-all">Info@swadonline.com</a>
                    </div>
                </div>
            </div>
            
            <div class="lg:w-1/2 w-full fade-in-up border-l-2 border-gold-accent pl-10" style="transition-delay: 100ms;">
                 <ul class="space-y-6">
                    <li class="flex items-start">
                        <span class="text-gold-accent mt-1 mr-4">▪</span>
                        <p class="text-neutral-warm/80">Connecting global supply with African demand</p>
                    </li>
                    <li class="flex items-start">
                        <span class="text-gold-accent mt-1 mr-4">▪</span>
                        <p class="text-neutral-warm/80">Reducing post-harvest losses structurally</p>
                    </li>
                    <li class="flex items-start">
                        <span class="text-gold-accent mt-1 mr-4">▪</span>
                        <p class="text-neutral-warm/80">Strengthening pan-African cold-chain infrastructure</p>
                    </li>
                    <li class="flex items-start">
                        <span class="text-gold-accent mt-1 mr-4">▪</span>
                        <p class="text-neutral-warm/80">Building resilient domestic food processing capacity</p>
                    </li>
                 </ul>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
