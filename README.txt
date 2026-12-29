CELESTIAL DYNASTY - Restaurant Menu Management System (Laravel 13)  — educational project
SETUP: extract so that C:\laragon\www\Celestial-Dynasty\artisan exists -> Laragon "Start All" -> Laragon Terminal:
   cd C:\laragon\www\Celestial-Dynasty
   START.bat
Website http://127.0.0.1:8000     Staff login http://127.0.0.1:8000/login
(START.bat creates the database restaurant_menu, runs migrations + seeders and starts the server. Safe to run again - data is kept.)

LOGINS (change after first login)
 Admin       EMP001 / Admin@123      -> /admin   (menu, categories, offers, reports, staff, leave approvals, holidays + all reception/kitchen pages)
 Reception   EMP002 / Recep@123      -> /reception (POS orders & billing, charging desk, stamp cards, complaints & CCTV)
 Chefs       Chef@123 : EMP101 Snacks&Starters | EMP102 Tea/Coffee/Drinks | EMP103 Chinese&Soups
                        EMP104 Punjabi&Tandoor | EMP105 Italian&Pizza | EMP106 Desserts   -> /kitchen (own station only)
 Every staff member also has: Leave (apply, 14-day planner), daily Check-in, attendance %.

LEAVE RULE: max 25% of active staff on leave on one day (75% attendance). Admin approves/rejects from Dashboard or Leave Approvals.
Change values in config/celestial.php (leave_cap, rate, tax, info = address/phone, note).

STRUCTURE: app/Http/Controllers/{Admin,Reception,Kitchen,Staff} | Middleware/Role.php | Models | Support/Nav.php
           database/migrations + seeders (58 dishes, staff, holidays) | resources/views/{site,auth,admin,reception,kitchen,staff,partials,pagination}
           public/css/app.css, public/js/{theme,ui}.js | public/uploads (food photos, credits.txt)
