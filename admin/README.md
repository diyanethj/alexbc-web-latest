# AlexBC administration

## Install

1. Create an empty MySQL or MariaDB database and import `admin/schema.sql` using phpMyAdmin or the database command line.
2. Copy `admin/config.example.php` to `admin/config.php`. Enter the database name, account, and a long unique password. Keep `config.php` private; it is excluded by `admin/.gitignore` and blocked by `admin/.htaccess` on Apache.
3. Open `/admin/setup.php` over HTTPS and create the first owner account. Setup redirects to sign-in after the first account exists.
4. Sign in at `/admin/login.php`. The fresh-install SQL seeds the current public page bodies, shop catalogue, consultancy services, all current client records, and the four existing expert profiles.
5. Existing databases with no clients can import the current list once from the Clients screen.
6. Verify the hosting account has PHP 8.1+ with PDO MySQL and that `images/uploads` is writable by PHP. Keep the web server and database patched and use HTTPS.

For an existing database, deploy the new upload asset tree first, then run `php admin/apply_images_migration.php` from the project directory (or import `admin/migrate_images_to_uploads.sql`) to update stored image paths. Run `php admin/apply_content_migration.php` to add new content fields and create the sortable client industries table, then run `php admin/import_public_pages.php` to add the current page bodies. Import `admin/migrate_services.sql` in phpMyAdmin to add and seed editable consultancy services. These CLI tools require the configured `admin/config.php`. A fresh install uses `admin/schema.sql`, which seeds the current pages, products, consultancy services, clients, team profiles, client industries, and image paths under `images/uploads`.

The shop reads active categories and products from the database after configuration. Its existing cart submits an inquiry, which is recorded as an order with item details, customer details, and a server-calculated estimate. Admins can update order status; this is an inquiry workflow and does not charge a payment method. The public contact form stores submissions in the message inbox. Client, team, product, and category pages use their database records. Site settings for the contact email, phone, logo, and social URLs are applied across public pages. Page sections can replace an existing element by HTML id using a key such as `replace:home`; a key without a matching id is displayed at the bottom. Text is escaped before display.

Passwords are stored with PHP's password hashing, admin pages require authenticated sessions and CSRF tokens, session cookies are HTTP-only and same-site, idle sessions expire, and uploaded images are size and MIME checked. Take database backups and rotate any credentials that were previously present in site source code.
