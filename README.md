# Lab-5b--SERVER-SIDE-SCRIPTING-PHP---CRUD-FORM

# BIC21203: WEB DEVELOPMENT
# NUR FIORILLA ORNILLA
# A240005
# SECTION 5


### Project Description
This project demonstrates the development of a simple web-based user management system using PHP and MySQL. It allows users to register, log in, view user records, update information, and delete user records.
The project is developed using PHP, HTML, MySQL, and XAMPP.

### Tasks Completed

**Task 1: Create Database**
- Created a MySQL database named `Lab_5b` using phpMyAdmin.

**Task 2: Create Users Table**
- Created a `users` table to store user information such as matric number, name, password, and role.

**Task 3: User Registration**
- Developed a registration form for new users.
- Users can enter their matric number, name, password, and role.

**Task 4: Insert User Data**
- Connected the registration form to the MySQL database.
- Registered user information is stored in the `users` table.

**Task 5: Display User Records**
- Retrieved user information from the database.
- Displayed matric number, name, and access level in a table.

**Task 6: User Login**
- Created a login form for registered users.
- The system checks the user's matric number and password.
- Successful login redirects users to the user records page.
- Incorrect login details display an error message.

**Task 7: Update and Delete Records**
- Added an Update function to modify existing user information.
- Added a Delete function to remove selected user records from the database.


### Project Files

| File | Description |
|---|---|
| `db.php` | Establishes the connection to the MySQL database. |
| `register.php` | Provides the user registration form. |
| `login.php` | Handles user login and authentication. |
| `index.php` | Displays registered user records. |
| `update.php` | Updates existing user information. |
| `delete.php` | Deletes selected user records. |
| `logout.php` | Ends the user's login session. |
| `users.php` | Contains user-related database operations, if used. |
| `style.css` | Provides optional webpage styling. |

### Technologies Used
- **HTML:** Creates the webpage structure and forms.
- **PHP:** Handles server-side processing and CRUD operations.
- **MySQL:** Stores and manages user information.
- **XAMPP:** Provides the local Apache server and MySQL database.
- **phpMyAdmin:** Manages the database and tables.
- **GitHub:** Stores and manages the project source code.

### Conclusion
This lab provides practical experience in developing a PHP and MySQL web application. It demonstrates database connectivity, user registration, login authentication, session management, and CRUD operations (Create, Read, Update, and Delete).
