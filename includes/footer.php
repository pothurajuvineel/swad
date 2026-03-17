</main>

<!-- Global Footer -->
<footer class="bg-navy text-white pt-20 pb-8 mt-auto">
    <div class="max-w-content mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">
            
            <!-- Column 1: Brand Block -->
            <div class="space-y-6">
                <a href="<?php echo $base_url; ?>index.php" class="block mb-4 flex items-center" aria-label="SWAD Holdings">
                    <img src="<?php echo $base_url; ?>images/logo.webp" alt="SWAD Holdings logo" class="h-12 w-auto">
                </a>
                <p class="text-neutral-warm/80 text-sm max-w-sm leading-relaxed">
                    © 2026 SWAD Holdings Ltd. All rights reserved.
                </p>
            </div>

            <!-- Column 2: Site Links -->
            <div>
                <h4 class="text-white font-sans font-semibold mb-6 flex items-center">
                    <span class="w-8 h-px bg-gold-accent mr-4"></span> Navigation
                </h4>
                <ul class="space-y-3 text-sm text-neutral-warm/70">
                    <li><a href="<?php echo $base_url; ?>about.php" class="hover:text-gold-accent transition-colors">About SWAD</a></li>
                    <li><a href="<?php echo $base_url; ?>subsidiaries.php" class="hover:text-gold-accent transition-colors">Our Subsidiaries</a></li>
                    <li><a href="<?php echo $base_url; ?>strategy.php" class="hover:text-gold-accent transition-colors">Strategy</a></li>
                    <li><a href="<?php echo $base_url; ?>governance.php" class="hover:text-gold-accent transition-colors">Governance</a></li>
                    <li><a href="<?php echo $base_url; ?>foundation.php" class="hover:text-gold-accent transition-colors">SWAD Foundation</a></li>
                    <li><a href="<?php echo $base_url; ?>newsroom.php" class="hover:text-gold-accent transition-colors">Newsroom</a></li>
                    <li><a href="<?php echo $base_url; ?>careers.php" class="hover:text-gold-accent transition-colors">Careers</a></li>
                </ul>
            </div>

            <!-- Column 3: Legal & Contact -->
            <div>
                <h4 class="text-white font-sans font-semibold mb-6 flex items-center">
                    <span class="w-8 h-px bg-gold-accent mr-4"></span> Contact
                </h4>
                <ul class="space-y-3 text-sm text-neutral-warm/70 mb-8">
                    <li>Group Headquarters: 29/31 Awolowo Rd, Ikoyi, Eti Osa 101233, Lagos, Nigeria</li>
                    <li>London: 40 Bank Street, Canary Wharf, London, UK</li>
                    <li>New York: 447 Broadway, 7th floor, New York City, NY, United States</li>
                    <li>Dubai: Standard Chartered Tower, Al Safa Street, Burj Khalifa District, Downtown, Dubai 00000, United Arab Emirates</li>
                    <li class="pt-2"><a href="mailto:Info@swadonline.com" class="text-white font-medium hover:text-gold-accent transition-colors">Info@swadonline.com</a> &nbsp;|&nbsp; <a href="tel:+2347071915543" class="text-white font-medium hover:text-gold-accent transition-colors">+234 707 191 5543</a></li>
                    <li><a href="https://swadonline.com" class="text-white font-medium hover:text-gold-accent transition-colors">swadonline.com</a></li>
                    <li class="pt-2"><a href="<?php echo $base_url; ?>contact.php" class="text-white font-medium hover:text-gold-accent transition-colors underline decoration-gold-accent/50 underline-offset-4">Get in Touch</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <!-- <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-neutral-warm/70 space-y-4 md:space-y-0">
            <p>SWAD Holdings Ltd is a global investment and operating group. Headquarters: Lagos, Nigeria. All rights reserved.</p>
            <div class="flex space-x-6">
                <span>Registered: Cayman Islands</span>
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Legal Notice</a>
            </div>
        </div> -->
    </div>
</footer>

<!-- Interactivity Scripts -->
<script>
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isClosed = mobileMenu.classList.contains('opacity-0');
            if (isClosed) {
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                mobileMenu.classList.add('opacity-100', 'pointer-events-auto');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            } else {
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                document.body.style.overflow = '';
            }
        });
    }

    // Sticky Nav Scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
    });

    // Intersection Observer for fade-in animations
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in-up').forEach(element => {
        observer.observe(element);
    });
</script>

</body>
</html>
