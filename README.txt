INTERNSHIP MANAGEMENT SYSTEM - SETUP

1. Copy the "internship_management" folder into your XAMPP/WAMP htdocs folder.

2. Open phpMyAdmin (localhost/phpmyadmin), select your database
   (or create one), then go to the SQL tab and run database.sql
   to create the "register" and "add_internship" tables with the
   correct columns.

3. Open config.php and set $dbname to the exact name of your database.
   If your MySQL username/password is different from root/(blank),
   update $user and $pass too.

4. Open http://localhost/internship_management/index.php in your browser.

FILES
-----
config.php           - database connection
index.php            - company dashboard (menu)
register.php         - employer registration form -> register table
add_internship.php   - new internship form -> add_internship table
view_internship.php  - lists all posted internships, delete option
edit_internship.php  - modify an internship
css/style.css        - styling
database.sql         - table creation script

TABLE COLUMNS
-------------
register: id, org_name, email, password, first_name, last_name, mobile, reg_date
add_internship: id, company_id (FK -> register.id), internship_name, location, duration, stipend, last_date, posted_by, posted_on
