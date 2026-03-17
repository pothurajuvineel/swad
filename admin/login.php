<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // Prepare statement to prevent SQL injection
        $stmt = $pdo->prepare("SELECT id, email, password FROM admin_users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            // Verify password using password_verify
            // In a real scenario, the DB hash would be created with password_hash()
            if (password_verify($password, $user->password)) {
                // Password is correct, start a new session
                session_regenerate_id();
                
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user->id;
                $_SESSION['admin_email'] = $user->email;
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

$page_title = 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SWAD Holdings Ltd</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { DEFAULT: '#1A1A2E' },
                        gold: { DEFAULT: '#B8972A', accent: '#B8972A', rule: '#C9A84C' },
                        charcoal: { DEFAULT: '#2C2C3E' }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-navy min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-md p-10 shadow-2xl border-t-4 border-gold-accent">
        
        <div class="text-center mb-10">
            <h1 class="text-gold-accent font-serif font-bold text-4xl tracking-wide block mb-2">SWAD.</h1>
            <h2 class="text-navy font-semibold uppercase tracking-widest text-xs">Admin Control Panel</h2>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 text-red-600 border border-red-200 p-3 mb-6 text-sm text-center font-medium">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-6">
            
            <div>
                <label for="email" class="block text-sm font-semibold text-navy uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" id="email" name="email" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm" placeholder="admin@swadholdingsltd.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-navy uppercase tracking-wider mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gold-accent focus:ring-1 focus:ring-gold-accent transition-colors text-sm" placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full bg-navy text-white font-semibold uppercase tracking-widest py-4 mt-4 hover:bg-gold-accent transition-colors text-sm">
                Log In
            </button>

        </form>

        <div class="mt-8 text-center text-xs text-gray-400">
            &copy; <?php echo date('Y'); ?> SWAD Holdings Ltd. All rights reserved.
        </div>

    </div>

</body>
</html>
