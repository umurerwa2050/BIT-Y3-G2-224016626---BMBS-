
# Bridal Makeup Booking System

## 1. Project Overview

The Bridal Makeup Booking System is a web-based application that helps brides find makeup artists, view makeup services, and make online bookings.

The system supports three user roles: Bride, Artist, and Administrator. Each role has different functionalities to support the booking process and system management.

## 2. Project Objectives

- To make finding makeup artists easier.
- To allow brides to view makeup services and prices.
- To enable online makeup service bookings.
- To allow users to track their booking status.
- To help administrators manage artists, services, and bookings.

## 3. Technologies Used

- **HTML5 and CSS3** – Website structure and design.
- **JavaScript** – Interactive functionality and form validation.
- **PHP** – Server-side processing.
- **MySQL** – Database management.
- **JSON** – Artist-related data.
- **XAMPP** – Local development environment.
- **Visual Studio Code** – Code editor.
- **Git and GitHub** – Version control and project hosting.

## 4. Main System Features

### Bride
- Register and log in.
- View makeup artists and services.
- Make makeup bookings.
- View personal bookings and their status.

### Artist
- Access artist-related booking functionality.
- View and manage assigned bookings.

### Administrator
- Manage bookings.
- Create artist profiles or accounts.
- Manage makeup services.
- Confirm or cancel bookings.

## 5. Project Structure

```text
Bridal_makeup_booking/
│
├── .vscode/settings.json
├── admin/
│   ├── bookings.php
│   ├── create_artist.php
│   └── services.php
├── artist/
│   └── bookings.php
├── auth/
│   ├── login.php
│   └── register.php
├── config/
│   ├── database.php
│   └── csrf.php
├── css/style.css
├── data/artists.json
├── database/
│   ├── schema.sql
│   └── seed.sql
├── images/
├── includes/
│   ├── footer.php
│   └── header.php
├── js/
│   ├── app.js
│   └── validation.js
├── pages/
│   ├── about.html
│   ├── artist.html
│   ├── bookings.php
│   ├── my-bookings.php
│   └── services.html
├── index.html
├── login.php
├── logout.php
├── register.php
├── reset_admin_password.php
├── test_connection.php
└── README.md
```

## 6. Database Design

The project uses a MySQL database named `bridal_beauty`, containing four main tables:

| Table | Purpose |
|---|---|
| users | Stores user accounts and roles |
| artists | Stores makeup artist information |
| services | Stores makeup services and prices |
| bookings | Stores customer booking information and status |

**Booking statuses:** Pending, Confirmed, and Cancelled.

Database files:
- `database/schema.sql` – Creates the database tables and relationships.
- `database/seed.sql` – Inserts sample database records.

## 7. Installation and Setup

1. Install XAMPP.
2. Copy the `Bridal_makeup_booking` folder into `C:\xampp\htdocs`.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin/`.
5. Create or select the database `bridal_beauty`.
6. Import `schema.sql` from the `database` folder.
7. Import `seed.sql` to insert sample records into the empty database.
8. Check the database credentials in `config/database.php`.
9. Open the application using:

`http://localhost/Bridal_makeup_booking/`

**Note:** Import the sample records into an empty database to avoid duplicate entries.

## 8. Demo and Test Accounts

The following accounts are available in the sample database for testing.

### Administrator Account

| Field | Details |
|---|---|
| Name | Test Makeup Artist |
| Email | artist@gmail.com |
| Role | Admin |

### Bride Accounts

| Name | Email | Role |
|---|---|---|
| Test Bride | testbride@gmail.com | Bride |
| Keza Lucie | kezalicie@123gmail.com | Bride |
| Keza Alice | karine50@gmail.com | Bride |
| Test Bride | bride2@gmail.com | Bride |

**Note:** Login passwords are not included in this documentation.

## 9. Security Features

The project includes security-related functionality such as:

- Password hashing and verification.
- Prepared statements for database operations.
- CSRF protection.
- Session management.
- Input validation.
- Output escaping.

## 10. Testing

The following functionalities should be tested:

1. User registration and login.
<img width="959" height="478" alt="image" src="https://github.com/user-attachments/assets/c5d0218d-7c04-40ee-980b-d09492545be6" />

2.  Invalid login credentials.
  <img width="953" height="461" alt="image" src="https://github.com/user-attachments/assets/c3931ca4-9b03-4e10-b019-8dea9ce4a1e4" />
3. User logout.

4. Viewing makeup artists.
<img width="948" height="482" alt="image" src="https://github.com/user-attachments/assets/b9920ebe-f099-43f1-b769-a14b70581255" />

5. Viewing makeup services.
<img width="941" height="479" alt="image" src="https://github.com/user-attachments/assets/57ff0018-da7c-4310-a731-2a2e15adf950" />

6. Submitting a booking.
<img width="947" height="479" alt="Screenshot 2026-12-01 192050" src="https://github.com/user-attachments/assets/6e5cac36-902b-49d6-9482-93f7270be0e2" />


7. Viewing personal bookings.
<img width="947" height="481" alt="Screenshot 2026-12-03 112329" src="https://github.com/user-attachments/assets/8cc0ac66-9309-4465-98a4-f09ca38ab737" />

8. Confirming a booking as administrator.
<img width="949" height="481" alt="image" src="https://github.com/user-attachments/assets/1ca0735d-7bb6-4806-ac47-da81c04d0f77" />

9. Cancelling a booking.
<img width="951" height="440" alt="image" src="https://github.com/user-attachments/assets/1fcda6f3-0303-4afa-b761-d9262733db1a" />

10. Database connection.
<img width="955" height="81" alt="image" src="https://github.com/user-attachments/assets/8bf1a0e4-0d58-4cc1-905a-b573cebc721b" />
## 11. Project Demonstration

[Watch Project Demonstration Video](videos/project-demo.mp4)

## 12. Conclusion<img width="947" height="476" alt="Screenshot 2026-12-03 113744" src="https://github.com/user-attachments/assets/bdac28a6-b068-4348-90b3-f51dc6d10bd0" />


The Bridal Makeup Booking System provides a convenient online platform for brides to find makeup artists and book bridal makeup services. It also supports artists and administrators in managing booking-related activities.

## 13. Author

**Student Name:** UMURERWA Denyse
**Department:** Business Information Technology  
**Institution:** University of Rwanda  
**Project:** Bridal Makeup Booking System

# BIT-Y3-G2-224016626---BMBS-
Bridal makeup booking system helps brides to book makeup artists and artist manages schedules

