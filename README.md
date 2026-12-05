Group Name:

404 Brains Not Found



Group Members:

Athena Claire Lagula (Project lead and integrator)

Paulo Christian Ugbinar (Database and backed developer)

Khmyr Clarito (Frontend and Blade developer)

Hector Louisse Marcus Mercado (QA and documentation) 

Local Setup Steps M2 (Laravel + MySQL)

Prerequisites
- PHP >= 8.2
- Composer
- MySQL / MariaDB (e.g., XAMPP with Apache & MySQL running)
- Node.js & npm (optional, for frontend asset bundling)

1. Clone the Repository
git clone https://github.com/cccpng/itelec1-404BrainsNotFound.git
cd itelec1-404BrainsNotFound


2. Install PHP Dependencies
composer install

3. Configure Environment (`.env`)
Copy `.env.example` to `.env` (never commit `.env` or real passwords):
cp .env.example .env
php artisan key:generate

On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.

Verify the MySQL settings in `.env` match your local MySQL server (the defaults in `.env.example` are already preconfigured for XAMPP MySQL):
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ccs_equipment
DB_USERNAME=root
DB_PASSWORD=


4. Create the MySQL Database
Start MySQL in XAMPP and create the `ccs_equipment` database via phpMyAdmin or the MySQL CLI:
sql
CREATE DATABASE IF NOT EXISTS ccs_equipment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


5. Run Migrations & Seeders
php artisan migrate:fresh --seed

This creates all tables (`users`, `equipment_categories`, `equipment`, `borrow_requests`, `borrow_request_items`, `contact_messages`, plus Laravel system tables) and seeds 2 default user accounts, 4 equipment categories, and 12 CCS laboratory equipment items.

6. Run the Application
php artisan serve

Then open http://127.0.0.1:8000 in your browser.




