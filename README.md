# 404BrainsNotFound: CCS Laboratory Equipment Borrowing System

IT ELEC 1 group project. A Laravel 12 web app where students and staff can browse CCS laboratory equipment, submit borrow requests and track them, and where staff can manage the catalog and request statuses.

## Group members

- Athena Claire Lagula (Project Lead and integrator)
- Paulo Christian Ugbinar (Database and backend developer)
- Khmyr Clarito (Frontend and Blade developer)
- Hector Louisse Marcus Mercado (QA and documentation)

## Features

- Public pages: Home, About, Catalog (search, category filter, pagination), Contact
- Borrow request form with several equipment rows and validation
- Stock is reduced inside a database transaction (row locking, full rollback on failure)
- Reference numbers like CCS-YYYYMMDD-XXXX and a Track Request page with a status badge
- Admin area at `/admin`: add, edit, delete and search equipment, and update the status of borrow requests
- JSON endpoint `GET /api/catalog` (optional `q` and `category` filters)
- Seeders for 4 categories, 12 equipment items and 2 default accounts
- Automated tests (PHPUnit)

## Requirements

- PHP 8.2 or newer
- Composer
- MySQL or MariaDB (for example XAMPP)
- Git

## Setup

1. Clone the repository and use the final version:

   ```
   git clone https://github.com/cccpng/itelec1-404BrainsNotFound.git
   cd itelec1-404BrainsNotFound
   git checkout final
   ```

2. Install the packages:

   ```
   composer install
   ```

3. Make your own `.env` file and generate the key. The template already matches a local XAMPP MySQL. Never commit `.env`.

   ```
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell use `Copy-Item .env.example .env`.

4. Start MySQL, then create the database:

   ```sql
   CREATE DATABASE IF NOT EXISTS ccs_equipment;
   ```

5. Create the tables and add the sample data:

   ```
   php artisan migrate:fresh --seed
   ```

6. Run the project:

   ```
   php artisan serve
   ```

   - Website: http://127.0.0.1:8000
   - Admin area: http://127.0.0.1:8000/admin
   - JSON API: http://127.0.0.1:8000/api/catalog

## Pages

| Method | URL | Purpose |
| --- | --- | --- |
| GET | `/` | Home |
| GET | `/about` | About and team |
| GET | `/catalog` | Equipment catalog (`q` and `category` filters) |
| GET, POST | `/contact` | Contact form |
| GET, POST | `/borrow` | Borrow request form |
| GET | `/borrow/status/{reference_no?}` | Track a request |
| GET | `/admin` | Goes to the admin equipment list |
| GET, POST, PUT, DELETE | `/admin/equipment...` | Add, edit, delete equipment |
| GET, PATCH | `/admin/requests...` | List requests and update status |
| GET | `/api/catalog` | Catalog as JSON |

## Tests

```
php artisan test
```

If it says "could not find driver", turn on `pdo_sqlite` and `sqlite3` in `php.ini` (XAMPP: `C:\xampp\php\php.ini`).

## Troubleshooting

- Connection refused (`SQLSTATE[HY000] [2002]`): start MySQL in the XAMPP Control Panel.
- Unknown database (`[1049]`): create `ccs_equipment` first (step 4).
- `/admin` or `/api/catalog` says Not Found: run `php artisan route:clear`, check `php artisan route:list`, then restart `php artisan serve`.
- Errors or no styling: press Ctrl+F5 and check `storage/logs/laravel.log`.
- Sample data got deleted while testing: run `php artisan migrate:fresh --seed` to reset it.

## Known limitations

- No login for `/admin`; anyone with the link can open it.
- Marking a request Completed does not return stock; fix it by editing the item.
- Any status can be changed to any other status.
- Contact messages are only saved in the database.
- The seeded accounts use a simple password for local testing only.

## Milestone tags

`m1` to `m5` for the milestones and `final` for this version.
