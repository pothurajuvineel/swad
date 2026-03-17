<?php
require_once __DIR__ . '/includes/db.php';
$page_title = 'Careers';
$meta_description = 'SWAD Holdings is building the institutions that will define Africa\'s next century. We are looking for the talent to build them.';
include 'includes/header.php';

// Fetch active job postings
$stmt = $pdo->prepare("SELECT * FROM job_postings WHERE status = 'Active' ORDER BY created_at DESC");
$stmt->execute();
$active_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-charcoal text-white overflow-hidden min-h-[50vh]">
    <div class="absolute inset-0 z-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2670&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-t from-charcoal via-charcoal/80 to-transparent"></div>
    
    <div class="relative z-10 max-w-content mx-auto px-6 text-center fade-in-up">
        <span class="text-label text-gold-accent block mb-6">CAREERS</span>
        <h1 class="text-hero mb-6 text-white max-w-5xl mx-auto leading-tight">Build the Institutions of <br/> <span class="text-gold-accent text-5xl md:text-7xl">Africa's Next Century.</span></h1>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-8"></div>
        <p class="text-xl md:text-2xl text-neutral-warm/90 max-w-3xl mx-auto font-light leading-relaxed">
            SWAD Holdings requires exceptional talent to operate at the highest global standards. We are assembling a team capable of executing a continental vision.
        </p>
    </div>
</section>

<!-- Culture Section -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16">
            <div class="lg:w-1/2 fade-in-up">
                <h2 class="text-3xl md:text-4xl font-serif text-navy mb-8" style="font-family: 'Playfair Display', serif;">The SWAD Culture.</h2>
                <div class="w-16 h-px bg-gold-rule mb-8"></div>
                <p class="text-lg leading-relaxed text-neutral-600 font-light mb-6">
                    Our culture is uncompromising. We demand intellectual rigour, operational discipline, and unimpeachable integrity. In return, we offer the opportunity to do work of profound scope and consequence.
                </p>
                <p class="text-lg leading-relaxed text-neutral-600 font-light mb-6">
                    Whether deploying capital in our private equity arm, engineering fibre networks for our telecoms subsidiary, or structuring governance across the holding company, you are expected to operate as an owner.
                </p>
            </div>
            
            <div class="lg:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Values -->
                <div class="bg-white p-6 shadow-sm border-l-2 border-gold-accent fade-in-up" style="transition-delay: 100ms;">
                    <h3 class="font-bold text-navy mb-2">Excellence as Baseline</h3>
                    <p class="text-sm text-neutral-600 leading-relaxed font-light">Global standards are not an aspiration; they are the minimum entry requirement for everything we do.</p>
                </div>
                <div class="bg-white p-6 shadow-sm border-l-2 border-gold-accent fade-in-up" style="transition-delay: 200ms;">
                    <h3 class="font-bold text-navy mb-2">Meritocratic Progression</h3>
                    <p class="text-sm text-neutral-600 leading-relaxed font-light">Advancement is based entirely on demonstrated competence, execution, and adherence to our values.</p>
                </div>
                <div class="bg-white p-6 shadow-sm border-l-2 border-gold-accent fade-in-up" style="transition-delay: 300ms;">
                    <h3 class="font-bold text-navy mb-2">Cross-Sector Exposure</h3>
                    <p class="text-sm text-neutral-600 leading-relaxed font-light">A career at SWAD offers unparalleled visibility across ten fundamental sectors of the African economy.</p>
                </div>
                <div class="bg-white p-6 shadow-sm border-l-2 border-gold-accent fade-in-up" style="transition-delay: 400ms;">
                    <h3 class="font-bold text-navy mb-2">Long-Horizon Thinking</h3>
                    <p class="text-sm text-neutral-600 leading-relaxed font-light">We value individuals who can balance immediate operational demands with generational strategic objectives.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Application Process -->
