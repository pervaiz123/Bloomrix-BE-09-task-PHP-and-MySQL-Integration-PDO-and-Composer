# BE09 — PHP and MySQL Student Management System

A database-driven student management application built with PHP, MySQL, PDO, prepared statements, transactions, and Composer PSR-4 autoloading.

## Features

- Register students.
- View all student records.
- Edit student information.
- Delete student records.
- Search students by name, email, or admission number.
- Generate unique admission numbers.
- Validate submitted information.
- Use PDO for database connectivity.
- Use prepared statements for database operations.
- Handle database and validation exceptions.
- Use transactions for related database operations.
- Store database credentials in an environment file.
- Use Composer PSR-4 autoloading.
- Protect forms with CSRF tokens.

## Requirements

- PHP 8.1 or later.
- MySQL 8.0 or later.
- Composer.
- PHP PDO extension.
- PHP PDO MySQL extension.
- A modern web browser.

## Project Structure

```text
BE09/
├── app/
│   ├── Database/
│   │   └── Database.php
│   ├── Exceptions/
│   │   └── StudentValidationException.php
│   ├── Repositories/
│   │   └── StudentRepository.php
│   ├── Services/
│   │   └── StudentService.php
│   ├── Security/
│   │   └── Csrf.php
│   └── bootstrap.php
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── public/
│   ├── index.php
│   └── assets/
│       └── css/
│           └── style.css
├── views/
│   ├── partials/
│   │   ├── header.php
│   │   └── footer.php
│   └── students/
│       ├── index.php
│       ├── form.php
│       └── list.php
├── .env
├── .env.example
├── .gitignore
├── composer.json
└── README.md
```
