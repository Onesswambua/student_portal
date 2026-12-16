=====================================================================
 UNIVERSITY STUDENT INFORMATION MANAGEMENT PORTAL
=====================================================================
A web-based application that lets a university department manage
student information, academic programmes and student enquiries.
Built with PHP, MySQL, HTML and CSS.


---------------------------------------------------------------------
 STUDENT DETAILS
---------------------------------------------------------------------
Name                : Onesmus Wambua
Registration Number : c026-01-0926/2025
Programme           : BSc Computer Science (Year 2.2)
Institution         : Dedan Kimathi University of Technology
Unit / Course       : Integrated Semester Project
Email               : onesmus.wambua25@students.dkut.ac.ke
Date                : 16 December 2026


---------------------------------------------------------------------
 PROJECT DESCRIPTION
---------------------------------------------------------------------
The portal gives a university department one place to register
students, store their records and receive their enquiries.
There are two kinds of user:

  STUDENT        - registers, logs in, views a personal dashboard,
                   updates their own details and sends enquiries
                   to the department.

  ADMINISTRATOR  - views every student record, searches and filters
                   records, edits or deletes students, and reads
                   all enquiries.


---------------------------------------------------------------------
 FEATURES AND WHERE THEY ARE IMPLEMENTED
---------------------------------------------------------------------
 1. Homepage with department information   -> index.php
 2. Navigation menu connecting pages       -> header.php
 3. Student registration form              -> register.php
 4. Student login and logout               -> login.php, logout.php
 5. Student dashboard                      -> dashboard.php
 6. Student records management             -> students.php
 7. Search and retrieve student records    -> students.php
                                              (search box + filter)
 8. Update student information             -> edit_student.php
 9. Delete student records                 -> delete_student.php
10. Display information in HTML tables     -> index.php, dashboard.php,
                                              students.php, enquiry.php
11. CSS styling and responsive design      -> style.css
12. Session management                     -> config.php, login.php,
                                              logout.php
13. PHP integrated with MySQL              -> config.php and all pages
                                              that use $db
14. Basic security controls                -> see SECURITY CONTROLS
15. Deployment on a web server             -> see DEPLOYMENT


---------------------------------------------------------------------
 TECHNOLOGIES USED
---------------------------------------------------------------------
- PHP 8 (MySQLi with prepared statements)
- MySQL / MariaDB
- HTML5 and CSS3 (flexbox, grid, media queries)
- Apache web server (XAMPP for local development)
- phpMyAdmin for database management


---------------------------------------------------------------------
 PROJECT STRUCTURE
---------------------------------------------------------------------
student_portal/
  index.php            Homepage and programmes table
  register.php         Student registration form
  login.php            Login form and authentication
  logout.php           Ends the session
  dashboard.php        Student / admin dashboard
  students.php         Admin: list, search and filter records
  edit_student.php     Update a student's information
  delete_student.php   Admin: delete a student (POST only)
  enquiry.php          Submit and view enquiries
  config.php           Database connection, sessions, helper functions
  header.php           Shared page top and navigation menu
  footer.php           Shared page bottom
  style.css            Styling and responsive layout
  database.sql         Database structure and sample programmes
  .htaccess            Apache security rules
  README.txt           This file


---------------------------------------------------------------------
 DATABASE DESIGN
---------------------------------------------------------------------
Database name: student_portal   (3 tables)

PROGRAMMES  - the courses offered by the department
    id, name, duration_years

STUDENTS    - every registered user (students and administrators)
    id, reg_no, full_name, email, phone, programme_id,
    year_of_study, password_hash, role, created_at

ENQUIRIES   - messages sent by students to the department
    id, student_id, subject, message, created_at

Relationships:
  students.programme_id -> programmes.id
      (a student belongs to one programme)
  enquiries.student_id  -> students.id
      (deleting a student also deletes their enquiries)


---------------------------------------------------------------------
 HOW THE SYSTEM WORKS
---------------------------------------------------------------------
1. VISITING THE SITE
   index.php shows information about the department and the list
   of programmes read from the database.

2. REGISTRATION
   A student fills in register.php. The input is validated in the
   browser and again on the server. The password is hashed with
   password_hash() before it is saved, and the account is created
   with the role "student".

3. LOGIN
   login.php finds the user by email and checks the password with
   password_verify(). On success a session is started, the session
   ID is regenerated, and the user's ID, name and role are stored
   in $_SESSION.

