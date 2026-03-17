<?php
$base_url = '../';
$page_title = 'SWAD InfraTel Ltd';
$meta_description = "The Backbone of Africa's Connected Future.";
include '../includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden min-h-[60vh]">
    <div class="absolute inset-0 z-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=2670&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-navy via-navy/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-content mx-auto px-6 w-full fade-in-up">
        <span class="text-label text-gold-accent block mb-6">SWAD INFRATEL LTD</span>
        <h1 class="text-hero mb-6 text-white max-w-4xl leading-tight">The Backbone of Africa's <br/> <span class="text-gold-accent">Connected Future.</span></h1>
        <div class="w-16 h-px bg-gold-rule mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl font-light leading-relaxed">
            SWAD InfraTel Ltd builds and operates the telecommunications and digital infrastructure that keeps Africa connected — from passive tower assets and fibre networks to active mobile network operations and data centre facilities.
        </p>
    </div>
</section>

<!-- What We Do -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="fade-in-up mb-16 text-center">
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">Network & Infrastructure.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 gold-border-lift fade-in-up shadow-sm">
                <h3 class="text-lg font-bold text-navy mb-3">Tower Infrastructure</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Cell towers, rooftop installations, distributed antenna systems (DAS), and small cell networks serving mobile operators across Africa.</p>
            </div>
            
            <div class="bg-white p-6 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 50ms;">
                <h3 class="text-lg font-bold text-navy mb-3">Fibre Optic Networks</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Metropolitan, long-haul, cross-border, and wholesale fibre optic connectivity infrastructure.</p>
            </div>

            <div class="bg-white p-6 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 100ms;">
                <h3 class="text-lg font-bold text-navy mb-3">Data Centres</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Carrier-neutral, hyperscale-ready, and edge data centre development and operation across key African cities.</p>
            </div>

            <div class="bg-white p-6 gold-border-lift fade-in-up shadow-sm" style="transition-delay: 150ms;">
                <h3 class="text-lg font-bold text-navy mb-3">Telecommunications</h3>
                <p class="text-neutral-600 leading-relaxed text-sm">Mobile network operations (MNO), MVNO services, eSIM, virtual number infrastructure, and broadband ISP services.</p>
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
                    Connectivity is not a luxury. It is the precondition for everything else Africa wants to build — its digital economy, its financial inclusion, its educational systems, its healthcare infrastructure. SWAD InfraTel exists to close the connectivity gap with the same long-horizon commitment that characterises everything the SWAD group builds. We are not building for today's bandwidth demand — we are building for the demand that Africa's growth will generate over the next thirty years.
                </p>
            </div>
            
            <div class="lg:w-1/2 bg-navy p-10 md:p-14 border border-gold-accent/30 fade-in-up" style="transition-delay: 100ms;">
                <h3 class="text-2xl font-serif text-white mb-4">Contact Enquiries</h3>
                <p class="text-neutral-warm/80 mb-6">For partnership and business development enquiries regarding our telecommunications infrastructure:</p>
                <div class="bg-charcoal/50 p-6 flex items-center mb-0 border-l-4 border-gold-accent bg-neutral-900 border border-neutral-800">
                    <svg class="w-6 h-6 text-gold-accent mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:Info@swadonline.com" class="text-white font-semibold hover:text-gold-accent transition-colors break-all">Info@swadonline.com</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
