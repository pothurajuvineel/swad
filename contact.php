<?php
require_once __DIR__ . '/includes/db.php';

$page_title = 'Contact SWAD Holdings';
$meta_description = 'Headquarters and global contact information for SWAD Holdings Ltd.';

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error_msg = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please provide a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success_msg = 'Thank you for your message. Our team will review your enquiry and respond shortly.';

            // Attempt to send notification email via Gmail SMTP using includes/mail.php
            require_once __DIR__ . '/includes/mail.php';
            list($smtp_user, $smtp_pass) = mail_get_smtp_credentials();
            if ($smtp_user && $smtp_pass) {
                $admin_email = 'Info@swadonline.com';
                $subject_line = 'Contact Form: ' . ($subject ?: 'New Enquiry');
                $html = "<h2>New contact form submission</h2>".
                        "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>".
                        "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>".
                        "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>".
                        "<p><strong>Message:</strong><br/>" . nl2br(htmlspecialchars($message)) . "</p>";

                $err = null;
                $sent = smtp_send_gmail($smtp_user, $smtp_pass, $admin_email, $subject_line, $html, 'Website Contact', $email, $err);
                if (!$sent) {
                    error_log('Contact email send failed: ' . ($err ?? 'unknown'));
                    $success_msg .= ' (Notification email failed to send - check SMTP settings.)';
                }
            } else {
                error_log('GMAIL SMTP credentials not configured in includes/mail.php or environment; contact form email not sent.');
            }
        } catch (PDOException $e) {
            // Check if table exists, if not we'll handle that on the admin side later.
            $error_msg = 'An error occurred while submitting your message. Please try again later or email us directly.';
            error_log("Contact form error: " . $e->getMessage());
        }
    }
}

include 'includes/header.php';
?>

<!-- Hero -->
<section class="relative pt-40 pb-32 flex items-center bg-navy text-white overflow-hidden">
    <div class="relative z-10 max-w-content mx-auto px-6 fade-in-up w-full text-center">
        <h1 class="text-hero mb-6 text-gold-accent">Contact Us.</h1>
        <div class="w-16 h-px bg-gold-rule mx-auto mb-8"></div>
        <p class="text-xl text-neutral-warm/90 max-w-2xl mx-auto font-light leading-relaxed">
            Reach out to our global headquarters or direct specific enquiries to the relevant corporate division.
        </p>
    </div>
</section>

