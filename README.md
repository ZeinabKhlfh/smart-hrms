# Smart Human Resource Management System (Smart HRMS)

A web-based Human Resource Management System developed using **Laravel 12**, **PHP**, and **MySQL**. The system helps manage employee information and daily HR operations through a centralized application with role-based access.

## Project Overview

Smart HRMS provides an organized platform for managing employee records, attendance, leave requests, payroll, recruitment, and performance reviews.

The application includes four user roles with different access permissions: Administrator, HR Officer, Manager, and Employee.

## Main Features

- **Dashboard:** Provides an overview based on the user's role.
- **Employee Management:** Create, view, update, and manage employee records.
- **Department Management:** Organize departments and their information.
- **Attendance Management:** Record and manage employee attendance, check-in, and check-out.
- **Leave Management:** Submit, review, approve, and reject leave requests.
- **Payroll Management:** Manage employee payroll records and salary calculations.
- **Recruitment Management:** Create and manage job vacancies.
- **Performance Reviews:** Record and manage employee performance evaluations.
- **User Management:** Manage application users and their roles.

## User Roles

| Role | Main Permissions |
|---|---|
| Administrator | Full system access and user management |
| HR Officer | Manage HR operations and employee records |
| Manager | Access department-related information and manage relevant requests and reviews |
| Employee | Access personal records, attendance, leave requests, payroll, and performance reviews; view job vacancies |

Access is controlled through authentication and role-based middleware.

## Technologies Used

- **Backend:** PHP, Laravel 12
- **Frontend:** Blade Templates, HTML, CSS, JavaScript, Bootstrap 5
- **Database:** MySQL
- **Development Tools:** Visual Studio Code, Composer, Git, GitHub
- **API Testing Tool:** Postman (if used during development)

## Database

The application uses MySQL to store and manage HR information.

Main database tables include:

- Users
- Employees
- Departments
- Attendances
- Leave Requests
- Payrolls
- Performance Reviews
- Job Vacancies

## Security Features

- User authentication
- Role-based access control
- Server-side form validation
- CSRF protection
- Password hashing
- Mass assignment protection
- Employee deletion restrictions to preserve linked HR records

## Installation and Setup

Follow these steps to run the project locally.

### 1. Clone the repository

```bash
git clone https://github.com/ZeinabKhlfh/smart-hrms.git
cd smart-hrms
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Update the database settings in your `.env` file with your local MySQL database credentials.

Create a MySQL database named:

```text
smart_hrms
```

### 4. Run database migrations

```bash
php artisan migrate
```

### 5. Install frontend dependencies

```bash
npm install
npm run build
```

### 6. Start the Laravel development server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Project Structure

```text
smart-hrms/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   └── migrations/
├── public/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Screenshots

Screenshots of the application interface can be added here to demonstrate the dashboard and main HR modules.

## Project Repository

GitHub: https://github.com/ZeinabKhlfh/smart-hrms

---

**Smart HRMS — Human Resource Management System**

Developed as an academic project using Laravel 12 and MySQL.