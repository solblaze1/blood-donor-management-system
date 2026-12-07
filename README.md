# Blood Donor Management System (Redesigned)

A complete redesign of the Blood Donor Management System — same functional scope
(Admin module + Donor module) as the original project write-up, rebuilt with a
clean folder structure, secure authentication, and a modern UI.

## What changed from the original project
- **Full UI/UX redesign**: new design system (typography, color, layout), responsive
  sidebar dashboards for Admin and Donor, redesigned public landing page and login screens.
- **Restructured codebase**: pages grouped by module (`admin/donors`, `admin/blood`,
  `admin/campaigns`, `admin/announcements`, `donor/...`) instead of one flat `pages/` folder,
  with shared header/sidebar/footer includes instead of copy-pasted markup.
- **Security fixes**: all queries now use prepared statements (the original used raw,
  partially-escaped SQL), and passwords are hashed with `password_hash()` instead of
  stored in plain text.
- **Bug fix**: donor login previously referenced a non-existent `user_id` column and
  could never succeed — this is fixed.
- **Removed**: the unused/duplicate `users` table and the old, disconnected `home.php`
  dashboard that weren't part of the documented modules.
- **Preserved**: every feature described in the project scope — donor management,
  blood collection records, campaigns, announcements, the admin dashboard summary
  (now a live chart), and donor self-service blood donation logging.

## Requirements
- XAMPP (Apache + MySQL/MariaDB + PHP 8+)
- A browser with an internet connection (Bootstrap, icons and fonts load from a CDN,
  same as the original project)

## Setup (XAMPP)
1. Copy the entire `blood-donor-system` folder into `C:\xampp\htdocs\` (Windows) or
   `/Applications/XAMPP/htdocs/` (Mac).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Click **Import**, choose `database/blood_donor_system.sql`, and click **Go**.
   This creates the `blood_donor_system` database with all tables and demo data.
5. Visit `http://localhost/blood-donor-system/` in your browser.

If your MySQL root user has a password, update `config/database.php` accordingly.

## Configuration and initial setup

For security, real hosting credentials, donor records, uploaded profile photos, and default demo login credentials are not included in this public repository.

1. Copy `config/database.example.php` to `config/database.php`.
2. Enter your own local database connection details in `config/database.php`.
3. Import `database/blood_donor_system.sql` into your local MySQL/MariaDB server.
4. Create an administrator account with a securely generated password hash before using the admin portal.

Never commit `config/database.php`, real donor information, uploaded profile photos, or API/email credentials.

## Folder structure
```
blood-donor-system/
├── index.php                 Public landing page
├── config/database.php       Single database connection
├── includes/                 Shared layout, auth guards, helper functions
├── assets/css, assets/js     Design system + shared scripts
├── database/                 SQL schema + seed data to import
├── admin/
│   ├── login.php, logout.php, dashboard.php
│   ├── donors/                Add / view / edit / delete donors
│   ├── blood/                 Log / view / edit / delete collection records
│   ├── campaigns/             Create / view / edit / delete campaigns
│   └── announcements/         Create / view / edit / delete announcements
└── donor/
    ├── login.php, logout.php, dashboard.php
    ├── donate.php              Self-service donation logging
    ├── blood-stock.php         View current blood stock
    ├── campaigns.php           View campaigns
    └── announcements.php       View announcements
```

## Modules (matching the original project scope)
**Admin module** — manage donor records, log and manage blood collection records,
create/manage campaigns and announcements, and view a dashboard summarising totals
and blood availability by group.

**Donor module** — log in with admin-issued credentials, log a personal donation,
view current blood stock, and browse campaigns and announcements.
