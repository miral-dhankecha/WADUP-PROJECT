<div align="center">

<img src="public/images/logo.png" alt="Celestial Dynasty" width="140">

# Celestial Dynasty

**Restaurant Menu Management System built with Laravel**

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%7C%20SQLite-supported-4479A1?logo=mysql&logoColor=white)

</div>

A web application for a pure-vegetarian restaurant: a public menu website plus separate portals for the admin, reception and kitchen staff.

> This project was created for educational purposes only.

## Features

**Public website**
- Menu with search, category filters and availability status
- Table charging service, stamp card offers, timings and upcoming holidays
- Read-only menu API at `GET /api/menu`

**Admin portal**
- Menu management with trash, restore and export
- Staff management, leave approvals and holiday list
- Dashboard, categories, offers and reports

**Reception portal**
- POS orders, billing and payment
- Phone charging desk
- Loyalty stamp cards
- Complaint and CCTV records

**Kitchen portal**
- Each chef sees the order queue of their own station
- Start and Ready status updates

**All staff**
- Leave requests with a 14-day planner, daily check-in and attendance percentage
- Daily leave limit of 25% of active staff

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Blade, custom CSS, vanilla JavaScript |
| Database | MySQL or SQLite |
| Testing | PHPUnit |

## Getting Started

### Requirements
PHP 8.3+, Composer, and MySQL (for example through Laragon) or SQLite.

### Installation

```bash
git clone https://github.com/miral-dhankecha/WADUP-PROJECT.git
cd WADUP-PROJECT
```

If the repository contains `storage.zip`, extract it into the project root. Then run:

```bash
composer install
cp .env.example .env      # Windows CMD: copy .env.example .env
php artisan key:generate
```

The default database is SQLite. To use MySQL, create a database named `celestial_hotel` and set this in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=celestial_hotel
DB_USERNAME=root
DB_PASSWORD=
```

Create the tables, add the sample data and start the server:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. Staff login is at `/login`.

**Windows with Laragon:** after installation and MySQL setup, you can run `START.bat`.

## Demo Accounts

For local testing only. Change these passwords on any public server.

| Role | Employee ID | Password |
|---|---|---|
| Admin | `EMP001` | `Admin@123` |
| Reception | `EMP002` | `Recep@123` |
| Chefs | `EMP101` to `EMP106` | `Chef@123` |

## Project Structure

```
app/Http/Controllers/   Admin, Reception, Kitchen and Staff controllers
app/Http/Middleware/    Role-based access
app/Models/             Eloquent models
config/celestial.php    Restaurant settings (rate, tax, leave limit, contact)
database/               Migrations and seeders
resources/views/        Blade templates
public/                 CSS, JavaScript and images
tests/                  PHPUnit tests
```

## Running Tests

```bash
php artisan test
```

## Author

**Miral Dhankecha** ([@miral-dhankecha](https://github.com/miral-dhankecha))  
Marwadi University, Rajkot
