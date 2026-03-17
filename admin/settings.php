<?php
$page_title = 'Account Settings';
include 'includes/header.php';

$success_msg = '';
$error_msg = '';

$admin_id = $_SESSION['admin_id'];

// Get current email from DB to ensure it's up to date
$stmt = $pdo->prepare("SELECT email FROM admin_users WHERE id = ?");
$stmt->execute([$admin_id]);
$current_user = $stmt->fetch();
$current_email = $current_user ? $current_user->email : $_SESSION['admin_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Email Update
    if (isset($_POST['update_email'])) {
        $new_email = trim($_POST['new_email'] ?? '');
        
        if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = 'Please enter a valid email address.';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE admin_users SET email = ? WHERE id = ?");
                $stmt->execute([$new_email, $admin_id]);
                $_SESSION['admin_email'] = $new_email;
                $current_email = $new_email;
                $success_msg = 'Email address updated successfully.';
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { // Integrity constraint violation (Duplicate entry)
                    $error_msg = 'This email address is already in use.';
                } else {
                    $error_msg = 'An error occurred updating the email.';
                }
            }
        }
    }
    
    // Password Update
    if (isset($_POST['update_password'])) {
        $current_pwd = $_POST['current_pwd'] ?? '';
        $new_pwd = $_POST['new_pwd'] ?? '';
        $confirm_pwd = $_POST['confirm_pwd'] ?? '';
        
        if (empty($current_pwd) || empty($new_pwd) || empty($confirm_pwd)) {
            $error_msg = 'Please complete all password fields.';
        } elseif ($new_pwd !== $confirm_pwd) {
            $error_msg = 'New passwords do not match.';
        } elseif (strlen($new_pwd) < 8) {
            $error_msg = 'New password must be at least 8 characters long.';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM admin_users WHERE id = ?");
            $stmt->execute([$admin_id]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($current_pwd, $user->password)) {
                // Hash and update new password
                $hashed_pwd = password_hash($new_pwd, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_pwd, $admin_id]);
                $success_msg = 'Password updated successfully.';
            } else {
                $error_msg = 'Current password is incorrect.';
            }
        }
    }
}
?>

<div class="mb-6 md:mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl md:text-3xl font-serif text-navy mb-2">Account Settings</h1>
        <p class="text-neutral-500 text-sm">Update your administrator login credentials.</p>
    </div>
</div>

<?php if (!empty($success_msg)): ?>
    <div class="bg-green-50 text-green-700 border border-green-200 p-4 mb-8 text-sm font-medium rounded-sm">
        <?php echo htmlspecialchars($success_msg); ?>
    </div>
<?php endif; ?>

<?php if (!empty($error_msg)): ?>
    <div class="bg-red-50 text-red-600 border border-red-200 p-4 mb-8 text-sm font-medium rounded-sm">
        <?php echo htmlspecialchars($error_msg); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">

    <!-- Email Update Form -->
    <div class="bg-white p-4 md:p-6 lg:p-8 shadow-sm border border-neutral-200 h-fit rounded">
        <form action="settings.php" method="POST" class="space-y-6">
            <h3 class="text-base md:text-lg font-serif text-navy mb-4 border-b border-gray-100 pb-2">Email Address</h3>

            <div>
                <label class="block text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-2">Current Email</label>
                <input type="email" disabled value="<?php echo htmlspecialchars($current_email); ?>" class="w-full border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500 cursor-not-allowed rounded">
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy uppercase tracking-wider mb-2">New Email Address</label>
                <input type="email" name="new_email" required class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm rounded" placeholder="Enter new email address">
            </div>

            <div class="pt-2">
                <button type="submit" name="update_email" class="bg-navy text-white px-6 py-3 font-semibold uppercase tracking-widest text-xs hover:bg-gold-accent hover:text-navy transition-colors w-full sm:w-auto rounded shadow-md">
                    Update Email
                </button>
            </div>
        </form>
    </div>

    <!-- Password Update Form -->
    <div class="bg-white p-4 md:p-6 lg:p-8 shadow-sm border border-neutral-200 h-fit rounded">
        <form action="settings.php" method="POST" class="space-y-6">
            <h3 class="text-base md:text-lg font-serif text-navy mb-4 border-b border-gray-100 pb-2">Change Password</h3>

            <div>
                <label class="block text-xs font-semibold text-navy uppercase tracking-wider mb-2">Current Password</label>
                <input type="password" name="current_pwd" required class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm rounded">
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy uppercase tracking-wider mb-2">New Password (Min. 8 characters)</label>
                <input type="password" name="new_pwd" required minlength="8" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm rounded">
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy uppercase tracking-wider mb-2">Confirm New Password</label>
                <input type="password" name="confirm_pwd" required minlength="8" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm rounded">
            </div>

            <div class="pt-2">
                <button type="submit" name="update_password" class="bg-navy text-white px-6 py-3 font-semibold uppercase tracking-widest text-xs hover:bg-gold-accent hover:text-navy transition-colors w-full sm:w-auto rounded shadow-md">
                    Change Password
                </button>
            </div>
        </form>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
