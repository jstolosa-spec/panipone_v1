# PanipOne — Barangay Management System (PHP + MySQL)

A production-ready Barangay Management System for Barangay Panipuan: resident
registry, document requests, blotter / incident tracking, IoT facial-recognition
attendance, local service marketplace, and an optional Gemini-powered chatbot.

Originally prototyped as a React + Node + SQLite app, the codebase has been
rewritten as a self-contained **PHP 7.4+ / MySQL 5.7+** application using PDO
prepared statements, session-based authentication, CSRF protection, and a
minimal MVC structure with no external Composer dependencies.

## Features

- **Login** with role-based access (admin, captain, secretary, tanod, kagawad, resident)
- **Dashboard** with live KPIs (residents, pending documents, active blotters), weekly attendance trend, and demographics
- **Residents registry** with search and creation form (voter, senior, PWD, solo-parent flags)
- **Document requests** (clearance, residency, indigency, business) with status workflow
- **Blotter / incident management** with status updates
- **Service marketplace** filterable by category, joined to resident providers
- **IoT attendance log** with a JSON endpoint suitable for ESP32-CAM clients
- **Optional Gemini AI chatbot** (server-side proxy; gracefully disabled when no API key is set)

## Project layout

```
.
├── public/             ← web root (Apache DocumentRoot)
│   ├── index.php       ← front controller
│   ├── .htaccess       ← rewrite rules + security headers
│   └── assets/
│       ├── css/styles.css
│       └── js/app.js
├── app/
│   ├── bootstrap.php
│   ├── Database.php    ← PDO + auto-seed
│   ├── Auth.php
│   ├── Validator.php
│   ├── Router.php
│   ├── Helpers.php
│   ├── _helpers_functions.php
│   └── Controllers/
├── views/              ← server-rendered templates
├── config/
│   └── config.example.php
├── sql/schema.sql
└── README.md
```

## Requirements

- PHP **7.4** or newer (tested up to PHP 8.3) with `pdo_mysql`, `curl`, and `json` enabled
- MySQL **5.7+** or MariaDB **10.3+**
- Apache with `mod_rewrite` (the included `.htaccess` files), or nginx with an
  equivalent rewrite rule

## Installation

1. **Clone** the repository to your web server.
2. **Create the database** and import the schema:

   ```sh
   mysql -u root -p -e "CREATE DATABASE panipone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p panipone < sql/schema.sql
   ```

3. **Configure** the application:

   ```sh
   cp config/config.example.php config/config.php
   $EDITOR config/config.php   # set DB credentials, optionally a Gemini API key
   ```

4. **Point the web root** at the `public/` directory (recommended). If you must
   serve the project from the repository root, the top-level `.htaccess`
   automatically redirects requests into `public/`.

5. **Visit** `http://localhost/` (or wherever you configured the vhost). On the
   first request the application seeds default users, sample residents, and
   service listings.

### Local development with the PHP built-in server

```sh
php -S 0.0.0.0:8000 -t public public/index.php
```

Then browse to `http://localhost:8000/`.

## Default accounts

| Role      | Email                     | Password       |
|-----------|---------------------------|----------------|
| Admin     | admin@panipuan.gov        | admin123       |
| Captain   | captain@panipuan.gov      | captain123     |
| Secretary | secretary@panipuan.gov    | secretary123   |
| Tanod     | tanod@panipuan.gov        | tanod123       |
| Kagawad   | kagawad@panipuan.gov      | kagawad123     |
| Resident  | resident@panipone.ph      | resident123    |

**Change these credentials before deploying to production.**

## Security notes

- All SQL is executed via **PDO prepared statements** — no string concatenation.
- **CSRF tokens** protect every state-changing form and JSON endpoint.
- **Sessions** are configured with `HttpOnly`, `SameSite=Lax`, and the `Secure`
  flag when HTTPS is detected; the session ID is regenerated on login.
- **Passwords** are stored with `password_hash` using bcrypt and rehashed
  transparently when the algorithm cost changes.
- **Output escaping** is performed in views via the global `e()` helper.
- **Input validation** uses a small rule-based `App\Validator` that runs before
  any database write.
- **Security headers** (`X-Frame-Options`, `X-Content-Type-Options`,
  `Referrer-Policy`, `Permissions-Policy`) are sent from `public/.htaccess`.

## API endpoints (JSON)

| Method | Path                       | Auth         | Description                          |
|--------|----------------------------|--------------|--------------------------------------|
| GET    | `/api/health`              | none         | Liveness probe                       |
| GET    | `/api/stats`               | session      | Dashboard counters and chart data    |
| GET    | `/api/services`            | none         | Active service listings              |
| GET    | `/api/announcements`       | none         | Latest announcements                 |
| GET    | `/api/attendance/logs`     | role-gated   | Recent attendance log entries        |
| POST   | `/api/iot/attendance`      | CSRF + body  | Log a punch-in / punch-out event     |
| POST   | `/api/ai/chat`             | session+CSRF | Proxy a prompt to Gemini             |

## License

This project is released for educational and operational use by Barangay
Panipuan. Adapt freely.
