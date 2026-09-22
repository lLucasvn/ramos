# Kiluamod

PHP + MySQL APK store with clean SEO routes, admin authentication, CSRF protection, upload validation, statistics, categories, and Adsterra placement management.

## Setup
1. Create a MySQL database and import `database.sql`.
2. Configure credentials in `includes/config.php`.
3. Create an admin password hash: `php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"` and insert it into `users`.
4. Point the web server document root to this repository and enable Apache rewrite rules. Ensure `uploads/` is writable by PHP.
5. Log in at `/admin/login.php`.

Download URLs are external URLs intentionally; validate/host files according to your deployment policy. Ad code is stored only in the admin database and rendered on the download page when enabled.
