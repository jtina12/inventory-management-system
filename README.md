# Inventory Manager

A web-based inventory management system built with **PHP** and **MySQL**. It lets a team track products and stock levels, search the catalogue, print inventory reports, and keep an audit trail of who did what. Prices are in Rwandan francs (RWF).

## Features

- **Authentication**: registration, login and logout with hashed passwords and CSRF protection
- **Role-based access**: `admin`, `manager` and `staff`, each with different permissions
- **Product management**: add, edit, delete and search products by code, name, category or low stock
- **Dashboard**: total products, total units, inventory value and low-stock count
- **Reports**: printable inventory report with total stock value
- **Stock history**: every quantity change (initial stock and edits) is recorded with who made it
- **Audit log** (admin only): logins, failed logins, logouts, and product create/update/delete

## Roles

| Action | Staff | Manager | Admin |
|---|:---:|:---:|:---:|
| View dashboard, products, reports, stock history | Yes | Yes | Yes |
| Add and edit products | No | Yes | Yes |
| Delete products | No | No | Yes |
| View audit log | No | No | Yes |

New accounts created from the registration page start as **staff**.

## Tech stack

PHP 8+ (mysqli), MySQL / MariaDB, HTML and CSS. No frameworks.

## Setup

1. Install a local PHP + MySQL stack such as XAMPP or WAMP, and start Apache and MySQL.
2. Copy this folder into your web root (for XAMPP: `htdocs/inventory-management`).
3. Import the database. In phpMyAdmin, or from the command line:
   ```
   mysql -u root < database/schema.sql
   mysql -u root < database/seed.sql
   ```
4. Create your environment file:
   ```
   copy config\.env.example config\.env      (Windows)
   cp config/.env.example config/.env         (macOS / Linux)
   ```
   Then edit `config/.env` if your MySQL user or password is different.
5. Open `http://localhost/inventory-management/` in your browser.

### Demo login

| Username | Password |
|---|---|
| `admin` | `Admin@12345` |

This account is for local development only. Change the password or remove the account before any real deployment.

## Project structure

```
inventory-management/
├── assets/style.css        # Styling
├── auth/                   # Login, register, logout
├── config/                 # Database connection, auth helpers, navigation, .env.example
├── dashboard/              # Dashboard overview
├── database/               # schema.sql and seed.sql
├── products/               # Create, edit, delete, search
├── reports/                # Inventory report, stock history, audit log
└── index.php               # Redirects to the login page
```

## Security notes

- All database queries use prepared statements
- Passwords are stored with `password_hash()` (bcrypt)
- Session ID is regenerated on login, and cookies are `HttpOnly`
- Every form that changes data is protected by a CSRF token
- Output is escaped with `htmlspecialchars()`
- Permissions are checked on the server for every protected page

## Possible improvements

- Login rate limiting
- Admin page to promote users to manager or admin
- Stock-out recording (sales) and CSV export of reports
