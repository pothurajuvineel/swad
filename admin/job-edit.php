<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Edit Job Posting';

// Determine if editing or creating
$job_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$is_editing = $job_id > 0;

$job = [
    'title' => '',
    'subsidiary' => '',
    'location' => '',
    'type' => 'Full-time',
    'description' => '',
    'requirements' => '',
    'status' => 'Draft'
];

$errors = [];
$success_msg = '';

// If editing, load job data
if ($is_editing) {
    $stmt = $pdo->prepare("SELECT * FROM job_postings WHERE id = ?");
    $stmt->execute([$job_id]);
    $job_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($job_data) {
        $job = $job_data;
        $page_title = 'Edit Job: ' . $job['title'];
    } else {
        header("Location: jobs.php?error=Job+not+found");
        exit;
    }
} else {
    $page_title = 'Add New Job Posting';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic sanitization
    $job['title'] = trim($_POST['title']);
    $job['subsidiary'] = trim($_POST['subsidiary']);
    $job['location'] = trim($_POST['location']);
    $job['type'] = trim($_POST['employment_type']);
    $job['description'] = trim($_POST['description']); // Typically allows some HTML from a rich text editor
    $job['requirements'] = trim($_POST['requirements']); // HTML allowed
    $job['status'] = trim($_POST['status']);

    // Validation
    if (empty($job['title'])) $errors[] = 'Job Title is required.';
    if (empty($job['subsidiary'])) $errors[] = 'Subsidiary is required.';
    if (empty($job['location'])) $errors[] = 'Location is required.';
    if (empty($job['description'])) $errors[] = 'Job Description is required.';

    if (empty($errors)) {
        try {
            if ($is_editing) {
                // Update
                $stmt = $pdo->prepare("UPDATE job_postings SET title = ?, subsidiary = ?, location = ?, type = ?, description = ?, requirements = ?, status = ? WHERE id = ?");
                $stmt->execute([
                    $job['title'], $job['subsidiary'], $job['location'], $job['type'], $job['description'], $job['requirements'], $job['status'], $job_id
                ]);
                $success_msg = 'Job posting updated successfully.';
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO job_postings (title, subsidiary, location, type, description, requirements, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $job['title'], $job['subsidiary'], $job['location'], $job['type'], $job['description'], $job['requirements'], $job['status']
                ]);
                $job_id = $pdo->lastInsertId();
                $is_editing = true; // Switch to edit mode
                $success_msg = 'Job posting created successfully.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="mb-6 md:mb-8">
    <div class="flex items-center space-x-2 mb-3">
        <a href="jobs.php" class="text-neutral-400 hover:text-navy transition-colors text-sm font-semibold uppercase tracking-widest flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Jobs
        </a>
    </div>
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4">
        <h1 class="text-2xl md:text-3xl font-serif text-navy"><?php echo $is_editing ? 'Edit Job Posting' : 'Add New Job Posting'; ?></h1>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="jobs.php" class="w-full sm:w-auto text-center bg-gray-100 text-gray-600 px-6 py-3 font-semibold hover:bg-gray-200 transition-colors text-sm rounded">Cancel</a>
            <button type="submit" form="job-form" class="w-full sm:w-auto bg-navy text-white px-6 py-3 font-semibold hover:bg-charcoal transition-colors text-sm shadow-md rounded">
                <?php echo $is_editing ? 'Save Changes' : 'Create Job'; ?>
            </button>
        </div>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="bg-red-50 text-red-700 p-4 mb-6 border-l-4 border-red-500 text-sm">
        <ul class="list-disc pl-5">
            <?php foreach ($errors as $error) echo "<li>$error</li>"; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success_msg): ?>
    <div class="bg-green-50 text-green-700 p-4 mb-6 border-l-4 border-green-500 text-sm flex justify-between items-center">
        <span><?php echo htmlspecialchars($success_msg); ?></span>
        <a href="jobs.php" class="underline font-bold hover:text-green-800">Return to Jobs</a>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8 pb-12">
    <!-- Main Form Editor -->
    <div class="lg:col-span-2">
        <div class="bg-white p-4 md:p-6 lg:p-8 shadow-sm border border-neutral-200 rounded">
            <form id="job-form" method="POST" action="">
                
                <div class="mb-6">
                    <label class="block text-xs font-bold text-navy uppercase tracking-widest mb-2" for="title">Job Title *</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($job['title']); ?>" required class="w-full border border-gray-300 p-3 text-navy focus:outline-none focus:border-gold-accent font-serif text-xl" placeholder="e.g. Lead Financial Analyst">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-navy uppercase tracking-widest mb-2" for="subsidiary">Subsidiary / Entity *</label>
                        <select id="subsidiary" name="subsidiary" required class="w-full border border-gray-300 p-3 text-navy focus:outline-none focus:border-gold-accent">
                            <option value="">Select an Entity</option>
                            <?php 
                            $entities = ['SWAD Holdings Ltd (Group)', 'SWAD Digital Solutions', 'SWAD Energy', 'SWAD Integrated Logistics', 'SWAD Developments', 'SWAD Financial Services', 'SWAD InfraTel', 'SWAD Agro International', 'SWAD Global Resources', 'SWAD Capital', 'SWAD Enterprises'];
                            foreach($entities as $ent) {
                                $selected = $job['subsidiary'] === $ent ? 'selected' : '';
                                echo "<option value=\"$ent\" $selected>$ent</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-navy uppercase tracking-widest mb-2" for="location">Location *</label>
                        <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($job['location']); ?>" required class="w-full border border-gray-300 p-3 text-navy focus:outline-none focus:border-gold-accent" placeholder="e.g. Lagos, Nigeria">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-navy uppercase tracking-widest mb-2" for="description">Job Description *</label>
                    <textarea id="description" name="description" rows="8" required class="w-full border border-gray-300 p-3 text-navy focus:outline-none focus:border-gold-accent" placeholder="Describe the role..."><?php echo htmlspecialchars($job['description']); ?></textarea>
                    <p class="text-xs text-neutral-400 mt-2">Basic HTML is allowed (e.g. &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;).</p>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-navy uppercase tracking-widest mb-2" for="requirements">Requirements & Qualifications</label>
                    <textarea id="requirements" name="requirements" rows="6" class="w-full border border-gray-300 p-3 text-navy focus:outline-none focus:border-gold-accent" placeholder="List qualifications..."><?php echo htmlspecialchars($job['requirements']); ?></textarea>
                </div>

            </form>
        </div>
    </div>
    
    <!-- Sidebar Details -->
    <div class="lg:col-span-1">
        <div class="bg-navy p-4 md:p-6 shadow-sm border border-neutral-200 text-white mb-4 md:mb-6 rounded">
            <h3 class="text-base md:text-lg font-serif text-gold-accent mb-4 border-b border-white/10 pb-2">Publishing Context</h3>
            
            <div class="mb-4">
                <label class="block text-[10px] font-bold text-white/70 uppercase tracking-widest mb-2" for="status">Posting Status</label>
                <select id="status" name="status" form="job-form" class="w-full border border-white/30 bg-white/10 p-3 text-white focus:outline-none focus:border-gold-accent">
                    <option value="Draft" class="bg-navy" <?php echo $job['status'] === 'Draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="Active" class="bg-navy" <?php echo $job['status'] === 'Active' ? 'selected' : ''; ?>>Active (Published)</option>
                    <option value="Closed" class="bg-navy" <?php echo $job['status'] === 'Closed' ? 'selected' : ''; ?>>Closed (Unpublished)</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-[10px] font-bold text-white/70 uppercase tracking-widest mb-2" for="employment_type">Employment Type</label>
                <select id="employment_type" name="employment_type" form="job-form" class="w-full border border-white/30 bg-white/10 p-3 text-white focus:outline-none focus:border-gold-accent">
                    <option value="Full-time" class="bg-navy" <?php echo $job['type'] === 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                    <option value="Part-time" class="bg-navy" <?php echo $job['type'] === 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                    <option value="Contract" class="bg-navy" <?php echo $job['type'] === 'Contract' ? 'selected' : ''; ?>>Contract</option>
                    <option value="Internship" class="bg-navy" <?php echo $job['type'] === 'Internship' ? 'selected' : ''; ?>>Internship</option>
                </select>
            </div>

            <?php if ($is_editing): ?>
                <div class="mt-6 pt-4 border-t border-white/10 text-xs text-white/50">
                    <p class="mb-1">Last Updated: <?php echo $job_data['updated_at'] ?? 'Unknown'; ?></p>
                    <p>Created: <?php echo $job_data['created_at'] ?? 'Unknown'; ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($is_editing): ?>
            <div class="bg-white p-4 md:p-6 shadow-sm border border-neutral-200 rounded">
                <h3 class="text-sm font-bold text-navy uppercase tracking-widest mb-4">Quick Stats</h3>
                <div class="flex items-center justify-between">
                    <span class="text-neutral-500 text-sm">Applications Received:</span>
                    <?php
                        $app_stmt = $pdo->prepare("SELECT COUNT(*) FROM job_applications WHERE job_id = ?");
                        $app_stmt->execute([$job_id]);
                        $app_count = $app_stmt->fetchColumn();
                    ?>
                    <span class="font-bold text-navy bg-gray-100 px-3 py-1 rounded-full"><?php echo $app_count; ?></span>
                </div>
                <?php if ($app_count > 0): ?>
                    <a href="applications.php?job_id=<?php echo $job_id; ?>" class="block w-full text-center mt-4 text-xs font-bold uppercase tracking-widest text-gold-accent hover:text-navy border border-gold-accent py-2.5 transition-colors rounded">View Applications</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
