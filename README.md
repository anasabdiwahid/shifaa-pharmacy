# Shifaa Pharmacy Management System

PHP 8.1+, MySQL or MariaDB, Bootstrap 5 and Chart.js. All libraries are bundled, so it runs without internet.

## Start

1. On GitHub choose **Code > Download ZIP**, then extract the folder into `C:\xampp\htdocs` and name it `Shifaa Pharmacy`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, choose **Import**, select `database/shifaa_pharmacy.sql` and press **Import**. This brings in all the data. It replaces an existing `shifaa_pharmacy` database.
4. Open http://localhost/Shifaa%20Pharmacy/ and sign in with your team's account.

To start with an empty system instead, skip step 3: the site opens a setup page that asks for a new administrator account.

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
| `database/shifaa_pharmacy.sql` | The complete database with all its data |

## Back up

phpMyAdmin > `shifaa_pharmacy` > Export. Do this regularly and keep a copy off this computer.
