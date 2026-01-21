# Expense Tracker (PHP + MySQL)

**Expense Tracker** is a PHP + MySQL web app to **record income/expenses**, see **recent transactions**, and get **visual insights** (category breakdown + comparisons) from your data.

![Dashboard Screenshot](Home.png)

---

## Overview

Expense Tracker is designed for anyone who wants a simple, local, web-based way to:
- **Log daily expenses and incomes** with categories, dates, and descriptions
- **Understand spending habits** with charts (category-wise, date-wise, income vs expense)
- **Quickly check totals** (income, expense, remaining balance) on a dashboard

It runs in a classic local PHP stack (XAMPP/WAMP/LAMP) using a MySQL database named `expense_tracker`.

---

## Tech Stack (Tools Used)

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?logo=apachefriends&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=000)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

Charts are rendered using **CanvasJS** (via CDN) and icons via **Font Awesome**.

---

## What’s Included

- **Landing page**: `index.php`
- **Auth**: `Signup.php`, `login.php`, `LogOut.php`
- **Dashboard**: `Admin.php` (totals + recent transactions + category pie chart)
- **Add Expense/Income**: `Expense.php`, `Income.php` → `Add.php`
- **History (AJAX + filters)**: `Expense_History.php` → `AddHistory.php`
- **Statistics (charts)**: `ExpenseStatistic.php`, `statisticsCharts.php`, `ChartsData.php`, `setcharttype.php`

---

## Key Features

- **User Authentication**
  - Register: `Signup.php`
  - Login: `login.php`
  - Session protection: `tracksession.php`
  - Logout: `LogOut.php`

- **Expense Management**
  - Add expense with category, amount, date, description
  - View recent expenses on the expense screen

- **Income Management**
  - Add income with category, amount, date, description
  - View recent incomes on the income screen

- **Dashboard**
  - Category-wise expense pie chart (Today / Yesterday / Weekly / Monthly / Yearly)
  - Total Income, Total Expense, Remaining balance
  - Recent transactions (combined Expense + Income)

- **History + Filters**
  - Switch between Expense and Income history
  - Sort by Date, Amount (Asc/Desc), Category
  - Uses AJAX (`Expense_History.php` calls `AddHistory.php`)

- **Statistics**
  - Recent totals (bar chart)
  - Income vs Expense comparison (doughnut)
  - Category-wise totals (column chart)
  - Recent Income vs Expense by date (multi-series column)

---

## Project Flow (How it works)

1. Open `index.php` (landing page).
2. Click **Get Started** → `login.php`.
3. On successful login, user is redirected to `Admin.php` (Dashboard).
4. Use sidebar navigation:
   - **Expense** (`Expense.php`) / **Income** (`Income.php`) to add entries (submits to `Add.php`).
   - **Expense History** (`Expense_History.php`) to browse & filter entries.
   - **Statistic** (`ExpenseStatistic.php`) for chart analytics.

---

## Local Setup (XAMPP + phpMyAdmin)

### Prerequisites
- **XAMPP** (Apache + MySQL) or equivalent stack
- **PHP 7.4+** recommended (works on typical XAMPP installs)

### 1) Place the project in your web root

Copy this folder into:
- **XAMPP**: `C:\xampp\htdocs\Expense Tracker`

Then start **Apache** and **MySQL** from XAMPP Control Panel.

### 2) Create the database

Open phpMyAdmin:
- `http://localhost/phpmyadmin`

Create a database named:
- `expense_tracker`

### 3) Import / create tables

This repository includes a starter schema:
- `database/schema.sql`

In phpMyAdmin:
- Select database `expense_tracker`
- Go to **Import**
- Choose `database/schema.sql`
- Click **Go**

### 4) Configure DB connection (if needed)

The connection is in `dbconnect.php`:
- Host: `localhost`
- User: `root`
- Password: *(empty by default on XAMPP)*
- DB: `expense_tracker`

If your MySQL credentials differ, update `dbconnect.php`.

### 5) Run the app

Open:
- `http://localhost/Expense%20Tracker/`

---

## Database Notes

Tables used by the app:
- `users`
- `expense`
- `income`
- `category` (used to display category icons in the UI)

The UI expects the `category.category_icon` column to contain an **HTML snippet** (commonly a Font Awesome `<i ...></i>` tag) for each category.

---

## Libraries

- **CanvasJS**: charts (loaded via CDN on Dashboard/Statistics)
- **Font Awesome**: icons (categories + UI icons)
- **Bootstrap**: responsive UI (local + CDN in some pages)
- **jQuery**: used in some pages/plugins

---

## Repo Structure (high level)

- **Core pages**: `index.php`, `login.php`, `Signup.php`, `Admin.php`
- **Session**: `tracksession.php`, `LogOut.php`
- **CRUD**: `Expense.php`, `Income.php`, `Add.php`
- **History**: `Expense_History.php`, `AddHistory.php`
- **Statistics**: `ExpenseStatistic.php`, `statisticsCharts.php`, `ChartsData.php`, `setcharttype.php`
- **Assets**: `assets/`, `css/`, `Images/`

---

## Security / Production Notes

This is a learning/demo-style project:
- Passwords are currently handled as plain text in the sample implementation.
- If you deploy publicly, switch to `password_hash()` / `password_verify()`, validate inputs, and use prepared statements everywhere.

---

## License

Add your license choice here (MIT / Apache-2.0 / etc.).

