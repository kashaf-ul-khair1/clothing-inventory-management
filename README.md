# StyleStock: Clothing Inventory Management System

Developed by **Kashaf Ul Khair Khalid**, BS Computer Science (BSCS), Qarshi University, Lahore, Pakistan.

PHP backend, PDO database access, jQuery and Bootstrap 5 frontend. No external APIs. Works with **Neon (PostgreSQL)** for deployment and **MySQL/MariaDB (XAMPP)** for local use.

## Files

| File | Purpose |
|---|---|
| `index.php` | Landing page, admin login, admin dashboard |
| `api.php` | All backend actions (login, CRUD, upload, stats) |
| `db.php` | PDO connection. Reads settings from environment variables |
| `auth.php` | Sessions, CSRF protection, admin checks |
| `create_admin.php` | Creates the first admin (command line only) |
| `database_neon.sql` | Schema + 10 sample products for **Neon / PostgreSQL** |
| `database.sql` | Schema + 10 sample products for **MySQL / XAMPP** |
| `assets/` | Local Bootstrap 5, jQuery, DataTables files |
| `images/` | Sample product images, hero image, placeholder |

---

## Part 1: Neon database setup (for Vercel)

1. Create a free project at https://neon.tech.
2. Open **SQL Editor**, paste the whole content of `database_neon.sql`, and run it.
3. From the Neon dashboard, copy your connection details (host, database name, user, password).
4. Create the first admin account (see Part 3).

### Environment variables

Set these in Vercel (**Project Settings → Environment Variables**) and in your local shell when testing:

| Name | Value |
|---|---|
| `DB_DRIVER` | `pgsql` |
| `DB_HOST` | your Neon host, e.g. `ep-xxxx.region.aws.neon.tech` |
| `DB_PORT` | `5432` |
| `DB_NAME` | your Neon database name |
| `DB_USER` | your Neon user |
| `DB_PASS` | your Neon password |
| `DB_SSLMODE` | `require` (Neon requires SSL) |

Never put these values in the source code.

---

## Part 2: Local setup with XAMPP (MySQL)

1. Install XAMPP. Start **Apache** and **MySQL**.
2. Copy the project folder into `C:\xampp\htdocs\clothing-inventory-management`.
3. Open phpMyAdmin, then import `database.sql`. This creates the `clothing_inventory` database.
4. Open `http://localhost/clothing-inventory-management/`.

By default the app uses `DB_DRIVER=mysql`, user `root`, and an empty password, which matches XAMPP. To change them, set the `DB_*` variables.

---

## Part 3: Create the first admin

Run this from the project folder. The script works only from the command line, not from the browser.

```bash
php create_admin.php "Your Name" admin@example.com "YourStrongPassword"
```

The password must be at least 10 characters. It is stored as a secure hash. To create the admin on Neon, set the `DB_*` variables first, then run the command.

Then log in at `index.php?page=login`.

---

## Part 4: Deploying on Vercel: important notes

1. **Vercel does not run PHP natively.** You need a PHP runtime for Vercel Functions. Check that it supports PHP 8.1+, PDO, PDO PostgreSQL (`pdo_pgsql`), and sessions before relying on it. This project has not been deployed to Vercel and has not been tested there.
2. **Uploaded images may not persist on Vercel.** Vercel's filesystem is temporary, so files saved to `images/uploads/` can disappear. The sample images in `images/products/` are included with the project and stay. For uploads to persist, store images in the database (for example as `bytea` in Neon) or in a file store.
3. **Sessions**: login uses PHP's default session storage. On serverless hosting, sessions may not persist between requests unless the runtime provides shared session storage. Test login after deployment.

Deployment steps (once your PHP runtime is set up):
1. Push the project to GitHub.
2. Import the repository in Vercel.
3. Add the `DB_*` environment variables from Part 1.
4. Deploy, then test login, add, edit, delete, and logout.

---

## Testing

The PostgreSQL path was tested locally with 17 automated checks: public product list, login and wrong-password handling, CSRF rejection, admin-only access, stats, create with image upload, duplicate SKU, fake image rejection, update with and without a new image (old file cleanup), delete, missing ID, logout, and session end.

Not tested: Vercel deployment, Neon's live network connection, and the MySQL/XAMPP path with the final code.

## Security notes

- Passwords use `password_hash()` / `password_verify()`.
- All database queries use PDO prepared statements.
- Output is escaped; state-changing requests need a CSRF token.
- Uploads are checked by real file content, size, and random server-generated names.
- No public registration. The admin is created only from the command line.
