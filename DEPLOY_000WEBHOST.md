# Deploying the site to 000webhost (free PHP + MySQL)

Follow these steps. I can help run any step you want, but I cannot access your 000webhost account without credentials.

1) Create a 000webhost account
   - Go to https://000webhost.com and register.
   - Create a new Website (choose a subdomain or use your domain later).

2) Prepare your code locally and push to GitHub (if not already)
   - From your project root run:

```bash
git add .
git commit -m "Prepare for deployment: add .gitignore and example DB config"
git remote add origin git@github.com:YOUR_USER/swad.git   # or https URL
git branch -M main
git push -u origin main
```

3) Create MySQL database on 000webhost
   - In 000webhost control panel, go to "Manage Website" → "Database" → "Create new database".
   - Note host (often `localhost` or a provided host), DB name, DB user and password.

4) Import database schema
   - Open phpMyAdmin from the control panel and import `database_setup.sql` from the repo root.

5) Upload files to 000webhost
   - Two options:
     - Use the 000webhost File Manager in the control panel to upload a ZIP of your repo and extract it, or
     - Create an FTP account (control panel) and upload via FileZilla/SFTP.
   - Upload everything except files ignored by `.gitignore` (we ignore `includes/db.php` and `uploads/`).

6) Configure production DB credentials
   - In the control panel File Manager, create a file `includes/db.php` (not committed to Git).
   - Paste this content and replace placeholders with the DB credentials from step 3:

```php
<?php
// includes/db.php — production DB credentials
$host = 'DB_HOST_HERE';
$dbname = 'DB_NAME_HERE';
$username = 'DB_USER_HERE';
$password = 'DB_PASS_HERE';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
```

7) Uploads and permissions
   - Ensure the `uploads/` folder exists and is writable (set permissions to 755 or 775 via File Manager).

8) Email / mail
   - If `includes/mail.php` uses `mail()` and it doesn't work, configure SMTP or use an external SMTP provider and update `includes/mail.php`.

9) Test the site
   - Visit the provided 000webhost URL and test pages, admin login, application submit, and file uploads.

If you want, I can:
- Prepare a ready-to-upload ZIP of the repo (I can create one here), or
- Create a small script to generate `includes/db.php` from env variables for other hosts, or
- Walk you through the 000webhost control panel while you provide the DB credentials so I can create the `includes/db.php` file content for you to paste.
