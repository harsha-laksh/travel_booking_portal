# Stock Brokerage Web Application

A complete web app for stock brokerage registration, login, and user dashboard using HTML, CSS, JavaScript, jQuery, PHP, and MySQL.

## Features
- User Registration with validation
- Login system with session management
- Responsive dashboard/profile page
- Modern UI
- MySQL database integration
- Easy hosting instructions

## Project Structure
```
stock-brokerage-app/
├── index.html
├── register.php
├── login.php
├── profile.php
├── logout.php
├── assets/
│   ├── css/
│   │   └── styles.css
│   ├── js/
│   │   └── scripts.js
│   └── img/
├── database.sql
└── README.md
```

## Setup Instructions

### 1. Database Setup
- Import `database.sql` into your MySQL server to create the database and `users` table.
- Update DB credentials in PHP files as needed.

### 2. Registration
- Go to `/register.php` to create a new account.
- All fields are validated using JavaScript/jQuery.

### 3. Login
- Go to `/login.php` and login with your email and password.
- On success, you are redirected to `/profile.php`.

### 4. Dashboard/Profile
- Shows your registered details in a card layout.
- Includes a logout button.

### 5. Hosting
- Upload all files to your chosen cloud host (see below).
- Create a MySQL database and import `database.sql`.
- Update PHP files with your host's DB credentials.

### 6. Hosting Platforms
- **000webhost**: Free PHP/MySQL hosting. Upload files via File Manager, import DB via phpMyAdmin.
- **InfinityFree**: Free PHP/MySQL hosting. Similar steps as above.
- **Render, CleverCloud, Railway**: Use their documentation for PHP/MySQL deployment.

### 7. Security
- Passwords are hashed before storing.
- Sessions are used for login/logout.

---

## Comments
- All code is commented for easy understanding.
- For any issues, check PHP error logs or browser console.


## Docker Setup

### Prerequisites
- Docker (or Docker Desktop) installed

### First time setup / normal run

From the project root (where `docker-compose.yml` is located), run:

```bash
docker compose up --build
```
```

