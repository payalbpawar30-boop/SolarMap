# ☀️ SolarMap — Rooftop Solar Panel Installer Finder & ROI Calculator

SolarMap helps homeowners estimate savings and Return on Investment (ROI) after
installing rooftop solar panels, and connects them with verified local installers.

## Tech Stack
| Layer      | Technology                                |
|------------|--------------------------------------------|
| Frontend   | HTML5, CSS3, Bootstrap 5, JavaScript        |
| Backend    | Laravel 12 (PHP 8.3+)                       |
| Database   | MySQL                                       |
| Charts     | Chart.js                                    |
| Icons      | Bootstrap Icons                             |
| Deployment | AWS or Local (XAMPP / Laragon)              |

## Core Features
- Modern green-themed landing page with hero section & solar illustration
- ROI Calculator (city, bill, roof area, rate, panel efficiency → capacity, cost,
  savings, CO₂ reduction, payback period, ROI %)
- Animated SVG solar savings gauge
- Chart.js investment-vs-savings graph (20-year projection)
- Installer Finder with search & filters (city, rating, price)
- Full authentication (register/login/logout/profile) with hashed passwords
- Admin panel: manage cities & installers (CRUD), view users, view calculator reports
- Emailed PDF-style HTML report after each calculation
- Admin dashboard with totals, charts, and recent activity
- Fully responsive (desktop / tablet / mobile)

## Folder Structure
```
solarmap/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # Dashboard, City, Installer, User, Report controllers
│   │   │   ├── Auth/             # Login & Register controllers
│   │   │   ├── HomeController.php
│   │   │   ├── CalculatorController.php
│   │   │   ├── InstallerController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Mail/
│   │   └── CalculationReportMail.php
│   └── Models/
│       ├── User.php
│       ├── City.php
│       ├── Installer.php
│       └── Calculation.php
├── bootstrap/app.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── solarmap.sql              # Raw SQL schema + seed data
├── public/
│   ├── css/style.css
│   ├── js/script.js
│   └── index.php
├── resources/views/
│   ├── layouts/ (app.blade.php, admin.blade.php)
│   ├── home.blade.php, about.blade.php
│   ├── calculator/ (index, result, mine)
│   ├── installers/ (index, show)
│   ├── auth/ (login, register)
│   ├── profile/show.blade.php
│   ├── admin/ (dashboard, cities/*, installers/*, users/*, reports/*)
│   └── emails/calculation_report.blade.php
├── routes/web.php, routes/console.php
├── composer.json
├── .env.example
└── README.md
```

## Database Tables
- **users** — id, name, email, password, is_admin
- **cities** — id, city_name, average_sunlight
- **installers** — id, company_name, city_id, phone, address, rating, price
- **calculations** — id, user_id, city_id, monthly_bill, roof_area, system_size,
  annual_savings, roi, payback_period (+ supporting fields)

## ROI Calculation Logic (simplified)
1. `system_size (kW)` = min(roof-area-based capacity, demand-based capacity)
2. `installation_cost` = system_size × cost-per-kW
3. `annual_savings` = annual generation (kWh) × electricity rate
4. `payback_period` = installation_cost ÷ annual_savings
5. `roi` = ((20-year savings − installation cost) ÷ installation cost) × 100
6. `co2_reduction` = annual generation (kWh) × 0.82 kg CO₂/kWh

## Default Accounts (after seeding)
| Role  | Email                | Password   |
|-------|-----------------------|------------|
| Admin | admin@solarmap.test   | Admin@123  |
| User  | demo@solarmap.test    | Demo@123   |

See **INSTALLATION.md** for full setup steps (Laragon/XAMPP local, or AWS).
