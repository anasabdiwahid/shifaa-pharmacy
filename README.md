# Shifaa Pharmacy Management System

PHP 8.1+, MySQL or MariaDB, Bootstrap 5 and Chart.js. All libraries are bundled, so it runs without internet.

## Start

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open http://localhost/Shifaa%20Pharmacy/. On a new computer this opens the setup page, which creates the database and the administrator account you choose.
3. Sign in with that account, then add your staff under **Staff Management**.

Database connection settings are in `config/config.php`.

## Where things are

| Path | Contents |
|---|---|
| `*.php` | One file per page |
| `includes/auth.php`, `permissions.php` | Sign-in, sessions and the permission list |
| `includes/stock.php` | `move_stock()`, the only code that changes a quantity |
| `includes/sales.php` | `create_sale()`, used by the POS |
| `includes/lab.php`, `reports.php`, `notifications.php` | Laboratory, reports and alerts |
| `database/schema.sql` | Table definitions |
| `database/shifaa_pharmacy.sql` | Tables with the medicines and stock, without patients, sales or accounts |

## Back up

phpMyAdmin > `shifaa_pharmacy` > Export. Do this regularly and keep a copy off this computer.
