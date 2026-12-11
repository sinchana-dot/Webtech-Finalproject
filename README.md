# TechNews - Web Technology Final Project

**Name:** Sinchana HN

**Registration Number:** 24UG00380

**Semester:** 5th Semester, B.Tech

**University:** Chanakya University

## About the project
TechNews is a news website developed using CodeIgniter 4 and MySQL. Users can browse news articles, filter by category, search, register and log in. Administrators can add, edit and delete articles.

## Technologies
PHP, CodeIgniter 4, MySQL, HTML, CSS, Bootstrap and Composer.

## How to run
1. Clone this repository and run `composer install`.
2. Start MySQL and import `database.sql`. This file contains the database structure only.
3. Copy `env` to `.env` and configure the database connection for `tech_news` using your local credentials and the MySQLi driver.
4. Run `php spark serve` and open http://localhost:8080.
5. Create categories and sample articles in the database as needed. Register an account and assign the admin role in the local database if admin access is required.

Private environment files and installed dependencies are excluded from this repository.