<!-- Content -->
<section class="bg-neutral-warm section-padding">
    <div class="max-w-content mx-auto px-6">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Global HQ -->
            <div class="lg:col-span-5 fade-in-up">
                <div class="bg-charcoal text-white p-10 h-full shadow-lg border-t-4 border-gold-accent">
                    <h2 class="text-2xl font-serif text-gold-accent mb-6">Global Headquarters</h2>
                    
                    <div class="mb-8">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-2">Address (Headquarters)</h3>
                        <p class="text-neutral-100 font-light leading-relaxed text-lg">
                            29/31 Awolowo Rd, Ikoyi, Eti Osa 101233<br/>
                            Lagos, Nigeria
                        </p>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-2">Reception</h3>
                        <p class="text-neutral-100 font-light leading-relaxed text-lg">
                            <a href="tel:+2347071915543" class="text-neutral-100 hover:text-gold-accent">+234 707 191 5543</a>
                        </p>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-2">Email & Website</h3>
                        <p class="text-neutral-100 font-light leading-relaxed text-lg">
                            <a href="mailto:Info@swadonline.com" class="text-neutral-100 hover:text-gold-accent">Info@swadonline.com</a><br/>
                            <a href="https://swadonline.com" class="text-neutral-100 hover:text-gold-accent">swadonline.com</a>
                        </p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-neutral-400 mb-2">Regional Offices</h3>
                        <p class="text-neutral-100 font-light leading-relaxed text-lg">
                            London: 40 Bank Street, Canary Wharf, London, UK<br/>
                            New York: 447 Broadway, 7th floor, New York City, NY, United States<br/>
                            Dubai: Standard Chartered Tower, Al Safa Street, Burj Khalifa District, Downtown, Dubai 00000, United Arab Emirates
                        </p>
                    </div>
                </div>
            </div>

            <!-- Departmental Contacts -->
            <div class="lg:col-span-7 fade-in-up" style="transition-delay: 100ms;">
                <h2 class="text-3xl font-serif text-navy mb-8" style="font-family: 'Playfair Display', serif;">Direct Enquiries</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="bg-white p-6 shadow-sm border border-neutral-200 hover:border-gold-accent transition-colors group">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-navy mb-2">General Corporate</h3>
                        <a href="mailto:Info@swadonline.com" class="text-neutral-600 group-hover:text-gold-accent transition-colors font-light">Info@swadonline.com</a>
                    </div>

                    <div class="bg-white p-6 shadow-sm border border-neutral-200 hover:border-gold-accent transition-colors group">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-navy mb-2">Media & Press</h3>
                        <a href="mailto:Info@swadonline.com" class="text-neutral-600 group-hover:text-gold-accent transition-colors font-light">Info@swadonline.com</a>
                    </div>

                    <div class="bg-white p-6 shadow-sm border border-neutral-200 hover:border-gold-accent transition-colors group">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-navy mb-2">Investor Relations</h3>
                        <a href="mailto:Info@swadonline.com" class="text-neutral-600 group-hover:text-gold-accent transition-colors font-light">Info@swadonline.com</a>
                    </div>

                    <div class="bg-white p-6 shadow-sm border border-neutral-200 hover:border-gold-accent transition-colors group">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-navy mb-2">Careers & Talent</h3>
                        <a href="mailto:Info@swadonline.com" class="text-neutral-600 group-hover:text-gold-accent transition-colors font-light">Info@swadonline.com</a>
                    </div>

                    <div class="bg-white p-6 shadow-sm border border-neutral-200 hover:border-gold-accent transition-colors group">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-navy mb-2">SWAD Foundation</h3>
                        <a href="mailto:Info@swadonline.com" class="text-neutral-600 group-hover:text-gold-accent transition-colors font-light">Info@swadonline.com</a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Enquiry Form -->
        <div class="mt-20 max-w-3xl mx-auto fade-in-up" id="contact-form">
            <h2 class="text-3xl font-serif text-navy mb-8 text-center" style="font-family: 'Playfair Display', serif;">Send a Message</h2>
            
            <?php if ($success_msg): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-6 mb-8 text-green-800">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="font-medium"><?php echo htmlspecialchars($success_msg); ?></p>
                    </div>
                </div>
            <?php else: ?>

                <?php if ($error_msg): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-8 text-red-800">
                        <p class="font-medium"><?php echo htmlspecialchars($error_msg); ?></p>
                    </div>
                <?php endif; ?>

                <form class="space-y-6" action="contact.php#contact-form" method="POST">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-widest text-navy mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" class="w-full bg-white border border-neutral-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors" required>
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-widest text-navy mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" class="w-full bg-white border border-neutral-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors" required>
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="block text-xs font-bold uppercase tracking-widest text-navy mb-2">Subject</label>
                        <select id="subject" name="subject" class="w-full bg-white border border-neutral-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors">
                            <option value="">Select a subject...</option>
                            <option value="General Enquiry">General Enquiry</option>
                            <option value="Partnership">Partnership Opportunities</option>
                            <option value="Investor Relations">Investor Relations</option>
                            <option value="Media">Media Enquiry</option>
                        </select>
                    </div>
                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-widest text-navy mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" class="w-full bg-white border border-neutral-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors" required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="mt-4 inline-block bg-gold-accent text-navy px-8 py-3 font-semibold hover:bg-gold-rule transition-colors text-lg tracking-wide rounded-sm shadow-[0_6px_20px_rgba(184,151,42,0.25)]">Send Message</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
