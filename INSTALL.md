# 🚀 Iqra365 Cloud Solutions — Installation Guide

## Requirements
- XAMPP / WAMP / LAMP (PHP 8.0+, MySQL 5.7+ or MariaDB 10.4+)
- A web browser
- (Optional) Composer for future enhancements

---

## Step 1 — Copy Project Files

1. Download and extract the `iqra365` folder.
2. Copy the entire `iqra365/` folder into your web server root:
   - **XAMPP (Windows):** `C:\xampp\htdocs\iqra365\`
   - **XAMPP (Mac):** `/Applications/XAMPP/htdocs/iqra365/`
   - **WAMP:** `C:\wamp64\www\iqra365\`
   - **Linux/Apache:** `/var/www/html/iqra365/`

---

## Step 2 — Create the Database

1. Open **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar.
3. Name it `iqra365_db` → Click **Create**.
4. Select `iqra365_db` → Click the **Import** tab.
5. Click **Choose File** → Select `iqra365/schema.sql`.
6. Click **Go** (Import).

---

## Step 3 — Configure Database Connection

Open `iqra365/includes/db.php` and update:

```php
define('DB_HOST', 'localhost');   // usually 'localhost'
define('DB_USER', 'root');        // your MySQL username
define('DB_PASS', '');            // your MySQL password (empty for XAMPP default)
define('DB_NAME', 'iqra365_db');  // keep as-is
```

---

## Step 4 — Set Up Admin Password

The default admin account needs a properly hashed password.
Run this **one-time** PHP snippet to generate the correct hash:

**Option A — Create a temp file:**
1. Create `iqra365/gen-hash.php` with this content:
```php
<?php
echo password_hash('Admin@365', PASSWORD_BCRYPT, ['cost' => 12]);
```
2. Visit `http://localhost/iqra365/gen-hash.php`
3. Copy the hash output.
4. In phpMyAdmin → `iqra365_db` → `admins` table → Edit the row.
5. Paste the hash into the `password_hash` column → Save.
6. **DELETE** `gen-hash.php` immediately after!

**Default Admin Credentials:**
- Username: `admin`
- Password: `Admin@365`

---

## Step 5 — Update Site Root Path

If your URL is NOT `http://localhost/iqra365/`, update the `$siteRoot` variable.

In both `includes/header.php` and `includes/footer.php`:
```php
$siteRoot = '/iqra365/';  // Change to '/' if deploying to document root
```

---

## Step 6 — Launch the Website

Start Apache and MySQL in XAMPP/WAMP, then visit:

| Page | URL |
|------|-----|
| Home | `http://localhost/iqra365/` |
| Services | `http://localhost/iqra365/pages/services.php` |
| About | `http://localhost/iqra365/pages/about.php` |
| Portfolio | `http://localhost/iqra365/pages/portfolio.php` |
| Blog | `http://localhost/iqra365/pages/blog.php` |
| Contact | `http://localhost/iqra365/pages/contact.php` |
| Sign Up | `http://localhost/iqra365/signup.php` |
| Login | `http://localhost/iqra365/login.php` |
| Dashboard | `http://localhost/iqra365/dashboard.php` |
| Admin Login | `http://localhost/iqra365/admin/admin-login.php` |
| Admin Panel | `http://localhost/iqra365/admin/admin-dashboard.php` |

---

## 📁 File Structure

```
iqra365/
├── assets/
│   ├── css/
│   │   └── style.css           ← Main stylesheet (dark/light theme)
│   ├── js/
│   │   └── main.js             ← All JavaScript (animations, theme, etc.)
│   └── images/
│       └── logo.png            ← Your logo
├── includes/
│   ├── header.php              ← Navbar + HTML head
│   ├── footer.php              ← Footer + scripts
│   ├── db.php                  ← Database connection (PDO)
│   └── auth.php                ← Auth helpers, CSRF, sanitization
├── pages/
│   ├── about.php
│   ├── services.php
│   ├── portfolio.php
│   ├── blog.php
│   ├── blog-detail.php
│   └── contact.php
├── admin/
│   ├── admin-login.php
│   ├── admin-dashboard.php
│   └── admin-logout.php
├── index.php                   ← Home page
├── login.php
├── signup.php
├── dashboard.php               ← User client portal
├── logout.php
├── forgot-password.php
├── contact-handler.php         ← AJAX contact form handler
├── newsletter-handler.php
├── schema.sql                  ← Database schema + seed data
└── INSTALL.md                  ← This file
```

---

## 🎨 Customization

### Change Company Info
Search for `iqra365.com`, `+447700900000`, `info@iqra365.com` across all files and replace with your actual details.

### WhatsApp Number
In `includes/footer.php` and throughout — replace `+447700900000` with your WhatsApp business number.

### Logo
Replace `assets/images/logo.png` with your logo file (keep the same filename, or update references).

### Colors
In `assets/css/style.css`, update the CSS variables at the top:
```css
--brand-blue: #0078d4;      /* Primary brand color */
--brand-cyan: #00b4d8;      /* Accent color */
```

### Dark/Light Theme Default
In `assets/js/main.js`:
```js
const savedTheme = localStorage.getItem('iqra365-theme') || 'dark'; // Change 'dark' to 'light'
```

---

## 🔐 Security Checklist (Production)

- [ ] Change default admin password immediately
- [ ] Set strong MySQL password (not empty)
- [ ] Move `includes/` outside web root in production
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set proper file permissions (755 dirs, 644 files)
- [ ] Configure PHP error reporting: `display_errors = Off` in php.ini
- [ ] Add `error_reporting = E_ALL` to php.ini for logging only
- [ ] Update `$siteRoot` to `/` if deploying to domain root
- [ ] Configure email (SMTP) for contact form notifications
- [ ] Remove `schema.sql` from web root after setup

---

## 📧 Contact Form Email Notifications (Optional)

To receive email notifications when a contact form is submitted, add this to `contact-handler.php` after the DB insert:

```php
$to = 'info@iqra365.com';
$subject = "New Contact Request: $service";
$body = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\n\nMessage:\n$message";
$headers = "From: noreply@iqra365.com";
mail($to, $subject, $body, $headers);
```

For production, use PHPMailer with SMTP for reliable delivery.

---

## 🆘 Troubleshooting

| Issue | Solution |
|-------|----------|
| Blank page | Enable PHP errors: `ini_set('display_errors', 1)` in db.php |
| Database error | Check DB credentials in `includes/db.php` |
| Logo not showing | Verify `assets/images/logo.png` exists |
| CSS not loading | Check `$siteRoot` path in header.php |
| Admin can't login | Re-generate admin password hash (Step 4) |
| 404 on pages | Ensure files are in correct directories |

---

## 📞 Support

If you need help deploying or customizing this website:
- **Email:** info@iqra365.com
- **WhatsApp:** +44 770 090 0000

---

*Built with ❤️ for Iqra365 Cloud Solutions*