4. DASHBOARD
   dashboard.php is available only to logged-in users. It shows the
   user's profile and recent enquiries. Administrators also see the
   total number of students.

5. STUDENT RECORDS (ADMIN)
   students.php lists all students in an HTML table. The search box
   matches name, registration number or email, and the dropdown
   filters by programme.

6. UPDATING A RECORD
   edit_student.php loads a student's details into a form.
   Administrators can edit any student, but a student can edit only
   their own record.

7. DELETING A RECORD
   The Delete button in students.php sends a POST request to
   delete_student.php after a confirmation prompt. Only
   administrators can do this, and an administrator cannot delete
   their own account.

8. ENQUIRIES
   Students send a subject and message through enquiry.php.
   Students see their own enquiries; administrators see all of them.

9. LOGOUT
   logout.php clears the session data and cookie and returns to the
   login page.


---------------------------------------------------------------------
 SECURITY CONTROLS
---------------------------------------------------------------------
- SQL injection : every query uses prepared statements with bound
                  parameters.
- Passwords     : stored only as hashes, never as plain text.
- XSS           : all output is escaped with htmlspecialchars().
- CSRF          : every form carries a secret token that is checked
                  on submission.
- Sessions      : session ID regenerated at login, HttpOnly and
                  SameSite cookies, 30-minute inactivity timeout.
- Access control: pages check whether the user is logged in and
                  whether they are an admin.
- Brute force   : login is locked for 5 minutes after 5 failed
                  attempts.
- Validation    : forms are validated in the browser and on the
                  server.
- File protection: .htaccess blocks directory listing and direct
                  access to config.php, header.php, footer.php and
                  .sql files.


---------------------------------------------------------------------
 INSTALLATION (LOCAL, XAMPP)
---------------------------------------------------------------------
1. Install XAMPP and start Apache and MySQL in the control panel.

2. Copy the project folder to:
       C:\xampp\htdocs\student_portal\

3. Open http://localhost/phpmyadmin, click the Import tab, choose
   database.sql and click Import. (You can also paste its contents
   into the SQL tab.)

4. Open config.php and check the database settings. XAMPP defaults:
       DB_HOST = localhost
       DB_USER = root
       DB_PASS = (empty)
       DB_NAME = student_portal

5. Visit http://localhost/student_portal/

CREATING AN ADMINISTRATOR ACCOUNT
  a) Register a normal account through the site.
  b) In phpMyAdmin, open the student_portal database, click the SQL
     tab and run:
         UPDATE students SET role = 'admin'
         WHERE email = 'your@email.com';
  c) Log out and log in again. The "Student Records" link now
     appears in the menu.


---------------------------------------------------------------------
 DEPLOYMENT TO A WEB SERVER
---------------------------------------------------------------------
1. Create a MySQL database and user on the hosting control panel.
2. Import database.sql using the host's phpMyAdmin.
3. Edit config.php with the host's database name, username and
   password.
4. Upload all files to the public web folder (usually public_html)
   using FTP or SFTP.
5. Enable HTTPS on the domain.
6. Delete database.sql from the server once the import is done.



---------------------------------------------------------------------
 TESTING
---------------------------------------------------------------------
Test                                    Expected result
--------------------------------------  ------------------------------
Register with valid details             Account created, goes to login
Register with a weak password           Rejected with an error message
Register with a duplicate email         "Already registered" error
Login with correct details              Dashboard opens
Login with a wrong password             Error shown, access denied
Open dashboard.php while logged out     Redirected to login
Student opens students.php              "Access denied"
Admin searches for a student            Matching rows displayed
Admin edits a student                   Record updated
Admin deletes a student                 Record removed
Open config.php in the browser          403 Forbidden
Resize the browser to phone width       Menu collapses, tables scroll

Challenges encountered and solutions
-------------------------------------- 
The CSS did not load, so the pages showed as plain black and white. The path in header.php did not match where style.css was saved. I moved the file to the project folder, changed the link to href="style.css", and refreshed with Ctrl + F5 to clear the cache.

Conclusion
----------------------
The project produced a working web portal for managing student information. Students can register, log in and update their details. An administrator can search, edit and delete records and read enquiries. PHP and MySQL were integrated using prepared statements, and the site includes session management, password hashing, CSRF protection and role-based access control. The CSS gives a responsive layout that works on both desktop and mobile screens. The project showed how the front end, back end and database work together, and why security has to be built in from the start.
