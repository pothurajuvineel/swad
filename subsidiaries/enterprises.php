<?php
$base_url = '../';
$page_title = 'SWAD Enterprises Ltd';
$meta_description = "The Infrastructure of Governance. The Systems of Civilisation.";
include '../includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden min-h-[60vh]">
    <div class="absolute inset-0 z-0 opacity-15 bg-[url('https://images.unsplash.com/photo-1545624795-c2cf925c4ef6?q=80&w=2574&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-navy via-navy/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-content mx-auto px-6 w-full fade-in-up">
        <span class="text-label text-gold-accent block mb-6">SWAD ENTERPRISES LTD</span>
        <h1 class="text-hero mb-6 text-white max-w-4xl leading-tight">The Infrastructure of Governance. <br/> <span class="text-gold-accent">The Systems of Civilisation.</span></h1>
        <div class="w-16 h-px bg-gold-rule mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl font-light leading-relaxed">
            SWAD Enterprises Ltd is the group's infrastructure concessions subsidiary, developing and operating the public infrastructure on which modern cities, economies, and societies depend.
        </p>
    </div>
</section>

<!-- What We Do -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="fade-in-up mb-16 text-center">
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">Concessions & Projects.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 border-t-4 border-navy hover:border-gold-accent transition-colors fade-in-up shadow-sm group">
                <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors">Airport Development & Management</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Commercial, cargo, and private airport development, management, and concession operations.</p>
            </div>
            
            <div class="bg-white p-8 border-t-4 border-navy hover:border-gold-accent transition-colors fade-in-up shadow-sm group" style="transition-delay: 100ms;">
                <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors">Tolling Infrastructure</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Road, bridge, and railway tolling design, build, and operation under PPP and concession frameworks.</p>
            </div>

            <div class="bg-white p-8 border-t-4 border-navy hover:border-gold-accent transition-colors fade-in-up shadow-sm group" style="transition-delay: 200ms;">
                <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors">Municipal Waste Management</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">City-scale waste collection, processing, and recycling services for municipal and commercial clients.</p>
            </div>

            <div class="bg-white p-8 border-t-4 border-navy hover:border-gold-accent transition-colors fade-in-up shadow-sm group" style="transition-delay: 300ms;">
                <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors">Municipal Water Systems</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Water treatment, distribution, and sanitation infrastructure development and operation.</p>
            </div>

            <div class="bg-white p-8 border-t-4 border-navy hover:border-gold-accent transition-colors fade-in-up shadow-sm group lg:col-span-2" style="transition-delay: 400ms;">
                <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors">Integrated Urban City Zones</h3>
                <p class="text-neutral-600 leading-relaxed text-sm lg:text-base">Master-planned urban development zones and city-within-city projects combining commercial, residential, industrial, and civic infrastructure.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Approach & Contact -->
<section class="bg-charcoal text-white section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="lg:w-1/2 fade-in-up">
                <h2 class="text-h1 mb-6 text-gold-accent" style="font-family: 'Playfair Display', serif;">Our Approach.</h2>
                <div class="w-16 h-px bg-gold-rule mb-8"></div>
                <p class="text-lg leading-relaxed text-neutral-warm/80 font-light mb-10">
                    The gap between what African cities need and what currently exists is one of the defining challenges of our time — and one of the most significant long-term investment opportunities on the continent. SWAD Enterprises is building the concession, partnership, and operational infrastructure to fill that gap — working alongside governments, development finance institutions, and private co-investors to develop the airports, roads, water systems, and urban zones that African populations deserve and African economies require.
                </p>
            </div>
            
            <div class="lg:w-1/2 bg-navy p-10 md:p-14 border border-gold-accent/30 fade-in-up" style="transition-delay: 100ms;">
                <h3 class="text-2xl font-serif text-white mb-4">Contact Enquiries</h3>
                <p class="text-neutral-warm/80 mb-6">For government and institutional partnership enquiries:</p>
                <div class="bg-charcoal/50 p-6 flex items-center mb-0 border-l-4 border-gold-accent bg-neutral-900 border border-neutral-800">
                    <svg class="w-6 h-6 text-gold-accent mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:Info@swadonline.com" class="text-white font-semibold hover:text-gold-accent transition-colors break-all">Info@swadonline.com</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
