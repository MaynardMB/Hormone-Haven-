# Login & Register System (HTML + PHP)

## Files
- `register.html` — pure HTML registration form (no PHP code inside)
- `register.php` — backend logic that validates input and inserts the user into the database
- `login.html` — pure HTML login form (no PHP code inside)
- `login.php` — backend logic that checks credentials and starts a session
- `db.php` — shared MySQL connection, included by register.php and login.php
- `welcome.php` — protected page shown after a successful login
- `logout.php` — destroys the session and redirects to login.html
- `setup.sql` — creates the `users` table
- `README.md` — this file

---

## Setup on InfinityFree (free hosting)

### 1. Create the database
- Log in to your InfinityFree control panel (Vista Panel / Client Area).
- Go to **MySQL Databases** and create a new database.
- InfinityFree will generate and show you four things — write them down:
  - **Database host** (e.g. `sql123.infinityfree.com`)
  - **Database username** (e.g. `epiz_12345678`)
  - **Database password** (the one you set)
  - **Database name** (e.g. `epiz_12345678_authdemo`)

### 2. Create the table
- From the same panel, click **phpMyAdmin** to open it.
- Select your database in the left sidebar.
- Click the **SQL** tab.
- Open `setup.sql`, copy **only the `CREATE TABLE` statement** (skip the `CREATE DATABASE`/`USE` lines — InfinityFree doesn't allow those), paste it in, and click **Go**.

### 3. Update `db.php`
Open `db.php` and replace the placeholder values with the real ones from step 1:
```php
$db_host = "sql123.infinityfree.com";
$db_user = "epiz_12345678";
$db_pass = "your_mysql_password";
$db_name = "epiz_12345678_authdemo";
```

### 4. Upload the files
- Connect via **FTP** (InfinityFree supports FTP, not SFTP) using the FTP credentials from your control panel.
- Upload all files (`register.html`, `register.php`, `login.html`, `login.php`, `db.php`, `welcome.php`, `logout.php`) into the `htdocs/` folder.

### 5. Test it
- Visit `https://yourdomain.infinityfreeapp.com/register.html`, create an account, then log in at `login.html`.

### InfinityFree-specific notes
- Free databases are capped at **50 MB** — more than enough for a login system.
- Stored procedures and a few advanced SQL features aren't allowed on the free tier — this project doesn't use any, so no changes needed there.
- There's no SSH/command-line access, so everything is done through phpMyAdmin and FTP as described above.

---

## Setup for local testing (XAMPP / MAMP / WAMP)
1. Run the full `setup.sql` (including the `CREATE DATABASE`/`USE` lines) in phpMyAdmin or the `mysql` CLI.
2. In `db.php`, use:
   ```php
   $db_host = "localhost";
   $db_user = "root";
   $db_pass = "";
   $db_name = "auth_demo";
   ```
3. Place all files in your server's web root (e.g. `htdocs/auth-system/`).
4. Visit `register.html` in your browser.

---

## How the HTML/PHP separation works
- The `.html` files contain **zero** PHP. Any feedback messages (errors/success) are passed back as URL query parameters (e.g. `login.html?error=Incorrect+password`) and displayed using a small inline JavaScript snippet that reads `window.location.search`.
- The `.php` files contain all the server-side logic: validation, password hashing (`password_hash`/`password_verify`), prepared statements (SQL-injection safe), and session handling.

## Security notes
- Passwords are hashed with `password_hash()` (bcrypt) — never stored in plain text.
- All database queries use prepared statements with bound parameters to prevent SQL injection.
- Output is escaped with `htmlspecialchars()` where user data is echoed back.
- For production use, also add HTTPS, CSRF tokens, and rate limiting on login attempts.
