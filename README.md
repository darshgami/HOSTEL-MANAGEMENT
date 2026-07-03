# Hostel Management System

A robust and comprehensive Hostel Management System built with PHP and MySQL. This web application simplifies and automates the daily operations of a hostel, making it easier for administrators to manage student records, room allocations, fees, and more.

## Features

- **Student Management:** Register and manage student profiles.
- **Room Management:** Add, update, and manage hostel rooms and seat availability.
- **Booking & Allocation:** Streamline the process of room booking for students.
- **Fee Tracking:** Track and manage student fee payments.
- **Dashboard:** Intuitive dashboard for the admin to get a quick overview of hostel statistics.
- **Student Portal:** A dedicated portal for students to manage their profile and bookings.

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript, Bootstrap
- **Backend:** PHP (Recommended version: 5.6 or 7.4)
- **Database:** MySQL

## Installation & Setup

1. **Prerequisites:** 
   - A local server environment like XAMPP, WAMP, or MAMP.
   - PHP installed (version 5.6 or 7.4).
   - MySQL database.

2. **Clone the repository:**
   ```bash
   git clone https://github.com/darshgami/HOSTEL-MANAGEMENT.git
   ```

3. **Database Configuration:**
   - Open phpMyAdmin or your preferred database manager.
   - Create a new database named `hostelmsphp`.
   - Import the provided `.sql` file located in the `DATABASE FILE/` directory into your `hostelmsphp` database.

4. **Project Setup:**
   - Move the cloned project folder to your local server's root directory (`htdocs` for XAMPP, `www` for WAMP).
   - Start Apache and MySQL services from your control panel.
   - Open your web browser and navigate to `http://localhost/HOSTEL-MANAGEMENT`.

## Admin Login Details

To access the administrative features, use the following credentials:

- **Username:** `admin`
- **Password:** `Password@123`

## Project Structure

- `/admin`: Contains administrative dashboard and scripts.
- `/student`: Student portal and profile management.
- `/includes`: Core PHP scripts, database connections (`dbconn.php`, `pdoconfig.php`), and shared components.
- `/assets`: Images, fonts, and other static assets.
- `/scss`: Sass files for custom styling (Bootstrap integrated).
- `DATABASE FILE/`: Contains the SQL dump file for setting up the database.

## Acknowledgements

Project originally created for academic/educational purposes. Log on to digipace.in for more projects!
