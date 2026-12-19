# Online Complaint Management System

A simple, modern web application to submit, track, update, and manage campus complaints using a **PHP REST API**, **JSON**, and **MySQL**.

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript (ES6+ Fetch API)
- **Backend:** PHP (RESTful API returning JSON)
- **Database:** MySQL / MariaDB
- **Version Control:** Git & GitHub
- **Local Server:** XAMPP (Apache + MySQL)

## Features
- Submit a new complaint (`POST`)
- View and filter complaints by status (`GET`)
- Update complaint status: Pending / In Progress / Resolved (`PUT`)
- Delete complaints (`DELETE`)
- Input sanitization (XSS protection via `escapeHTML`) and SQL Injection protection (prepared statements)

## Folder Structure
```text
complaint-system/
├── api/
│   ├── db.php              # MySQL database connection
│   └── complaints.php      # REST API (GET, POST, PUT, DELETE)
├── css/
│   └── style.css           # Responsive CSS3 styling
├── js/
│   └── app.js              # Fetch API & dynamic DOM rendering
├── sql/
│   └── schema.sql          # Database and table schema
└── index.html              # Semantic HTML5 UI
