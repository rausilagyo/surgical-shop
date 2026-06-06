# SurgicalPro — Surgical Instrument Shop

A two-surface PHP/MySQL web application:
- **Public catalog** — browse products, live search, category filter
- **Admin panel** — manage inventory with full CRUD

---

## Requirements

- PHP 8.x (with PDO + PDO_MySQL extensions)
- MySQL 8.x
- A web server (Apache/Nginx) or PHP's built-in server

---

## Setup (3 steps)

### 1. Configure the database

Open `db.php` and update the credentials at the top:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'surgical_shop');
define('DB_USER', 'root');      // your MySQL user
define('DB_PASS', '');          // your MySQL password
```

### 2. Run the SQL schema

Import `setup.sql` into MySQL:

```bash
mysql -u root -p < setup.sql
```

Or paste its contents into phpMyAdmin / TablePlus / MySQL Workbench.

This creates the `surgical_shop` database, the `products` and `admins` tables, and seeds 12 surgical products plus 1 admin user.

### 3. Start the server

**PHP built-in server (quickest):**
```bash
cd /path/to/surgical-shop
php -S localhost:8080
```

Then open `http://localhost:8080` in your browser.

**Apache / Nginx:** Point your virtual host document root at the project directory.

---

## Default Admin Credentials

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

Admin panel URL: `http://localhost:8080/admin/`

> **Important:** Change these credentials before deploying to a production environment.

---

## File Structure

```
surgical-shop/
├── index.php          # Public homepage (hero + catalog)
├── product.php        # Single product detail page
├── api.php            # JSON API (search, filter, list, single)
├── db.php             # PDO connection + helpers
├── style.css          # Public site stylesheet
├── app.js             # Public frontend JS
├── setup.sql          # DB schema + seed data
├── README.md          # This file
└── admin/
    ├── index.php      # Dashboard (stats + product table)
    ├── login.php      # Admin login
    ├── logout.php     # Session destroy + redirect
    ├── add.php        # Add new product
    ├── edit.php       # Edit existing product
    ├── delete.php     # Delete handler (POST only)
    ├── _sidebar.php   # Shared sidebar partial
    └── style.css      # Admin panel stylesheet
```

---

## Features

**Public site**
- Hero with animated typewriter tagline and shimmer background
- Live search (debounced, no page reload)
- Category filter pills
- Glassmorphism product cards with stagger-in animation
- In Stock / Out of Stock badges
- Featured product badge
- SVG category icons
- Responsive: 1-col (375px) → 2-col (768px) → 4-col (1200px+)

**Admin panel**
- Session-based authentication with bcrypt password verification
- Dashboard stats (total / in stock / out of stock)
- Product table with icon, name, category, price, status, actions
- Add product form with image URL preview and styled toggle switches
- Edit product form (pre-populated, same UX as add)
- Delete with JS confirmation modal (no accidental deletes)
- Flash messages after every add / edit / delete
- Fully responsive at 768px+

---

## Security Notes

- All DB queries use PDO prepared statements (no raw string interpolation)
- Passwords stored as bcrypt hashes; verified with `password_verify()`
- `session_regenerate_id(true)` on login to prevent session fixation
- Delete endpoint accepts POST only
- All user output escaped with `htmlspecialchars()`
