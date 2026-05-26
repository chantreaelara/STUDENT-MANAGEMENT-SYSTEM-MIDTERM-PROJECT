# Student Management System

A simple Laravel-based Student Management System with full CRUD operations.

---

## Requirements

- PHP 8.0 or higher (XAMPP recommended)
- Composer
- XAMPP (MySQL database)
- Git (optional)

---

## Setup Instructions

### Step 1 — Clone the Repository

```bash
git clone https://github.com/chantreaelara/STUDENT-MANAGEMENT-SYSTEM-MIDTERM-PROJECT
cd STUDENT-MANAGEMENT-SYSTEM-MIDTERM-PROJECT
```

---

### Step 2 — Install Dependencies

```bash
composer install
```

---

### Step 3 — Create Environment File

```bash
cp .env.example .env
php artisan key:generate
```

---

### Step 4 — Start XAMPP

1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

---

### Step 5 — Create the Database

1. Go to: http://localhost/phpmyadmin
2. Click "New"
3. Create database: `student_db`

---

### Step 6 — Configure `.env` File

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### Step 7 — Run Migrations

```bash
php artisan migrate
```

---

### Step 8 — Start the Development Server

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

---

## Environment Configuration Checklist

- DB_CONNECTION = mysql
- DB_HOST = 127.0.0.1
- DB_PORT = 3306
- DB_DATABASE = student_db
- DB_USERNAME = root
- DB_PASSWORD = (leave blank for XAMPP)

---

## Features

- View all students
- Add new students
- Edit student records
- Delete students
- Validation (unique email, required age)
- Flash success messages
- Full CRUD operations
- Laravel Resource Controller
- Resource Routing
- Blade templating engine

---