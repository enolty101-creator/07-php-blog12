# SWD Blog CMS

PHP 8 and MySQL blog CMS with public article pages and a protected admin area.

## Setup

1. Create/import the database and tables by importing `database.sql` into MySQL (for example with phpMyAdmin). The database is named `swd_blog`.
2. The default local connection is `127.0.0.1:3306`, database `swd_blog`, user `root`, and an empty password. Override these with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables when needed.
3. Ensure PHP has the PDO MySQL driver, Fileinfo, and mbstring extensions enabled. Make `uploads/` writable by the web server.
4. Create the first admin account from the project directory:

   ```powershell
   C:\xampp\php\php.exe create-admin.php "Your Name" you@example.com
   ```

   Enter a password of at least 12 characters when prompted. The prompt uses standard console input; typed characters may be visible.
5. Open `http://localhost/swd/07-php-blog/` and sign in at `/admin/login.php`.

The admin-creation command only works while the `admins` table is empty. Do not expose the project directory to the internet before configuring database credentials and HTTPS.
