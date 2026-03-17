<?php
$page_title = 'Our Subsidiaries';
$meta_description = 'Each SWAD subsidiary is an independently governed operating company united by a singular long-horizon vision.';
include 'includes/header.php';
?>

<!-- 5.1 Page Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden">
    <div class="relative z-10 max-w-content mx-auto px-6 text-center fade-in-up">
        <h1 class="text-hero mb-6 text-white">Ten Companies.<br/>One Group.<br/><span class="text-gold-accent text-5xl md:text-7xl">Built to Endure.</span></h1>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-8"></div>
        <p class="text-xl text-neutral-warm/90 max-w-3xl mx-auto font-light leading-relaxed">
            Each SWAD subsidiary is an independently governed operating company — with its own board, management, and balance sheet — united by common ownership, shared governance standards, and a singular long-horizon vision.
        </p>
    </div>
</section>

<!-- 5.2 Subsidiary Listing Grid -->
<section class="bg-charcoal section-padding">
    <div class="max-w-content mx-auto px-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-8 lg:gap-12">

            <?php
            $subsidiaries = [
                ['name' => 'SWAD Digital Solutions Ltd', 'sector' => 'Technology & Cloud Infrastructure', 'desc' => "Building Africa's digital backbone: cloud compute, enterprise AI, consumer platforms, and IT hardware.", 'url' => 'subsidiaries/digital.php'],
                ['name' => 'SWAD Energy Ltd', 'sector' => 'Energy', 'desc' => 'Integrated energy operations spanning E&P, gas processing, power generation, petroleum product trading, fuel retail, and off-grid distributed energy.', 'url' => 'subsidiaries/energy.php'],
                ['name' => 'SWAD Integrated Logistics Ltd', 'sector' => 'Logistics & Supply Chain', 'desc' => 'Bonded terminals, cold-chain warehousing, multimodal transport, and procurement services across Africa.', 'url' => 'subsidiaries/logistics.php'],
                ['name' => 'SWAD Developments Ltd', 'sector' => 'Real Estate & Hospitality', 'desc' => 'Commercial, residential, mixed-use developments and premium hospitality assets.', 'url' => 'subsidiaries/developments.php'],
                ['name' => 'SWAD Financial Services Ltd', 'sector' => 'Financial Services', 'desc' => 'Payments, digital banking, asset management, structured credit, insurance, and crypto OTC.', 'url' => 'subsidiaries/financial-services.php'],
                ['name' => 'SWAD InfraTel Ltd', 'sector' => 'Telecommunications & Infrastructure', 'desc' => 'Cell towers, fibre optic networks, data centres, and mobile network operations.', 'url' => 'subsidiaries/infratel.php'],
                ['name' => 'SWAD Agro International Ltd', 'sector' => 'Agriculture & Food', 'desc' => 'Frozen protein, food processing, farming, and global soft commodity trading.', 'url' => 'subsidiaries/agro.php'],
                ['name' => 'SWAD Global Resources Ltd', 'sector' => 'Mining & Metals', 'desc' => 'Gold, lithium, cobalt, copper, coal, and nickel: exploration, extraction, processing, and trading.', 'url' => 'subsidiaries/global-resources.php'],
                ['name' => 'SWAD Capital Ltd', 'sector' => 'Investment', 'desc' => 'Equity investments, venture capital, strategic stakes, and fund-of-funds across private and public markets.', 'url' => 'subsidiaries/capital.php'],
                ['name' => 'SWAD Enterprises Ltd', 'sector' => 'Infrastructure Concessions', 'desc' => 'Airports, tolling, waste management, water systems, and integrated urban city zones.', 'url' => 'subsidiaries/enterprises.php']
            ];

            foreach ($subsidiaries as $index => $sub) {
                echo '
                <a href="'.$base_url.$sub['url'].'" class="group fade-in-up block h-full" style="transition-delay: '.($index%2 * 100).'ms;">
                    <div class="bg-white p-10 h-full flex flex-col justify-between gold-border-lift shadow-lg hover:-translate-y-2 transition-transform duration-300 relative overflow-hidden">
                        
                        <!-- BG accent graphic -->
                        <div class="absolute -bottom-10 -right-10 text-neutral-100 opacity-20 transform rotate-12 transition-transform duration-500 group-hover:rotate-0 scale-150 group-hover:scale-110">
                            <!-- large faint S -->
                            <span class="font-serif text-[200px] leading-none text-gold-accent opacity-10">S</span>
                        </div>

                        <div class="relative z-10">
                            <span class="text-label text-gold-accent block mb-4">'.$sub['sector'].'</span>
                            <h2 class="text-3xl font-bold text-navy mb-4 group-hover:text-gold-accent transition-colors" style="font-family: \'Playfair Display\', serif;">'.$sub['name'].'</h2>
                            <p class="text-neutral-600 text-base leading-relaxed mb-8">
                                '.$sub['desc'].'
                            </p>
                        </div>
                        
                        <div class="relative z-10 flex items-center text-gold-accent font-semibold uppercase tracking-widest text-sm group-hover:translate-x-3 transition-transform duration-300">
                            View Subsidiary <span class="ml-2">→</span>
                        </div>
                    </div>
                </a>
                ';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
