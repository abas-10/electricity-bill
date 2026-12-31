# Electricity Bill System
helped us by claude ai


Web Application Development (PHP & MySQL) group project
Class CA23s, Faculty of Computer Science & IT, Jamhuriya University of Science & Technology

## Group members

1. Abas Said Hassan
2. Abdisalam Ibrahim Abubakar
3. Abdullahi Ahmed Farah

## Project description

This website manages monthly electricity bills. Visitors can read the public pages and create an
account. The admin gives each customer a meter and enters the meter reading every month. The system
calculates the bill, and customers log in to see their own bills.

    units = current reading - previous reading
    total = units x price per unit (1.50)

## Main features

- Public home page with header, navigation, left sidebar, content and footer. The text comes from the database
- Registration with validation and profile picture
- Login with remember me (cookie), sign up and forgot password
- Dashboard with insert, update and delete for users, customers, bills and website pages
- Two user types: admin and user. Each page checks the user type
- The session expires after 5 minutes of no activity
- Logout destroys the session and the cookies

## How to run

1. Install XAMPP and start Apache and MySQL.
2. Copy the project folder into `htdocs` and name it `electricity-bill`.
3. Open `http://localhost/phpmyadmin`, click Import and choose `database.sql`.
4. Open `http://localhost/electricity-bill`.
5. Login as admin: username `admin`, password `admin123`.

To upload pictures, the web server must be able to write in the `uploads` folder.

The project uses the SQL function `PASSWORD()`, so it needs MariaDB (included in XAMPP), not MySQL 8.

## Database tables

| Table | Content |
|---|---|
| users | Accounts: name, sex, username, password, phone, email, picture, type, status |
| customers | The meter number, address and last reading of each customer |
| bills | One bill per customer per month |
| pages | Text of the public website |
| settings | Website name, footer and price per unit |

## Files

| File | Job |
|---|---|
| index.php | Public home page |
| register.php, login.php, forgot.php | Account pages |
| dashboard.php | Control panel |
| users.php, customers.php, bills.php, pages.php | Admin pages |
| config.php | Database connection |
| session.php, check.php, check_admin.php | Session, login check and admin check |
| auth.php | Register, login, forgot password, logout |
| api.php | Receives the dashboard actions and returns JSON |
| functions/ | The SQL functions of each table |
| head.php, menu.php, user_fields.php | Parts shared by many pages |
| css/style.css | All styles |
| js/ | jQuery and our own script |
| uploads/ | Profile pictures |
| database.sql | The database |
