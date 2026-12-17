<p align="center"><img src="logo.png" alt="Dalia Alotibi" width="380"></p>

# 📋 FeedbackHub | منصة استبيانات رضا المتدربين

A server-side **PHP + SQLite** web application for training departments. Trainees submit an anonymous course-satisfaction survey, and supervisors see a live dashboard with KPIs, per-course averages, recent comments and a CSV export.

![Dashboard](preview.jpg)

## Features
- 📝 **Survey**: 4 Likert questions (1–5), a course selector and an optional comment, in Arabic with RTL
- 📊 **Supervisor dashboard**: total responses, overall satisfaction, ranking by course, average per question and latest comments
- ⬇️ **CSV export** (UTF-8 BOM, so it opens correctly in Excel / Power BI)
- 🔒 **Security basics**: PDO **prepared statements** (no SQL injection), **CSRF tokens**, output escaping with `htmlspecialchars` (no XSS), server-side validation with `filter_var`, and database `CHECK` constraints

## Project structure
```
public/        ← web root
  index.php    survey form + insert
  admin.php    dashboard + CSV export
  css/style.css  js/app.js  logo-mark.svg
src/
  db.php       PDO connection, helpers, CSRF, config
  schema.sql   table + index
  layout.php   shared header/footer
  seed.php     demo data
data/          SQLite database (git-ignored)
```

## Run locally
```bash
php src/seed.php                 # optional demo data
php -S localhost:8000 -t public  # open http://localhost:8000
```
Requires PHP 8.1+ with `pdo_sqlite`.

> Note: the admin page has no login in this demo. Before real use, add authentication (e.g. `password_hash` / `password_verify` with sessions) or put it behind the institute's SSO.

---
Built by **Dalia Alotibi** · Information Systems
