# Deploying to Render (Docker) — quick guide

This repository now includes a `Dockerfile` and `render.yaml` template to deploy the PHP site on Render.

Steps to deploy:

1) Push your latest code to GitHub (if not already):

```bash
git add .
git commit -m "Prepare for Render deployment: Dockerfile + env-aware DB config"
git push origin main
```

2) Create a Render account and connect your GitHub repo: https://render.com

3) Create a new Web Service, choose "Docker" as the environment, and point it at your repo and the `Dockerfile`.

4) In Render dashboard -> Environment -> Add the database environment variables (DB_HOST, DB_NAME, DB_USER, DB_PASS). Do NOT commit these to Git.

5) For a MySQL database you can use an external provider (PlanetScale, ClearDB, Railway). Create the DB, then import `database_setup.sql` into it.

Notes and caveats:
- Disk is ephemeral on most free containers — uploaded files in `uploads/` may not persist across deploys. Use remote storage (S3) for persistence if needed.
- If you choose PlanetScale, be aware it uses branching; use the production branch connection string.
- After setting env vars, deploy the service from the Render dashboard.

If you give me the DB connection details (or create the DB and provide host/name/user/password), I can produce the exact `includes/db.php` values for you to add in Render env vars.
