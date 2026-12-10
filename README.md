# SafaraOrphanage Platform

This project is a modular PHP NGO and orphanage website built for the XAMPP + Apache + MySQL stack. It includes:

- public-facing website pages
- donation records and payment provider integration points
- admin login and secure dashboard shell
- SQL schema for the orphanage management database
- modular configuration and service layers

## Structure

- `app/` – controllers, models, services, helpers, middleware and shared views
- `admin/` – protected admin pages
- `public/` – browser-facing entry points and payment routes
- `database/` – SQL schema used to create the MySQL database
- `scripts/` – admin creation and environment verification tools
- `storage/` – generated receipts and logs

## Requirements

- XAMPP with PHP 8.2+ and MySQL 8+
- XAMPP Apache using its default document root at `C:\xampp\htdocs`
- Composer (optional but recommended for PHPMailer and PHPUnit)

## Setup

1. Copy `.env.example` to `.env` and update values. For local XAMPP, use `APP_URL=http://localhost/Opharnage` and `PUBLIC_PATH=/public`; for Hostinger, use `APP_URL=https://safaraorphanage.com` and `PUBLIC_PATH=`. The production values are also safe defaults in `app/config/app.php`, but real credentials must still be supplied outside source control.
2. With an authorized MySQL administrator account, create the database and application user. Replace the example password with a strong local password, run these statements in phpMyAdmin or the MySQL prompt, then put the same password in `.env`:
   ```sql
   CREATE DATABASE IF NOT EXISTS orphanage_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER IF NOT EXISTS 'orphanage'@'localhost' IDENTIFIED BY 'REPLACE_WITH_A_STRONG_PASSWORD';
   ALTER USER 'orphanage'@'localhost' IDENTIFIED BY 'REPLACE_WITH_A_STRONG_PASSWORD';
   GRANT SELECT, INSERT, UPDATE, DELETE ON orphanage_management.* TO 'orphanage'@'localhost';
   FLUSH PRIVILEGES;
   ```
   Keep credentials out of the SQL file and source control.
3. Import the schema using an account with permission to create databases and tables:
   `C:\xampp\mysql\bin\mysql.exe -u root -p < C:\xampp\htdocs\Opharnage\database\orphanage_management.sql`
4. Verify the app connection and required tables:
   `C:\xampp\php\php.exe C:\xampp\htdocs\Opharnage\scripts\verify_environment.php`
5. Create the administrator account with your own email and a unique password:
   `C:\xampp\php\php.exe scripts\create_admin.php admin@example.com "YOUR-UNIQUE-STRONG-PASSWORD" First Last`
6. Open `http://localhost/Opharnage/public/` to view the public site. The project root URL `http://localhost/Opharnage/` also rewrites to the public site.
7. Visit `http://localhost/Opharnage/admin/login.php` for admin sign-in.
8. For an existing installation, open phpMyAdmin, select `orphanage_management`, and import `database/migrations/2026_11_19_gallery_publication.sql` once. Skip this step if the database was created using the updated main schema. The migration keeps existing images as private drafts.

The public site's **Admin portal** link opens the protected sign-in page. Sign in with the email and password used in the setup command. Do not use a shared or short PIN as the only credential; for a production deployment, use a unique strong password and add a real second factor such as an authenticator app or hardware security key.

Administrators can upload and publish approved gallery photos at `http://localhost/Opharnage/admin/gallery.php`. Uploads are limited to JPEG, PNG, and WebP files up to 5 MB; each photo needs descriptive alt text and a consent confirmation. Uploads start as drafts and only appear publicly after an administrator publishes them. Images are stored outside the public web root in `storage/gallery` and are served through a route that checks publication and consent.

## Environment

Example configuration values in `.env`:

```env
APP_NAME="SafaraOrphanage"
APP_URL=http://localhost/Opharnage
CONTACT_EMAIL=apponly79@gmail.com
CONTACT_WHATSAPP=233533316304
DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=orphanage_management
DB_USERNAME=orphanage
DB_PASSWORD=
PAYSTACK_SECRET_KEY=
PAYSTACK_PUBLIC_KEY=
PAYSTACK_WEBHOOK_SECRET=
SMTP_HOST=
SMTP_USERNAME=
SMTP_PASSWORD=
```

## Notes

- Payment credentials must never be included in the repository.
- `CONTACT_WHATSAPP` uses international format without punctuation. The Ghana number `0533316304` is configured as `233533316304` for WhatsApp links.
- The SQL schema does not create fictional campaigns, projects, contact details, or fundraising totals. Publish real campaign content through the admin tools before promoting it.
- The public campaign sections read from the database and show a clear unavailable state if MySQL cannot be reached.
- The landing-page gallery shows only published images with confirmed consent. Admin uploads are stored as private drafts until explicitly published.
- Donation submissions are stored as pending records. Online payment checkout is not connected, and a pending record does not confirm or charge a donation. Do not accept real donations until provider initialization and verification have been configured and tested.
- The donation page displays public USDT (TRC20 on Tron) and ETH (Ethereum) receiving addresses for manual transfers. Donors must use the exact network shown; transfers are not automatically verified or credited by the site.
- Wallet receiving addresses are public by design. Never publish wallet private keys, recovery phrases, exchange credentials, or payment-provider secrets.
- Admin credentials, database credentials, organization contact details, registration number, and director name must be supplied by the organization; the site does not invent these values.

## Deployment

- For a Hostinger `public_html` deployment, keep `app/`, `.env`, and `storage/` in the domain directory outside `public_html`. Copy the contents of `public/` into `public_html/`, then copy `admin/` into `public_html/admin/`. This gives `public_html` its PHP `index.php` while keeping application code and private storage outside the web root.
- Copy `public/.htaccess` into `public_html/.htaccess`. Apache must allow `.htaccess` overrides and PHP must be enabled.
- Set `APP_URL` to the site's HTTPS URL and set `PUBLIC_PATH=` (empty) in `.env` for this layout. Keep `PUBLIC_PATH=/public` for the default XAMPP setup.
- Configure the database and payment environment variables on the host. Do not upload `.env` into `public_html`.
- Ensure `storage/gallery` and other storage directories are writable by PHP.
- Use HTTPS and keep database credentials in environment variables.

### Git-connected Hostinger deployment

The GitHub repository is `Ikemore/safaraorphanage`, with `main` as its default branch. To enable automatic updates, connect it once in hPanel under **Websites → Manage → Advanced → Git**, choose `main`, and enable deployment on push. Each subsequent push to `main` can then deploy through Hostinger. Confirm the deployment directory and document root in hPanel before the first deployment; this repository's root `.htaccess` routes requests to `public/` and denies direct web access to application, database, script, and Git metadata paths.

Keep production credentials out of Git. `.env.example` is a template only; create the real `.env` on the server or configure equivalent PHP environment variables in hPanel. Set the database values, SMTP values only after Hostinger Email is configured, and payment-provider secrets only when those integrations are enabled. Create the production database, import `database/orphanage_management.sql`, and use a unique administrator password. The GitHub Actions PHP lint check runs on pushes and pull requests but does not deploy; Hostinger's Git integration must be enabled separately.

## Security

- Use prepared statements throughout database access.
- Store passwords with `password_hash()`.
- Validate all form input server-side.
- Keep private assets outside the public web root where practical.
