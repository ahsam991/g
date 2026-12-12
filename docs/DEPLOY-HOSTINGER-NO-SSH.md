# Deploy to Hostinger without SSH

For the site owner. Everything is done in hPanel (File Manager, Databases, phpMyAdmin, Cron Jobs). No Composer, npm or terminal on the server.

## 1. Build the upload files (on your computer)

This needs a local MySQL server and the PHP, Composer and Node tools. Run the two steps in this order:

```bash
bash scripts/make-hostinger-sql.sh      # 1. builds the database dump
bash scripts/make-hostinger-package.sh  # 2. builds the site zip
```

The SQL step migrates a clean database in production mode and seeds only the production admin. It prints that admin's random password once. Save it: you need it for your first sign-in, and it must be changed then.

This creates the `deploy/` folder:

| File | What it is |
| --- | --- |
| `hostinger_upload_final.zip` | The whole site, with `vendor/`, the built CSS and JS, a root `.htaccess`, and a `.env` with a new `APP_KEY` |
| `hostinger_upload_final.sql` | All tables, base data and the production admin account. No test or demo accounts |

The zip and the SQL file hold secrets (the app key and password hashes). Keep them private and never commit them; `deploy/` is in `.gitignore`.

## 2. Set PHP to 8.3

hPanel > Websites > Manage > Advanced > PHP Configuration > PHP 8.3.
On the Extensions tab, make sure these are ticked: `gd`, `zip`, `fileinfo`, `mbstring`, `pdo_mysql`, `xml`, `dom`, `iconv`, `openssl`. They are usually on by default.

## 3. Create the database

1. hPanel > Databases > MySQL Databases: create a database and a user, and note the three names and the password.
2. Open phpMyAdmin for that database, then Import > `hostinger_upload_final.sql` > Go.

Test accounts are not provided for the live site, because they would have known passwords. Create any extra users from the CRM once you are signed in as the admin.

## 4. Upload the site

1. hPanel > Files > File Manager > `public_html`. Delete the default `default.php` or `index.html`, if there is one.
2. Upload `hostinger_upload_final.zip`, right-click it > Extract, into `public_html` itself (not a subfolder), then delete the zip.
3. Turn on "Show hidden files" and check that `public_html/.htaccess` and `public_html/.env` are there.

The root `.htaccess` sends every request into `public/`, so `.env`, `vendor/` and `storage/` can never be opened from a browser. If you use a subdomain whose document root you can set, point it at `public_html/public` instead; both work.

## 5. Edit `.env`

In File Manager, right-click `public_html/.env` > Edit, and set:

```
APP_URL=https://www.gconsultancy.co.uk
DB_DATABASE=   (from step 3)
DB_USERNAME=   (from step 3)
DB_PASSWORD=   (from step 3)
MAIL_PASSWORD= (the password of noreply@gconsultancy.co.uk, from hPanel > Emails)
```

Leave `APP_KEY` as it is. Changing it later makes stored passport numbers unreadable.

## 6. SSL and the scheduler

1. hPanel > Security > SSL: install the free certificate, then turn on Force HTTPS.
2. hPanel > Advanced > Cron Jobs > Custom, every minute (`* * * * *`):

```
/usr/bin/php /home/uXXXXXXXXX/domains/gconsultancy.co.uk/public_html/artisan schedule:run
```

Replace the path with the one File Manager shows for `public_html`. This sends queued emails and appointment reminders, checks document expiry and runs the nightly backup.

## 7. Sign in and check

Go to `/login` and sign in as `admin@gconsultancy.co.uk` with the password printed when the SQL was generated. You must choose a new password at first sign-in.

Then check:

- `https://your-site/.env` shows "Not Found".
- The home page shows the logo and styles, and the browser tab shows the icon.
- Admin > Users lists the accounts. If you imported the test accounts, sign in as the consultant and the student too.
- Upload a profile picture under My account. If it appears, private file storage works.

Before real students use the site, delete the two test users and the "Test Student" record.

## If something goes wrong

| What you see | Fix |
| --- | --- |
| "500 Server Error" | In `.env` set `APP_DEBUG=true`, reload to read the error, then set it back to `false`. Logs are in `storage/logs/`. |
| "No application encryption key" | `.env` is missing or `APP_KEY` is empty. Re-upload `.env` from the zip. |
| "SQLSTATE[HY000] [1045]" or "[2002]" | Wrong database name, user or password in `.env`. `DB_HOST` must be `localhost`. |
| Page has no styles, or links go to the wrong address | `APP_URL` does not match the address in the browser (check `https` and `www`). |
| "403 Forbidden" or a file list on every page | `.htaccess` was not extracted. Turn on hidden files and extract the zip again. |
| "419 Page Expired" when signing in | Clear the browser cookies for the site. If it persists over plain `http`, set `SESSION_SECURE_COOKIE=false` until SSL is on. |
