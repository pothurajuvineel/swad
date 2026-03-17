<?php
$page_title = 'Group Structure';
$meta_description = 'The SWAD group is structured for permanence, clarity, and institutional governance. Each subsidiary operates with full independence while contributing to a singular, long-horizon group vision.';
include 'includes/header.php';
?>

<!-- 3.1 Page Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden">
    <div class="relative z-10 max-w-content mx-auto px-6 text-center fade-in-up">
        <h1 class="text-hero mb-6 text-white">One Holding Company.<br/>Ten Operating Subsidiaries.<br/><span class="text-gold-accent text-5xl md:text-7xl">Unlimited Ambition.</span></h1>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-8"></div>
        <p class="text-xl text-neutral-warm/90 max-w-3xl mx-auto font-light leading-relaxed">
            The SWAD group is structured for permanence, clarity, and institutional governance. Each subsidiary operates with full independence while contributing to a singular, long-horizon group vision.
        </p>
    </div>
</section>

<!-- 3.2 Structural Overview Diagram -->
<section class="bg-neutral-warm section-padding overflow-x-hidden">
    <div class="max-w-content mx-auto px-6">
        <div class="text-center mb-16 fade-in-up">
            <span class="text-label text-gold-accent block mb-4">GROUP ARCHITECTURE</span>
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">SWAD Holdings Ltd</h2>
        </div>

        <!-- Interactive Org Chart (CSS Grid/Flexbox approach for responsiveness) -->
        <div class="flex flex-col items-center fade-in-up">
            
            <!-- Apex Node -->
            <div class="bg-navy border-2 border-gold-accent p-8 text-center w-full max-w-2xl shadow-xl z-20 relative">
                <h3 class="text-2xl font-serif text-gold-accent font-bold mb-2">SWAD Holdings Ltd</h3>
                <p class="text-neutral-warm/80 text-sm mb-4 uppercase tracking-widest">Cayman Islands | HQ: Lagos, Nigeria</p>
                <div class="w-12 h-px bg-gold-rule/50 mx-auto mb-4"></div>
                <p class="text-white">Founder & Executive Chairman: <br/><span class="font-semibold text-lg">Onyekachi Chinaecherem Ezinwoke</span></p>
            </div>

            <!-- Vertical Stem -->
            <div class="w-px h-16 bg-gold-rule/50 relative z-10"></div>

            <!-- Horizontal Branch (Desktop) / Hidden Mobile -->
            <div class="hidden md:block w-full max-w-6xl h-px bg-gold-rule/50 relative z-10">
                <!-- Dropdown ticks -->
                <div class="absolute left-0 w-px h-8 bg-gold-rule/50 top-0"></div>
                <!-- Calculate positions for 10 items... roughly every 11.11% -->
                <div class="absolute left-[11.11%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[22.22%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[33.33%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[44.44%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[55.55%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[66.66%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[77.77%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute left-[88.88%] w-px h-8 bg-gold-rule/50 top-0"></div>
                <div class="absolute right-0 w-px h-8 bg-gold-rule/50 top-0"></div>
            </div>

            <!-- 10 Subsidiary Nodes Grid -->
            <!-- Mobile: Stacked with connecting lines. Desktop: 5x2 or horizontal span. Let's use a wrapping flex approach for better visual flow without extreme crowding. -->
            
            <div class="flex flex-wrap justify-center gap-4 md:gap-y-12 md:gap-x-4 max-w-7xl mx-auto pt-0 md:pt-8 relative z-20">
                <?php
                $subs = [
                    'SWAD Digital Solutions Ltd' => 'digital.php',
                    'SWAD Energy Ltd' => 'energy.php',
                    'SWAD Integrated Logistics Ltd' => 'logistics.php',
                    'SWAD Developments Ltd' => 'developments.php',
                    'SWAD Financial Services Ltd' => 'financial-services.php',
                    'SWAD InfraTel Ltd' => 'infratel.php',
                    'SWAD Agro International Ltd' => 'agro.php',
                    'SWAD Global Resources Ltd' => 'global-resources.php',
                    'SWAD Capital Ltd' => 'capital.php',
                    'SWAD Enterprises Ltd' => 'enterprises.php',
                ];

                foreach($subs as $name => $link) {
                    echo '
                    <a href="' . $base_url . 'subsidiaries/' . $link . '" class="w-full md:w-64 bg-charcoal border border-gold-rule/30 hover:border-gold-accent p-6 text-center transform hover:-translate-y-2 transition-all duration-300 shadow-md hover:shadow-[0_10px_30px_rgba(184,151,42,0.15)] group flex flex-col items-center relative">
                        <!-- Mobile connector line -->
                        <div class="md:hidden absolute -top-4 left-1/2 w-px h-4 bg-gold-rule/50"></div>
                        <h4 class="text-white font-medium text-sm md:text-base leading-tight group-hover:text-gold-accent transition-colors">'.$name.'</h4>
                    </a>';
                }
                ?>
            </div>
            
        </div>
    </div>
</section>

<!-- 3.3 Group Governance Philosophy & 3.4 SCIO -->
<section class="bg-navy text-white section-padding">
    <div class="max-w-content mx-auto px-6">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            <!-- Governance Philosophy -->
            <div class="fade-in-up">
                <span class="text-label text-gold-accent block mb-4">GOVERNANCE PHILOSOPHY</span>
                <h2 class="text-3xl md:text-4xl font-serif mb-8 text-white leading-snug">Governed Like a Public Company. Owned Like a Family Business.</h2>
                <div class="w-12 h-px bg-gold-rule mb-8"></div>
                
                <div class="space-y-6 text-neutral-warm/80 text-lg leading-relaxed font-light">
                    <p>
                        Each SWAD subsidiary is governed by an independent board of directors, led by a professionally appointed Chief Executive Officer, and audited annually by internationally reputable firms. Financial discipline is non-negotiable. Governance independence is structural, not aspirational.
                    </p>
                    <p>
                        The group's apex governance is exercised by the Executive Chairman through the Holding Company, supported by the SWAD Corporate Intelligence Office — a group-level function responsible for intelligence, risk management, and security across all subsidiaries and jurisdictions.
                    </p>
                </div>
            </div>

            <!-- SCIO -->
            <div class="bg-charcoal p-10 md:p-14 border-l-4 border-gold-accent fade-in-up" style="transition-delay: 100ms;">
                <h3 class="text-2xl font-serif text-gold-accent mb-6">SWAD Corporate Intelligence Office (SCIO)</h3>
                <p class="text-neutral-warm/90 leading-relaxed">
                    The SWAD Corporate Intelligence Office (SCIO) is the group's internal intelligence, risk, and security function. It provides a consistent layer of group-wide oversight that protects the interests, assets, and reputation of SWAD Holdings and all its subsidiaries across every jurisdiction in which the group operates.
                </p>
            </div>

        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