<section class="bg-white text-navy section-padding">
    <div class="max-w-content mx-auto px-6 text-center text-navy fade-in-up">
        <h2 class="text-3xl font-serif mb-6" style="font-family: 'Playfair Display', serif;">Join The Group</h2>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-10"></div>
        
        <div class="max-w-2xl mx-auto mb-16">
            <p class="text-lg leading-relaxed text-neutral-600 font-light">
                We are continually seeking exceptional professionals across finance, engineering, law, operations, and technology for both the holding company and our ten operating subsidiaries. 
            </p>
        </div>

        <!-- Current Opportunities -->
        <div class="max-w-4xl mx-auto mb-20 text-left fade-in-up" style="transition-delay: 100ms;">
            <h3 class="text-2xl font-serif text-navy mb-8 border-b border-gray-200 pb-4">Current Opportunities</h3>
            
            <div class="space-y-4">
                <?php if (count($active_jobs) > 0): ?>
                    <?php foreach ($active_jobs as $job): ?>
                    <!-- Dynamic Job Card -->
                    <div class="bg-neutral-50 hover:bg-white p-6 border border-neutral-200 hover:border-gold-accent hover:shadow-md transition-all group flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <h4 class="text-lg font-bold text-navy mb-1 group-hover:text-gold-accent transition-colors"><?php echo htmlspecialchars($job['title']); ?></h4>
                            <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-neutral-500 uppercase tracking-widest mt-3">
                                <span class="text-gold-accent bg-gold-accent/10 px-2 py-1 rounded-sm"><?php echo htmlspecialchars($job['subsidiary']); ?></span>
                                <span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> <?php echo htmlspecialchars($job['location']); ?></span>
                                <span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> <?php echo htmlspecialchars($job['employment_type']); ?></span>
                            </div>
                        </div>
                        <button type="button" data-job-id="<?php echo $job['id']; ?>" class="apply-now-btn shrink-0 inline-flex items-center justify-center bg-navy text-white px-6 py-3 text-xs font-bold uppercase tracking-widest hover:bg-gold-accent transition-colors whitespace-nowrap hidden sm:inline-flex">
                            Apply Now
                        </button>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bg-white p-8 border border-neutral-200 text-center">
                        <p class="text-neutral-500 font-light italic">There are currently no active job postings. Please check back later or submit your portfolio below.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-neutral-warm p-10 md:p-14 border border-neutral-200 shadow-sm max-w-3xl mx-auto text-left relative overflow-hidden fade-in-up"  style="transition-delay: 200ms;">
            <!-- Decorative corner -->
            <div class="absolute top-0 right-0 w-16 h-16 bg-gold-accent/10 flex items-start justify-end p-2 border-b border-l border-gold-accent/20 text-gold-accent font-serif italic text-sm">
                Apply
            </div>

            <h3 class="text-xl font-bold mb-4 font-serif text-navy">Submit Your Portfolio</h3>
            <p class="text-neutral-600 font-light leading-relaxed mb-6">
                To register your interest in joining SWAD Holdings Ltd or its subsidiaries, please submit a comprehensive CV and a cover letter detailing your specific sector expertise and value proposition.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-between bg-white p-6 border border-neutral-200">
                <div class="flex items-center text-navy font-semibold mb-4 sm:mb-0">
                    <svg class="w-5 h-5 text-gold-accent mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <a href="mailto:Info@swadonline.com" class="hover:text-gold-accent transition-colors break-all">Info@swadonline.com</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Application Modal -->
<div id="application-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 py-6">
    <div class="bg-white max-w-md w-full rounded shadow-lg overflow-hidden">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">Apply for this role</h3>
        </div>
        <form id="application-form" enctype="multipart/form-data" class="p-6">
            <input type="hidden" name="job_id" id="modal-job-id" value="">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Full name</label>
                <input type="text" name="full_name" id="full_name" placeholder="Your name" required class="mt-1 block w-full border-gray-300 rounded-md p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">WhatsApp number</label>
                <input type="text" name="whatsapp" id="whatsapp" placeholder="Your WhatsApp number" required class="mt-1 block w-full border-gray-300 rounded-md p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Resume (PDF/DOC/DOCX, max 3MB)</label>
                <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" required class="mt-1 block w-full">
            </div>
            <div id="application-feedback" class="text-sm text-red-600 mb-3 hidden"></div>
            <div class="flex items-center justify-between">
                <button type="button" id="application-cancel" class="px-4 py-2 bg-gray-100 rounded">Cancel</button>
                <button type="submit" id="application-submit" class="px-4 py-2 bg-gold-accent text-white rounded">Submit Application</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const applyBtns = document.querySelectorAll('.apply-now-btn');
    const modal = document.getElementById('application-modal');
    const modalJobId = document.getElementById('modal-job-id');
    const form = document.getElementById('application-form');
    const feedback = document.getElementById('application-feedback');
    const maxBytes = 3 * 1024 * 1024; // 3MB

    applyBtns.forEach(btn => btn.addEventListener('click', function () {
        const id = this.getAttribute('data-job-id');
        modalJobId.value = id;
        feedback.classList.add('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }));

    document.getElementById('application-cancel').addEventListener('click', function () {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        feedback.classList.add('hidden');
        const fileInput = document.getElementById('resume');
        if (!fileInput.files || fileInput.files.length === 0) {
            feedback.textContent = 'Please attach your resume.';
            feedback.classList.remove('hidden');
            return;
        }
        const file = fileInput.files[0];
        if (file.size > maxBytes) {
            feedback.textContent = 'Resume must be 3MB or smaller.';
            feedback.classList.remove('hidden');
            return;
        }

        const submitBtn = document.getElementById('application-submit');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';

        const formData = new FormData(form);

        fetch('submit_application.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    feedback.classList.remove('hidden');
                    feedback.classList.remove('text-red-600');
                    feedback.classList.add('text-green-600');
                    feedback.textContent = data.message || 'Application submitted successfully.';
                    // Reset form after small delay then close
                    setTimeout(() => {
                        form.reset();
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Submit Application';
                        feedback.classList.remove('text-green-600');
                        feedback.classList.add('text-red-600');
                        feedback.classList.add('hidden');
                    }, 1400);
                } else {
                    feedback.textContent = data.message || 'Submission failed.';
                    feedback.classList.remove('hidden');
                }
            })
            .catch(err => {
                feedback.textContent = 'An error occurred. Please try again later.';
                feedback.classList.remove('hidden');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Application';
            });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
