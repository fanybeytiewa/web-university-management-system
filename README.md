# University System

A PHP and MySQL-based university management system for managing academic data in one place. The project includes CRUD pages for students, teachers, subjects, grades, specialities, and departments, plus search and reporting modules for academic analysis.

## Features

- Student management
- Teacher management
- Subject management
- Grade management
- Speciality and department management
- Search grades by student or subject
- Academic reports and statistics
- Database setup script

## Tech Stack

- PHP
- MySQL
- HTML / CSS
- XAMPP

## Project Structure

- `index1.php` - main dashboard
- `config.php` - database connection
- `create.php` - creates the database and tables
- `students/` - student CRUD pages
- `teachers/` - teacher CRUD pages
- `subjects/` - subject CRUD pages
- `grades/` - grade CRUD pages
- `specialities/` - speciality CRUD pages
- `departments/` - department CRUD pages
- `searches/` - search pages
- `reports/` - report pages
- `assets/` - styles and static assets

## Setup

1. Install XAMPP and start Apache and MySQL.
2. Copy the project folder into `htdocs`.
3. Open `config.php` and make sure the database credentials match your local MySQL setup.
4. Run `create.php` once in the browser to create the `universityDB` database and the required tables.
5. Open `index1.php` in the browser to use the system.

## Database

The default database name is `universityDB`.

## Notes

- The application uses MySQL foreign keys for relationships between entities.
- Some pages expect existing records in related tables, such as specialities, departments, students, and subjects.
