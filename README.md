# Campus Hub - Academic Management Portal

Campus Hub is a web-based student information and academic management system built for educational institutions to manage student grades, course evaluation, placement eligibility tracking, and academic record archival.

## Project Members
* Ankita Rawat
* Divyanka Prasad
* Divyanshu
* Harsh Agrawal
* Harsh Sachan

## Project Supervisor
* Tejbahadur Sir  

## Features
* **Role-Based Access Control:** Distinct workflows and interfaces for students, faculty members, and system administrators.
* **Academic Marks & CGPA Calculator:** Automated computation of percentages, grade boundaries, cumulative GPAs, and placement drive eligibility.
* **Faculty Grading Console:** Streamlined form interface allowing instructors to submit and revise student subject scores.
* **Secure Document Vault:** Upload and download proxy with MIME validation, randomized storage names, and direct download prevention.
* **Multi-Theme Engine:** Four distinct color palettes (Midnight Indigo, Cherry & Alabaster, Matcha & Cream, and Lavender & Graphite) with both light and dark display modes.
* **Campus Announcements:** Public notice board supporting category filters and search capabilities.
* **System Security:** CSRF token verification, parameterized SQL queries, password hashing, and session timeout controls.

## Tech Stack
* **Frontend:** HTML5, CSS3 (CSS Variables, Flexbox, Grid), JavaScript (Vanilla)
* **Backend:** PHP 8.2+
* **Database:** MariaDB / MySQL

## Prerequisites
Ensure the following tools are installed on your environment before running the project:
* PHP 8.2 or later with `pdo_mysql`, `mbstring`, and `fileinfo` extensions
* MariaDB 10.6+ or MySQL 8.0+
* Web server: PHP Built-in development server (or Apache/Nginx)
* WSL (Ubuntu) if running on a Windows environment

## Installation & Setup
1. **Clone the repository:**
   ```bash
   git clone https://github.com/hars26h/Campushub.git
   cd Campushub
   ```

2. **Configure the database and environment:**
   * Start the MariaDB/MySQL service:
     ```bash
     sudo service mariadb start
     ```
   * Import the database schema:
     ```bash
     mysql -u root -p campushub < sql/schema.sql
     ```
   * Set your database host, user, and password inside `config/config.php`.

3. **Run the application:**
   ```bash
   php -S 0.0.0.0:8000
   ```
   * Access the application by opening `http://localhost:8000` in any web browser.

## Usage
* **Portal Home (`index.php`):** View campus announcements, system feature overviews, and active notices.
* **Student Dashboard (`dashboard.php`):** Log in as a student to check semester marks, CGPA calculations, placement qualification status, and upload academic files.
* **Faculty Console (`enter_marks.php`):** Log in as faculty to grade students across multiple subjects.
* **Admin Dashboard (`admin.php` & `logview.php`):** Manage registered accounts, publish notices, and view system error logs.
* **Theme Customizer:** Select any of the four color palettes and switch between light and dark modes from the top navigation bar.

## License
Distributed under the MIT License. See `LICENSE` for more information.
