# WeldTrack — Setup Guide

## Requirements
- PHP 7.x
- MySQL 5.7+ / MariaDB 10.x
- Apache (mod_rewrite enabled) or Nginx
- CodeIgniter 3.x framework files

## Installation Steps

### 1. Download CodeIgniter 3
Download CI3 from https://codeigniter.com/download and extract into this project folder.
The folder structure should look like:
```
welding_tracker/
├── application/        ← (your custom code goes here)
├── system/             ← (CI3 framework — from download)
├── assets/
├── index.php           ← (CI3 entry point — from download)
├── .htaccess
└── database.sql
```

### 2. Import Database
```bash
mysql -u root -p < database.sql
mysql -u root -p welding_tracker < ci_sessions.sql
```

### 3. Configure Database
Edit `application/config/database.php`:
```php
'hostname' => 'localhost',
'username' => 'your_db_user',
'password' => 'your_db_password',
'database' => 'welding_tracker',
```

### 4. Set Base URL
Edit `application/config/config.php`:
```php
$config['base_url'] = 'http://localhost/welding_tracker/';
```

### 5. Set Permissions
```bash
chmod 777 application/cache
chmod 777 application/logs
```

### 6. Enable mod_rewrite (Apache)
Ensure `.htaccess` is in the root and `AllowOverride All` is set in Apache config.

---

## Default Login
| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| supervisor1 | super123 | Supervisor |

---

## Application Features

### Roles & Permissions
| Feature              | Admin | Supervisor | Viewer |
|----------------------|-------|------------|--------|
| Dashboard            | ✓     | ✓          | ✓      |
| Welding Entry        | ✓     | ✓          | ✗      |
| Reports              | ✓     | ✓          | ✓      |
| Masters (CRUD)       | ✓     | ✗          | ✗      |
| User Management      | ✓     | ✗          | ✗      |

### Export Formats
- **Excel**: Server-side export (XLS format via HTML table)
- **PDF**: Client-side PDF using pdfMake library

### DataTables
- Server-side processing (AJAX)
- Search, sort, paginate on server
- Configurable page lengths

---

## File Structure
```
application/
├── config/
│   ├── config.php
│   ├── database.php
│   ├── autoload.php
│   └── routes.php
├── controllers/
│   ├── Auth.php
│   ├── Dashboard.php
│   ├── Masters.php
│   ├── Welding.php
│   └── Reports.php
├── models/
│   ├── Auth_model.php
│   ├── Master_model.php
│   ├── Welding_model.php
│   └── Report_model.php
└── views/
    ├── layouts/
    │   ├── header.php
    │   ├── sidebar.php
    │   └── footer.php
    ├── auth/login.php
    ├── dashboard/index.php
    ├── masters/
    │   ├── machines.php
    │   ├── shifts.php
    │   ├── welders.php
    │   ├── rod_grades.php
    │   ├── roles.php
    │   └── users.php
    ├── welding/index.php
    └── reports/index.php
assets/
└── css/custom.css
```
