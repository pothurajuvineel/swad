<?php
$base_url = '../';
$page_title = 'SWAD Developments Ltd';
$meta_description = "Building the Skylines and Sanctuaries of Africa's Prosperity.";
include '../includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden min-h-[60vh]">
    <div class="absolute inset-0 z-0 opacity-15 bg-[url('https://images.unsplash.com/photo-1577908985953-294da00f7e1b?q=80&w=2672&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-navy via-navy/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-content mx-auto px-6 w-full fade-in-up">
        <span class="text-label text-gold-accent block mb-6">SWAD DEVELOPMENTS LTD</span>
        <h1 class="text-hero mb-6 text-white max-w-4xl leading-tight">Building the Skylines and Sanctuaries of <br/> <span class="text-gold-accent">Africa's Prosperity.</span></h1>
        <div class="w-16 h-px bg-gold-rule mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl font-light leading-relaxed">
            SWAD Developments Ltd is the group's real estate development and hospitality subsidiary, delivering commercial, residential, mixed-use, and hospitality assets of the highest quality across Nigeria and Africa.
        </p>
    </div>
</section>

<!-- What We Do -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="fade-in-up mb-16 text-center">
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">Our Portfolio & Assets.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm">
                <h3 class="text-xl font-bold text-navy mb-4">Commercial Development</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Grade-A office buildings and commercial towers built to international standards for corporate occupiers and institutional investors.</p>
            </div>
            
            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 100ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Residential Development</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Premium residential estates and apartment developments designed for Nigeria's growing professional class and expatriate communities.</p>
            </div>

            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 200ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Retail & Mixed-Use</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Retail centres, mixed-use complexes, and landmark integrated developments that anchor urban districts.</p>
            </div>

            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 300ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Hospitality</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Luxury hotels, destination resorts, and branded serviced residences — creating world-class hospitality experiences rooted in African culture.</p>
            </div>

            <div class="bg-white p-8 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 400ms;">
                <h3 class="text-xl font-bold text-navy mb-4">Rental Portfolio</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">A long-term income-generating portfolio of commercial and residential rental assets.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Approach -->
<section class="bg-charcoal text-white section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="lg:w-1/3 fade-in-up">
                <h2 class="text-h1 mb-6 text-gold-accent" style="font-family: 'Playfair Display', serif;">Our Approach.</h2>
                <div class="w-16 h-px bg-gold-rule"></div>
            </div>
            <div class="lg:w-2/3 fade-in-up" style="transition-delay: 100ms;">
                <p class="text-lg leading-relaxed text-neutral-warm/80 font-light mb-10">
                    SWAD Developments approaches real estate as an act of city-building, not merely property development. Every project we undertake is designed to contribute to the urban fabric of its location — raising the standard of what African cities expect from their buildings, their public spaces, and their communities. We build assets intended to be landmarks for generations, not developments optimised for quick exit.
                </p>
                
                <a href="https://www.swaddevelopments.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center text-navy bg-gold-accent px-8 py-4 font-semibold uppercase tracking-widest text-sm hover:bg-white transition-colors group">
                    Visit Website
                    <svg class="w-4 h-4 ml-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002-2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
