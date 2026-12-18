JREED TECH GROUP WEBSITE — WAITING LIST VERSION

FILES
- index.html: company website and responsive waiting-list form.
- waitlist.php: validates and saves sign-ups.
- _private/: server-side CSV storage; web access is denied by .htaccess.

DEPLOYMENT
1. This version requires PHP 7.4+ hosting (typical cPanel/shared hosting).
2. Upload the CONTENTS of this folder to the domain document root (usually public_html).
3. Keep index.html, waitlist.php and _private/ together in the same directory.
4. Confirm the hosting account supports PHP and Apache .htaccess rules.
5. Submit a test registration, then check _private/waiting-list.csv using cPanel File Manager. Do not make the _private folder public.
6. Back up the CSV securely and restrict File Manager access to trusted administrators.

WAITING LIST FIELDS
Name, email, optional phone, optional business name, interest category and consent.
Duplicate email addresses are detected. The form has server-side validation and a basic honeypot anti-spam field.

IMPORTANT
The form will not save registrations when opened directly from a computer as a file. It must be uploaded to a PHP-enabled web host. No email notifications are configured yet.
