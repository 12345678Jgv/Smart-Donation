# Smart Donation & Charity Management System (PHP + MySQL)

A compact, executable PHP project that connects donors with NGOs. Includes donor/NGO/admin roles, posting requests, donating, and simple approval flow.

## 🚀 Features
- User roles: donor, NGO, admin
- NGO can post requests (money/food/clothes) with urgency
- Donors can browse requests and donate
- Admin approves NGOs
- Basic impact report placeholder
- Example cron job for reminders

## 🧰 Tech
- PHP 8+ (works with 7.4+ too)
- MySQL 5.7+ / MariaDB
- Plain PHP (no frameworks), mysqli prepared statements
- Sessions-based auth

## 🗄️ Database Setup
1. Create a database (e.g., `donations_db`).
2. Import `database.sql` into your MySQL server.
3. Update DB credentials in `config.php`.

```sql
-- quick start (mysql cli)
CREATE DATABASE donations_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- then import the SQL file
-- mysql -u root -p donations_db < database.sql
```

## ▶️ Run Locally (Windows/Mac/Linux)
1. Install XAMPP or start Apache + MySQL (or use built-in PHP server).
2. Place this folder in your web root (e.g., `htdocs/smart-donation`) **or** run:
   ```bash
   php -S localhost:8000 -t public
   ```
3. Open: http://localhost:8000
4. Login with one of the seed users from the SQL (see below).

### Seed Users (from `database.sql`)
- **Admin**: admin@example.com / `admin123`
- **Donor**: donor@example.com / `donor123`
- **NGO (needs approval by admin before posting)**: ngo@example.com / `ngo123`

> Passwords are hashed on import for quick start.

## 🧪 Quick Flow
1. Login as **admin** → approve the NGO (Users → Approve).
2. Login as **NGO** → Create a request.
3. Login as **donor** → Browse requests and donate.
4. See donations on dashboards.

## 🕒 Background Job (Cron)
- Example script: `cron/send_reminders.php`
- Run via cron (Linux/macOS) or Task Scheduler (Windows):
  ```bash
  # runs every day at 9:00
  0 9 * * * /usr/bin/php /path/to/cron/send_reminders.php
  ```

## 📦 Structure
```
smart-donation/
  ├─ public/                # public web root
  │  ├─ index.php
  │  ├─ login.php
  │  ├─ register.php
  │  ├─ logout.php
  │  ├─ dashboard.php
  │  ├─ requests.php
  │  ├─ create_request.php
  │  ├─ donate.php
  │  ├─ admin.php
  │  └─ assets/style.css
  ├─ lib/
  │  ├─ auth.php
  │  └─ util.php
  ├─ cron/send_reminders.php
  ├─ config.php
  ├─ database.sql
  └─ sample_dashboard.png   # sample output image
```

## ⚠️ Notes
- Minimal validation for brevity; harden before production.
- Don’t forget to change `APP_SECRET` in `config.php`.
- Uses basic styling to keep it simple.
