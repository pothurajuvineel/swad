<?php
$base_url = '../';
$page_title = 'SWAD Integrated Logistics Ltd';
$meta_description = "Moving Africa's Commerce. Connecting Africa's Markets.";
include '../includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden min-h-[60vh]">
    <div class="absolute inset-0 z-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1586528116311-ad8ed7c83a00?q=80&w=2670&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-navy via-navy/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-content mx-auto px-6 w-full fade-in-up">
        <span class="text-label text-gold-accent block mb-6">SWAD INTEGRATED LOGISTICS LTD</span>
        <h1 class="text-hero mb-6 text-white max-w-4xl leading-tight">Moving Africa's Commerce. <br/> <span class="text-gold-accent">Connecting Africa's Markets.</span></h1>
        <div class="w-16 h-px bg-gold-rule mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl font-light leading-relaxed">
            SWAD Integrated Logistics Ltd provides the physical infrastructure and operational capability to move, store, and clear goods across Africa — from bonded terminals and cold-chain warehouses to multimodal transport networks and procurement services.
        </p>
    </div>
</section>

<!-- What We Do -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="fade-in-up mb-16 text-center">
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">Infrastructure & Services.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-charcoal p-8 gold-border-lift fade-in-up shadow-sm text-white hover:bg-navy transition-colors">
                <h3 class="text-xl font-bold mb-4 text-gold-accent">Procurement Services</h3>
                <p class="text-neutral-300 leading-relaxed text-sm">Institutional procurement brokerage and end-to-end supply chain management services for small and large buyers and importers.</p>
            </div>
            
            <div class="bg-charcoal p-8 gold-border-lift fade-in-up shadow-sm text-white hover:bg-navy transition-colors" style="transition-delay: 100ms;">
                <h3 class="text-xl font-bold mb-4 text-gold-accent">Warehousing & Distribution</h3>
                <p class="text-neutral-300 leading-relaxed text-sm">General cargo, cold-chain, hazardous chemical, and bulk grain warehousing and distribution facilities.</p>
            </div>

            <div class="bg-charcoal p-8 gold-border-lift fade-in-up shadow-sm text-white hover:bg-navy transition-colors" style="transition-delay: 200ms;">
                <h3 class="text-xl font-bold mb-4 text-gold-accent">Transportation</h3>
                <p class="text-neutral-300 leading-relaxed text-sm">Barge, railcar, road, feeder aviation, and last-mile delivery capabilities.</p>
            </div>

            <div class="bg-charcoal p-8 gold-border-lift fade-in-up shadow-sm text-white hover:bg-navy transition-colors" style="transition-delay: 300ms;">
                <h3 class="text-xl font-bold mb-4 text-gold-accent">Port Operations</h3>
                <p class="text-neutral-300 leading-relaxed text-sm">Seaport, inland container depot, and river port management and operational services.</p>
            </div>

            <div class="bg-charcoal p-8 gold-border-lift fade-in-up shadow-sm text-white hover:bg-navy transition-colors md:col-span-2 lg:col-span-2" style="transition-delay: 400ms;">
                <h3 class="text-xl font-bold mb-4 text-gold-accent">Bonded Terminals</h3>
                <p class="text-neutral-300 leading-relaxed text-sm lg:text-base">A network of bonded terminals across key African trade corridors — providing customs-bonded storage and clearance services adjacent to major ports and border crossings.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Approach & Contact -->
<section class="bg-white text-navy section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="lg:w-1/2 fade-in-up">
                <h2 class="text-h1 mb-6 text-navy" style="font-family: 'Playfair Display', serif;">Our Approach.</h2>
                <div class="w-16 h-px bg-gold-rule mb-8"></div>
                <p class="text-lg leading-relaxed text-neutral-600 font-light mb-10">
                    Africa's trade infrastructure requires both physical investment and operational sophistication. SWAD Integrated Logistics is building a continent-scale logistics network that reduces the cost of trade, shortens supply chains, and gives African businesses access to the kind of logistics infrastructure that global companies take for granted. Every facility we build and every route we operate is a step toward an African market that moves as efficiently as any in the world.
                </p>
                
                <h3 class="text-xl font-serif text-navy mb-4 font-bold">Contact Enquiries</h3>
                <p class="text-neutral-600 mb-6">For partnership and business development enquiries:</p>
                <div class="p-6 bg-neutral-warm flex items-center border-l-4 border-gold-accent inline-flex">
                    <svg class="w-6 h-6 text-gold-accent mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:Info@swadonline.com" class="text-navy font-semibold hover:text-gold-accent transition-colors break-all">Info@swadonline.com</a>
                </div>
            </div>
            
            <div class="lg:w-1/2 w-full fade-in-up" style="transition-delay: 100ms;">
                 <img src="https://images.unsplash.com/photo-1501700493788-fa1a4fc9fe62?q=80&w=2608&auto=format&fit=crop" class="w-full h-auto object-cover shadow-2xl border-4 border-white" alt="Logistics Flow">
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
