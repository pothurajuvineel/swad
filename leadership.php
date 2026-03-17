<?php
$page_title = 'Leadership';
$meta_description = 'The SWAD group is led by its founder and a team of senior executives who set the direction of the group and uphold the governance standards.';
include 'includes/header.php';
?>

<!-- 4.1 Page Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-charcoal text-white overflow-hidden">
    <div class="relative z-10 max-w-content mx-auto px-6 text-center fade-in-up">
        <h1 class="text-hero mb-6">Led by vision.<br/>Governed by discipline.<br/><span class="text-gold-accent">Built to outlast.</span></h1>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-8"></div>
        <p class="text-xl text-neutral-warm/90 max-w-3xl mx-auto font-light leading-relaxed">
            The SWAD group is led by its founder and a team of senior executives who set the direction of the group and uphold the governance standards that underpin everything SWAD builds.
        </p>
    </div>
</section>

<!-- 4.2 Founder & Executive Chairman -->
<section class="bg-navy section-padding text-white">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            
            <!-- Portrait -->
            <div class="lg:w-[40%] fade-in-up w-full max-w-md mx-auto">
                <div class="aspect-[3/4] bg-charcoal relative overflow-hidden ring-1 ring-gold-accent/30 shadow-2xl">
                    <!-- Placeholder for Portrait Image -->
                    <div class="absolute inset-0 flex items-center justify-center text-neutral-500 font-serif italic text-lg">
                        Founder Portrait
                    </div>
                    <!-- Assuming an image will go here -->
                    <img src="images/marshall-portrait.jpg" alt="Onyekachi Chinaecherem Ezinwoke" class="absolute inset-0 w-full h-full object-cover object-top opacity-0 transition-opacity duration-500" onload="this.classList.remove('opacity-0'); this.previousElementSibling.remove();" onerror="this.style.display='none'">
                </div>
            </div>

            <!-- Bio -->
            <div class="lg:w-[60%] fade-in-up" style="transition-delay: 100ms;">
                <h2 class="text-3xl md:text-5xl font-serif mb-2" style="font-family: 'Playfair Display', serif;">Onyekachi Chinaecherem Ezinwoke</h2>
                <div class="text-gold-accent text-sm md:text-base tracking-widest uppercase font-semibold mb-8">
                    Founder, CEO & Executive Chairman — SWAD Holdings Ltd
                </div>

                <div class="space-y-6 text-neutral-warm/80 text-lg leading-relaxed font-light">
                    <p>
                        Onyekachi Chinaecherem Ezinwoke — known across the group as Marshall — is the founder, CEO, and Executive Chairman of SWAD Holdings Ltd. He established the group with the conviction that Africa's next generation of world-class institutions would be built by Africans, governed by Africans, and designed to last beyond any single generation.
                    </p>
                    <p>
                        Under his leadership, SWAD has been built into a diversified operating and investment group with ten wholly owned subsidiaries spanning digital infrastructure, energy, financial services, logistics, real estate, telecommunications, agriculture, mining, and investment — with offices in Lagos, London, Dubai, and New York.
                    </p>
                    <p>
                        Marshall holds a Bachelor of Arts in History and International Studies from Imo State University. He brings a rare combination of long-horizon strategic thinking, deep commercial instinct, and an Africa-anchored global perspective to the leadership of the group. As Executive Chairman, he sets the group's long-term strategic direction and serves as its principal interface with governments, institutions, and strategic partners worldwide.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 4.3 Group Executive Team -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        
        <div class="text-center mb-16 fade-in-up">
            <h2 class="text-h1 text-navy" style="font-family: 'Playfair Display', serif;">Group Executive Team.</h2>
            <div class="w-16 h-px bg-gold-rule mx-auto mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">

            <?php
            $execs = [
                [
                    'name' => 'James Okonkwo', 'title' => 'Group Chief Operating Officer', 'loc' => 'Lagos, Nigeria', 'file' => 'james-portrait.jpg',
                    'bio' => 'James Okonkwo serves as Group Chief Operating Officer of SWAD Holdings Ltd, responsible for the day-to-day coordination and operational management of the group\'s ten subsidiaries. He brings over two decades of experience in multinational corporate management across Sub-Saharan Africa, having previously held senior executive roles at two of Nigeria\'s largest diversified conglomerates. He holds an MBA from the London Business School and a BSc in Economics from the University of Lagos.'
                ],
                [
                    'name' => 'Adaeze Nwachukwu', 'title' => 'Group Chief Financial Officer', 'loc' => 'Lagos, Nigeria', 'file' => 'adaeze-portrait.jpg',
                    'bio' => 'Adaeze Nwachukwu is Group Chief Financial Officer of SWAD Holdings Ltd, overseeing group-wide treasury, capital allocation, financial reporting, and audit relationships across all ten subsidiaries. She brings deep expertise in corporate finance and capital markets, having previously served as CFO of a major Nigerian conglomerate and as a senior investment banker at a leading pan-African financial institution. She is a Fellow of the Institute of Chartered Accountants of Nigeria and holds a master\'s degree in Finance from Imperial College London.'
                ],
                [
                    'name' => 'Chukwuemeka Eze', 'title' => 'Group General Counsel', 'loc' => 'Lagos, Nigeria', 'file' => 'eze-portrait.jpg',
                    'bio' => 'Chukwuemeka Eze is Group General Counsel of SWAD Holdings Ltd, leading all legal and compliance functions across the group\'s global jurisdictions including Nigeria, the Cayman Islands, the United Arab Emirates, the United Kingdom, and the United States. He brings over eighteen years of experience in corporate and commercial law, previously serving as a partner at a leading pan-African law firm and as General Counsel of a major Nigerian financial institution. He holds an LLM from Harvard Law School and was called to the Nigerian Bar with distinction.'
                ],
                [
                    'name' => 'Ngozi Adeyemi', 'title' => 'Group Chief People Officer', 'loc' => 'Lagos, Nigeria', 'file' => 'ngozi-portrait.jpg',
                    'bio' => 'Ngozi Adeyemi is Group Chief People Officer of SWAD Holdings Ltd, responsible for talent strategy, executive recruitment, and organisational culture across all ten subsidiaries. She has spent her career building high-performance leadership teams in complex, multi-sector organisations across Africa and the United Kingdom. Prior to joining SWAD, she served as Chief HR Officer at a leading Nigerian bank and as a senior talent partner at a global professional services firm. She holds a degree in Organisational Psychology from the University of Ibadan and an MSc in Human Resource Management from the University of Manchester.'
                ],
                [
                    'name' => 'Olumide Fashola', 'title' => 'Director — SCIO', 'loc' => 'Lagos, Nigeria', 'file' => 'olumide-portrait.jpg',
                    'bio' => 'Olumide Fashola is the Director of the SWAD Corporate Intelligence Office, the group\'s internal intelligence, risk, and security function. He brings an extensive background in strategic intelligence, enterprise risk, and executive protection, having served in senior roles across both the public and private sectors in Nigeria and internationally. His directorate covers geopolitical risk analysis, corporate intelligence, counterparty due diligence, reputational risk management, and group-wide security. He holds advanced qualifications in intelligence and risk management from institutions in Nigeria, the UK, and the USA.'
                ],
                [
                    'name' => 'Dr. Amara Osei', 'title' => 'Chief Executive Officer — SWAD Foundation', 'loc' => 'Lagos, Nigeria', 'file' => 'amara-portrait.jpg',
                    'bio' => 'Dr. Amara Osei is the Chief Executive Officer of the SWAD Foundation, the philanthropic arm of the SWAD group. She leads the Foundation\'s strategy, programmes, and partnerships across its six focus areas. Dr. Osei brings over twenty years of experience in international development, philanthropy, and social investment, having held leadership roles at major global foundations and United Nations agencies. She holds a Doctorate in Public Health from Johns Hopkins University and a Master\'s in Development Economics from Oxford University.'
                ]
            ];

            foreach ($execs as $index => $exec) {
                echo '
                <div class="bg-white fade-in-up flex flex-col h-full shadow-md group hover:shadow-xl transition-shadow duration-300" style="transition-delay: '. (($index % 3)*100) .'ms;">
                    <!-- Portrait (3:4 ratio) -->
                    <div class="aspect-[3/4] bg-neutral-200 relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center text-neutral-500 font-serif italic text-lg">Portrait</div>
                        <img src="images/'.$exec['file'].'" alt="'.$exec['name'].'" class="absolute inset-0 w-full h-full object-cover object-top opacity-0 transition-all duration-700 group-hover:scale-105" onload="this.classList.remove(\'opacity-0\'); this.previousElementSibling.remove();" onerror="this.style.display=\'none\'">
                    </div>
                    
                    <!-- Text Content -->
                    <div class="p-8 flex flex-col flex-grow relative pb-16">
                        <!-- Location Tag -->
                        <div class="absolute top-0 right-0 bg-gold-accent text-navy text-[10px] uppercase font-bold tracking-widest px-3 py-1 transform -translate-y-1/2">
                            '.$exec['loc'].'
                        </div>
                        
                        <h3 class="text-2xl font-bold text-navy mb-1" style="font-family: \'Playfair Display\', serif;">'.$exec['name'].'</h3>
                        <div class="text-gold-accent text-xs font-semibold uppercase tracking-widest mb-6 h-8">
                            '.$exec['title'].'
                        </div>
                        <p class="text-sm text-neutral-600 leading-relaxed font-light">
                            '.$exec['bio'].'
                        </p>
                    </div>
                </div>
                ';
            }
            ?>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
