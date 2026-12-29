<div align="center">

<img src="public/images/logo.png" alt="Celestial Dynasty Logo" width="110" />

# Celestial Dynasty

### Restaurant Menu Management System & Smart Dine-Charge Portal

*100% Pure Vegetarian Fine Dining · Role-Based Staff Portal · POS & Kitchen Display · Phone Charging Desk · Progressive Loyalty Rewards*

<br />

[![Live Demo](https://img.shields.io/badge/Live%20Demo-Render-46E3B7?style=for-the-badge&logo=render&logoColor=111827)](https://restaurant-menu-management-system-0j24.onrender.com/)
[![GitHub Repo](https://img.shields.io/badge/Repository-WADUP--PROJECT-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/miral-dhankecha/WADUP-PROJECT)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Database](https://img.shields.io/badge/Database-SQLite%20%7C%20MySQL-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://www.sqlite.org)
[![License](https://img.shields.io/badge/License-MIT-F59E0B?style=for-the-badge)](LICENSE)

<br />

[🌐 Live Website](https://restaurant-menu-management-system-0j24.onrender.com/) •
[✨ Features](#-key-features) •
[🗂️ Architecture](#-project-structure) •
[🔐 Demo Logins](#-default-demo-accounts) •
[⚙️ Local Setup](#-local-installation--setup) •
[🚀 Deployment](#-deployment-render)

</div>

---

## 🌐 Live Demo & Repository

| Resource | Link |
| :--- | :--- |
| **Live Deployed App (Render)** | [restaurant-menu-management-system-0j24.onrender.com](https://restaurant-menu-management-system-0j24.onrender.com/) |
| **Staff Login Portal** | [restaurant-menu-management-system-0j24.onrender.com/login](https://restaurant-menu-management-system-0j24.onrender.com/login) |
| **GitHub Repository** | [github.com/miral-dhankecha/WADUP-PROJECT](https://github.com/miral-dhankecha/WADUP-PROJECT) |

> **Note:** The app is hosted on Render's free tier, so the first visit after inactivity may take ~30–60 seconds to wake up.

---

## 📖 About the Project

**Celestial Dynasty** is a full-stack **Restaurant Menu Management System** built with **Laravel 13** as part of the **Web Application Development Using Laravel (WADUL / WADUP)** academic course.

Beyond fulfilling the core requirement of maintaining a restaurant's food and drink menu (name, category, description, price, availability, CRUD, validation, search, and filters), the project introduces a **real-world restaurant business and marketing model**:

1. **Table & Reception Phone Charging Service** — Diners often arrive with low phone battery. Tables feature free charging boards (bring your own charger, up to 2 per table), while reception offers a token-tracked charger/power bank handover service (₹40/hour, **free on first visit** or with a stamp reward) backed by a complaint and CCTV check log.
2. **Progressive Loyalty Stamp Card Program** — Customers earn one stamp per dining visit day. Completing the active target awards **1 free food plate + free phone charging that day**, with the stamp milestone evolving every 3 months (`3 → 5 → 7 → 10`) to encourage long-term repeat visits.
3. **End-to-End Operations** — Reception POS billing routes each ordered dish directly to its dedicated kitchen section (`Tea & Coffee`, `Snacks`, `Chinese`, `Punjabi`, or `Italian & Pizza`), paired with staff leave management (25% daily leave cap enforcing 75% minimum attendance), holiday scheduling, and sales reports.

---

## ✨ Key Features

### 🌍 Public Customer Website (`/`)
- **Responsive Fine-Dining UI** with custom CSS, Google Fonts (`Playfair Display` & `Poppins`), mobile hamburger menu, and persistent **Light / Dark theme toggle**.
- **Live Restaurant Status Badge** showing open hours (`9:00 AM – 12:00 AM`), weekly Tuesday closure, or scheduled holidays dynamically from the database.
- **Interactive Dish Spotlight Ring** allowing guests to click dishes arranged in a circular showcase to preview photos.
- **Live Menu Explorer** with real-time search by dish name, category tabs (11 categories), **Available only** filter, and client-side pagination.
- **Charging Service Showcase** featuring a visual **SVG Dining Hall Map** (tables `T1–T8` with 2 charging boards per table), pricing cards, and 4-step safety walkthrough.
- **3D Rotating Loyalty Ring** highlighting the progressive stamp card offer (`3 → 5 → 7 → 10`).

### 🍽️ Menu Management Portal (`/admin/menu`)
- Full **CRUD** (Create, View, Edit, Delete) restricted to **Admin** users (`AdminOnly` middleware).
- Search by item name, filter by category, filter by availability (`Available` / `Sold out`), and server-side pagination (`10` items/page).
- Strict validation: required name (max 100), valid category, required description, numeric price (`₹1 – ₹10,000`), optional emoji, and validated image upload (`jpg`, `jpeg`, `png`, `webp`, max 2 MB).
- Public storefront reflects updates immediately.

### 🧾 Reception POS & Billing (`/admin/pos`)
- Table-wise ordering across all available dishes with quantity controls (`0–50`).
- Automatic **5% tax** calculation inside a database transaction (`DB::transaction`).
- Supports **Cash**, **Card**, and **UPI** payment modes.
- Automatically splits each order line item to its corresponding **kitchen section**.
- Shows recently completed orders and a queue of **ready** dishes for reception to mark as **served**.

### 👨‍🍳 Kitchen Display System (`/kitchen`)
- Dedicated portal for **5 kitchen sections** — each chef sees only orders belonging to their assigned section (enforced via `403` check).
- Clean status progression: `pending` → `preparing` → `ready`.

### 🔋 Phone Charging Desk & Security (`/admin/charging` & `/admin/complaints`)
- Reception issues tracked charging sessions with auto-generated token slips (e.g., `CD-0001`).
- **Automatic Free Logic:** First-time phone numbers automatically receive free charging (`First visit`); returning customers can redeem a completed loyalty card (`Stamp reward`).
- Standard rate: **₹40/hour** (rounded up to the nearest hour, minimum 1 hour), with Cash/UPI payment recording on return.
- **Complaints & CCTV Log:** Staff can record missing-device or service complaints linked to charging tokens, track whether CCTV footage has been reviewed (`cctv_checked`), record notes, and mark cases `open` / `resolved`.

### 🎁 Progressive Loyalty Stamp Cards (`/admin/loyalty`)
- Register customers by name and unique 10-digit phone number; search by name or phone.
- **Anti-abuse validation:** Maximum **1 stamp per customer per day**; blocks extra stamps once reward threshold is reached until redeemed.
- **Stamp Audit Log (`stamp_logs`)** records exact stamp dates.
- **Printable Loyalty Card View** (`/admin/loyalty/{customer}/card`) ready to print or hand out at billing.
- One-click **Redeem** resets active stamps to `0` and increments the customer's lifetime `redeemed` counter.

### 🗓️ Leave, Attendance & Holidays (`/leave` & `/admin/holidays`)
- All staff roles can view a **14-day attendance outlook** and apply for leave.
- **Compulsory Attendance Rule:** Enforces a maximum **25% daily leave cap** across all employees so **75% attendance** is always maintained.
- Admin can **approve** or **reject** pending requests (re-validating the 25% cap before approval).
- Admin-managed **Holiday Calendar** automatically updates the public site's open/closed status.

### 📊 Categories, Offers & Reports *(Admin Only)*
- **`/admin/categories`** — All 11 menu categories, mapped kitchen section, and item counts.
- **`/admin/offers`** — 4-phase stamp card schedule with exact start/end dates.
- **`/admin/reports`** — Last 7 days order count & revenue summary plus **Top 5 selling dishes**.

### 🔐 Authentication & Role-Based Access
- Session-based authentication using `Employee ID` + hashed passwords (`Hash::check`).
- Custom middleware stack: `EmpAuth` (session required), `RoleOnly` (`role:reception,employee`, `role:chef`), and `AdminOnly` (admin exclusive).
- **Forgot Password** (`/forgot`) enforces strong password rules (min 6 chars, letter + number + special char `@ $ ! % * # ?`) and logs/emails password-reset notifications.

---

## 🍛 Menu Categories & Kitchen Routing

The database ships with **58 pre-loaded 100% vegetarian dishes** across **11 categories**, automatically routed to **5 kitchen sections**:

| Kitchen Section | Mapped Categories |
| :--- | :--- |
| **Snacks** | `Starters`, `Snacks` |
| **Tea & Coffee** | `Coffee`, `Tea`, `Drinks` |
| **Chinese** | `Chinese`, `Soups` |
| **Punjabi** | `Main Course`, `Breads`, `Desserts` |
| **Italian & Pizza** | `Italian` |

---

## 🎟️ Loyalty Stamp Reward Phases

Starting **`01 Dec 2026`**, the required stamp milestone advances automatically every **3 months**:

| Phase | Period | Reward Requirement |
| :--- | :--- | :--- |
| **Phase 1** | 01 Dec 2026 – 28 Feb 2027 | **3 stamps** = 1 free plate + free phone charging |
| **Phase 2** | 01 Mar 2027 – 31 May 2027 | **5 stamps** = 1 free plate + free phone charging |
| **Phase 3** | 01 Jun 2027 – 31 Aug 2027 | **7 stamps** = 1 free plate + free phone charging |
| **Phase 4** | 01 Sep 2027 – 30 Nov 2027 | **10 stamps** = 1 free plate + free phone charging |

---

## 🔐 Default Demo Accounts

These accounts are created automatically by the database migrations for evaluation and testing:

| Role | Employee ID | Password | Assigned Section / Access |
| :--- | :--- | :--- | :--- |
| **Admin** | `EMP001` | `Admin@123` | Full access (all portals, Menu CRUD, Reports, Holidays, Leave approval) |
| **Employee** | `EMP002` | `Emp@123` | Dashboard, Menu view, Holidays, Complaints, Leave |
| **Reception** | `REC001` | `Emp@123` | Dashboard, POS, Charging Desk, Loyalty Cards, Complaints, Leave |
| **Chef** | `CHF001` | `Emp@123` | Kitchen Display — `Tea & Coffee` |
| **Chef** | `CHF002` | `Emp@123` | Kitchen Display — `Snacks` |
| **Chef** | `CHF003` | `Emp@123` | Kitchen Display — `Chinese` |
| **Chef** | `CHF004` | `Emp@123` | Kitchen Display — `Punjabi` |
| **Chef** | `CHF005` | `Emp@123` | Kitchen Display — `Italian & Pizza` |

> **Security Note:** Change all default credentials before real-world production use with:
> ```bash
> php artisan staff:password EMP001 YourStrong@Pass1
> ```

---

## 🛠️ Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend** | PHP `^8.3`, Laravel `^13.17`, Eloquent ORM, Blade Templates |
| **Database** | SQLite (default) / MySQL compatible |
| **Frontend** | HTML5, Custom CSS (`public/css/app.css`), Vanilla JavaScript (`theme.js`, `pager.js`, `meter.js`), Inline SVG Graphics |
| **Auth & Security** | Session Auth, Custom Middleware (`EmpAuth`, `RoleOnly`, `AdminOnly`), CSRF Protection, Bcrypt Password Hashing |
| **Testing & Quality** | PHPUnit `^12.5`, Laravel Pint |
| **Hosting** | Render (Web Service) |

---

## 🗂️ Project Structure

```text
Celestial-Dynasty/
├── app/
│   ├── Console/Commands/
│   │   ├── FetchPhotos.php          # Downloads Wikipedia dish & hotel photos
│   │   └── StaffPassword.php        # CLI command to reset staff passwords
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php      # Dashboard, holidays, loyalty cards & stamps
│   │   │   ├── AuthController.php       # Login, logout, password reset
│   │   │   ├── ChargingController.php   # Token charging sessions & billing
│   │   │   ├── ChefController.php       # Section-based kitchen display
│   │   │   ├── ComplaintController.php  # Missing-device & CCTV complaint desk
│   │   │   ├── LeaveController.php      # Leave requests & 25% cap enforcement
│   │   │   ├── MenuController.php       # Menu CRUD, validation, image upload
│   │   │   ├── OrderController.php      # Reception POS & kitchen order routing
│   │   │   ├── ReportController.php     # Categories, offer phases, sales reports
│   │   │   └── SiteController.php       # Public restaurant storefront
│   │   └── Middleware/
│   │       ├── AdminOnly.php
│   │       ├── EmpAuth.php
│   │       └── RoleOnly.php
│   └── Models/
│       ├── ChargeSession.php
│       ├── Complaint.php
│       ├── Customer.php
│       ├── Employee.php
│       ├── Holiday.php
│       ├── Leave.php
│       ├── MenuItem.php
│       ├── Order.php
│       ├── OrderItem.php
│       └── StampLog.php
├── database/
│   ├── menu_data.php                # 58 pre-configured vegetarian dishes
│   └── migrations/                  # Schema + initial data migrations
├── public/
│   ├── css/app.css                  # Light/Dark theme & animations
│   ├── images/logo.png              # Brand logo
│   ├── js/                          # theme.js, pager.js, meter.js
│   └── uploads/                     # Dish photos, hotel photos & credits.txt
├── resources/views/
│   ├── admin/                       # Dashboard, menu CRUD, POS, charging, loyalty, card, reports, complaints, holidays
│   ├── auth/                        # Login & forgot password views
│   ├── layouts/admin.blade.php      # Shared staff layout
│   ├── pagination/cd.blade.php      # Custom pagination view
│   ├── partials/                    # Theme switcher & dish picture helper
│   ├── site/index.blade.php         # Public storefront
│   ├── kitchen.blade.php            # Chef kitchen display
│   └── leave.blade.php              # Staff leave & attendance view
├── routes/web.php                   # All web routes & role guards
└── tests/Feature/                   # AuthTest, PortalTest, PhotosFetchTest
```

---

## 🧭 Route Overview

| Group | Method & Path | Access | Description |
| :--- | :--- | :--- | :--- |
| **Public** | `GET /` | Everyone | Restaurant storefront, menu, charging & loyalty showcase |
| **Auth** | `GET\|POST /login`, `GET\|POST /forgot`, `POST /logout` | Everyone | Employee ID login, password reset, logout |
| **Leave** | `GET\|POST /leave` | All Staff | View 14-day attendance & submit leave request |
| **Leave** | `POST /leave/{leave}/decide` | Admin | Approve or reject pending leave |
| **Kitchen** | `GET /kitchen`, `POST /kitchen/{item}/status` | Chef / Admin | View section queue & update `preparing` / `ready` |
| **Staff** | `GET /admin`, `GET /admin/menu`, `GET /admin/holidays`, `GET\|POST /admin/complaints`, `POST /admin/complaints/{complaint}` | Reception / Employee / Admin | Dashboard, menu view, holidays, complaint & CCTV desk |
| **Reception** | `GET\|POST /admin/pos`, `POST /admin/pos/{item}/serve` | Reception / Admin | Create orders & mark ready items as served |
| **Reception** | `GET\|POST /admin/charging`, `POST /admin/charging/{charge}/finish`, `POST /admin/charging/{charge}/pay` | Reception / Admin | Manage token charging sessions & payments |
| **Reception** | `GET\|POST /admin/loyalty`, `GET /admin/loyalty/{customer}/card`, `POST /admin/loyalty/{customer}/stamp`, `POST /admin/loyalty/{customer}/redeem` | Reception / Admin | Loyalty cards, printable view, stamps & reward redemption |
| **Admin** | `resource /admin/menu` *(except index, show)* | Admin | Create, edit, update, delete menu items |
| **Admin** | `GET /admin/categories`, `GET /admin/offers`, `GET /admin/reports` | Admin | Categories, offer schedule & 7-day sales reports |
| **Admin** | `POST /admin/holidays`, `DELETE /admin/holidays/{holiday}`, `DELETE /admin/loyalty/{customer}` | Admin | Manage holidays & remove customer records |

---

## 🗄️ Database Schema Overview

| Table | Purpose |
| :--- | :--- |
| `employees` | Staff credentials (`emp_id`, hashed `password`), `name`, `role`, and chef `section` |
| `menu_items` | Dish name, category, description, price, availability, emoji, and photo filename |
| `orders` | Table orders, summary text, tax-inclusive total (5% GST), payment mode (`Cash`/`Card`/`UPI`) |
| `order_items` | Line items routed to kitchen `section` with live status (`pending`/`preparing`/`ready`/`served`) |
| `charge_sessions` | Phone charging tokens (`CD-0001`), phone/device info, duration, free reason, amount, payment status |
| `complaints` | Missing-device or service complaints, linked token, `cctv_checked`, notes, status |
| `customers` | Loyalty card holders with unique 10-digit phone, active `stamps`, `redeemed` count, `last_visit` |
| `stamp_logs` | Daily audit log of every issued stamp per customer |
| `leaves` | Employee leave date ranges, reason, and status (`pending`/`approved`/`rejected`) |
| `holidays` | Scheduled restaurant closure dates driving the public open/closed banner |

---

## ⚙️ Local Installation & Setup

### Prerequisites
- **PHP** `8.3+` (with `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`)
- **Composer** `2.x`
- *(Optional)* **Laragon** on Windows for quick local PHP/Apache hosting

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/miral-dhankecha/WADUP-PROJECT.git
   cd WADUP-PROJECT
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.)*

4. **Create SQLite database & run migrations**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```
   *(On Windows PowerShell: `New-Item -ItemType File database\database.sqlite`)*

   > All **58 menu items**, **8 staff accounts** (Admin, Employee, Reception, 5 Chefs), and **sample holidays** are automatically inserted by the migrations!

   **Using MySQL instead?** Update `.env` before running `php artisan migrate`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=celestial_dynasty
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```
   Open in your browser:
   - Public website: `http://127.0.0.1:8000`
   - Staff login: `http://127.0.0.1:8000/login`

---

## 🧰 Useful Artisan Commands

| Command | Description |
| :--- | :--- |
| `php artisan staff:password <emp_id> <new_password>` | Reset any staff member's password in the active `.env` database |
| `php artisan photos:fetch` | Fetch missing menu dish photos from Wikipedia into `public/uploads/` |
| `php artisan photos:fetch --hotels` | Re-download hotel gallery photos into `public/uploads/` |
| `php artisan test` | Run the PHPUnit feature & unit test suite |

---

## 🧪 Testing

The repository includes automated PHPUnit tests under `tests/Feature/`:
- **`AuthTest.php`** — Login, logout, role redirection, and password reset rules.
- **`PortalTest.php`** — Menu CRUD, POS order routing, kitchen updates, charging desk, loyalty cards, and leave cap checks.
- **`PhotosFetchTest.php`** — Photo fetcher command behavior with mocked HTTP responses.

Run the test suite with:
```bash
php artisan test
```

---

## 🚀 Deployment (Render)

When deploying to [Render](https://render.com) as a Web Service:
1. Connect the GitHub repository: `https://github.com/miral-dhankecha/WADUP-PROJECT`.
2. Configure environment variables:
   ```env
   APP_NAME="Celestial Dynasty"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=<generated-base64-key>
   APP_URL=https://restaurant-menu-management-system-0j24.onrender.com
   DB_CONNECTION=sqlite
   ```
   *(Or point `DB_CONNECTION` to a managed MySQL/PostgreSQL database for persistent production storage.)*
3. Ensure the web server points to the `public/` directory and migrations are executed (`php artisan migrate --force`).
4. Replace default staff passwords using `php artisan staff:password`.

---

## 📝 Attribution

- Food and hotel photographs stored in `public/uploads/` are fetched via Wikipedia using the built-in `php artisan photos:fetch` command; source attributions are logged in [`public/uploads/credits.txt`](public/uploads/credits.txt).
- Restaurant contact placeholder shown in the storefront view can be customized at the top of `resources/views/site/index.blade.php` (`$info`).

---

## 👨‍💻 Author & Academic Details

- **Author:** Miral Dhankecha — [@miral-dhankecha](https://github.com/miral-dhankecha)
- **Institution:** Marwadi University, Rajkot, Gujarat
- **Subject:** Web Application Development Using Laravel (WADUL / WADUP)
- **Project:** Celestial Dynasty — Restaurant Menu Management System
- **Live Demo:** [https://restaurant-menu-management-system-0j24.onrender.com/](https://restaurant-menu-management-system-0j24.onrender.com/)

---

<div align="center">

If you found this project useful or interesting, please give it a ⭐ on GitHub!

</div>
