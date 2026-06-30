# 📅 Appointment Booking System

A robust, full-featured appointment scheduling and management system built with **Laravel 11**. This system provides a seamless booking experience for customers and a powerful administrative dashboard for business owners and staff.

---

## 🌟 Key Features

### **Frontend (Customer Experience)**
- **Multi-Step Booking Flow**: Intuitive process for selecting categories, services, staff, and time slots.
- **Real-Time Availability**: Powered by `spatie/opening-hours`, ensuring customers only book valid slots.
- **Dynamic Services**: Services filtered by categories with detailed descriptions and pricing.
- **Staff Selection**: Choose preferred professionals for specific services.
- **Responsive Design**: Modern UI built with **Bootstrap 5** and **Tailwind CSS**, optimized for all devices.
- **QR Payment Integration**: Integrated QR scanner for quick UPI payments (GPay, PhonePe, Paytm).

### **Backend (Admin & Staff Dashboard)**
- **AdminLTE Integration**: A professional dashboard interface for management.
- **Role-Based Access Control**: Managed via `spatie/laravel-permission` (Admin, Moderator, Employee roles).
- **Calendar View**: Visual representation of all appointments using an interactive calendar.
- **Comprehensive Management**:
  - **Appointments**: View, track, and update booking statuses.
  - **Services & Categories**: Full CRUD operations for business offerings.
  - **Staff Management**: Manage employee profiles, schedules, and service assignments.
  - **Settings**: Configure business details, currency, SEO, and social logins.
- **Authentication Logs**: Track user login activities for security.

---

## � Tech Stack

- **Framework**: [Laravel 11](https://laravel.com/)
- **Admin Template**: [AdminLTE 3](https://adminlte.io/)
- **Database**: MySQL / SQLite
- **Frontend**: Bootstrap 5, Tailwind CSS, Vite
- **Key Packages**:
  - `jeroennoten/laravel-adminlte`: For the dashboard UI.
  - `spatie/laravel-permission`: For robust role/permission management.
  - `spatie/opening-hours`: For complex schedule and availability logic.
  - `rappasoft/laravel-authentication-log`: For security auditing.

---

## 🚀 Getting Started

### **1. Prerequisites**
- PHP ^8.2
- Composer
- Node.js & NPM
- MySQL or SQLite

### **2. Installation**

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd appointment-booking-system
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install Frontend dependencies**:
   ```bash
   npm install
   ```

4. **Environment Setup**:
   ```bash
   cp .env.example .env
   ```
   *Configure your database settings in the `.env` file.*

5. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

6. **Run Migrations & Seeders**:
   ```bash
   # This will create the database structure and initial admin user
   php artisan migrate:fresh --seed
   ```

7. **Build Assets**:
   ```bash
   npm run build
   ```

8. **Start the Server**:
   ```bash
   php artisan serve
   ```

---

## 🔐 Default Credentials

After seeding the database, use the following credentials to access the admin panel:

- **URL**: `http://localhost:8000/login`
- **Email**: `admin@example.com`
- **Password**: `admin123`

---

## 📂 Project Structure

- `app/Http/Controllers`: Contains logic for Booking flow, Dashboard, and Management.
- `app/Models`: Database schemas for Appointments, Services, Employees, etc.
- `resources/views/frontend`: Public booking interface.
- `resources/views/backend`: Administrative dashboard views.
- `database/seeders`: Contains initial data setup for a clean start.

---

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

---

## � Internal API Endpoints

The system uses several internal AJAX-based endpoints to handle the dynamic booking flow without refreshing the page:

- **Fetch Services**: `GET /categories/{category}/services` - Returns all active services under a specific category.
- **Fetch Employees**: `GET /services/{service}/employees` - Returns staff members assigned to a particular service.
- **Check Availability**: `GET /employees/{employee}/availability/{date?}` - Returns available time slots for a specific employee on a given date, calculating overlaps and working hours.
- **Store Booking**: `POST /bookings` - Validates and saves a new appointment to the database.
- **Update Status**: `POST /appointments/update-status` - Administrative endpoint to change booking states (e.g., Confirmed, Cancelled).

---

## 💻 Development Environment (XAMPP)

This project is optimized for local development using **XAMPP**, a free and open-source cross-platform web server solution stack.

- **Why XAMPP?**: It provides all necessary components (Apache HTTP Server, MariaDB/MySQL database, and PHP) in a single package, making it easy to replicate a production environment locally.
- **Setup**: By running the Apache and MySQL modules in XAMPP, you can serve the Laravel application and store data locally on your machine.

---

## 🗄 Database Information

The database serves as the persistent storage for all system entities, ensuring data integrity and availability.

- **What is stored?**: All critical information including User profiles, Employee schedules, Service catalogs, and historical Appointment records.
- **Why use a Database?**: To manage complex relationships (e.g., which staff member provides which service) and to ensure that booking data is preserved across sessions.
- **Where is it?**: 
  - **MariaDB/MySQL**: Typically managed via **phpMyAdmin** in XAMPP.
  - **SQLite**: A lightweight alternative stored in `database/database.sqlite` for rapid testing.
- **Configuration**: Connection details are managed in the `.env` file under the `DB_` prefix.

---

## �📚 Appendices

### **A.1 Appendix 1: Database Schema**
- **users**: `id`, `name`, `email`, `password`, `role` (via Spatie)
- **services**: `id`, `title`, `excerpt`, `price`, `category_id`
- **categories**: `id`, `title`, `slug`, `body`
- **employees**: `id`, `user_id`, `specialty` (bio), `working_hours` (days JSON)
- **appointments**: `id`, `name`, `email`, `service_id`, `employee_id`, `booking_date`, `booking_time`, `status`, `payment_mode`

### **A.2 Appendix 2: Sample UI Mockup**
The booking process follows a structured 5-step wireframe:
1. **Category Selection**: User chooses the business domain (e.g., Astrology, Health).
2. **Service Selection**: User selects a specific service with pricing details.
3. **Staff Selection**: User picks an available professional/employee.
4. **Time Slot Selection**: User interacts with a calendar to find available dates and times.
5. **Confirmation**: User provides contact details and confirms the booking.

