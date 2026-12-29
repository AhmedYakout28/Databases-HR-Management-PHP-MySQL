# Employee & HR Database Management System (PHP + MySQL)

A full-stack **relational HR management web application** built with **PHP (PDO)**, **MySQL**, and **Bootstrap**, supporting complete CRUD operations across employees, departments, email tracking, and marketing enrollment lists, plus CSV import/export.

## Key Modules
- **Employees:** Full CRUD with department and supervising-department `LEFT JOIN` relationships.
- **Departments:** Manage organizational units and supervisory hierarchies.
- **Email Tracking:** Manage employee contact and email records.
- **Marketing Lists:** Enroll, manage, and organize marketing audience members.
- **CSV Import / Export:** Data portability backed by Composer-managed libraries.

## Security & Tech Stack
- **Backend:** PHP 8+, PDO parameterized queries (SQL injection protection)
- **Database:** MySQL / phpMyAdmin (foreign-key relational schema)
- **Frontend:** HTML5, CSS3, Bootstrap

## Setup
1. Create a MySQL database and import the included SQL schema (if provided).
2. Run `composer install` if using the Composer CSV packages.
3. Configure database connection credentials for your local environment (never commit production passwords).
4. Serve the project directory via Apache/XAMPP or PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```

## Team & Attribution
Developed as a **collaborative web & database engineering project**.
- **Ahmed Yakout** — Technical lead & project supervision, schema/architecture oversight, and integration review.
