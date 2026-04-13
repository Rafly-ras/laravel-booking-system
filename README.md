# Modern Booking System (Laravel)

A clean, scalable, and modern booking system built with Laravel 11, designed to handle resource reservations (rooms, courts, services) with strict conflict detection.

## 🚀 Features

### 1. Authentication & Roles
- **Laravel Breeze Integration**: Secure login, registration, and profile management.
- **Role-Based Access (Admin & User)**: 
    - **Admin**: Full control over resources, bookings, and users.
    - **User**: Can browse resources and make booking requests.
- **User Management**: Admins can promote/demote users to Admin status directly from the dashboard.

### 2. Resource Management
- **Full CRUD**: Admins can manage resources (Name, Type, Description).
- **Flexible Types**: Supports various types like Rooms, Courts, or Services.

### 3. Booking System
- **Date & Time Selection**: Native `datetime-local` integration for precise scheduling.
- **Strict Conflict Detection**: Implements a clean Service Layer (`BookingService`) to prevent overlapping schedules. A booking is blocked if the requested time range overlaps with an existing `approved` or `pending` booking.
- **Approval Workflow**:
    - **Pending**: Initial status for all new bookings.
    - **Approved/Rejected**: Admins can review and take action on requests.

### 4. Modern UI
- **Tailwind CSS**: Clean, responsive, and professional interface.
- **Role-Based Dashboard**: Different quick-action widgets for Admins and regular Users.
- **Status Badges**: Visual indicators for booking statuses and user roles.

## 🛠️ Tech Stack
- **Framework**: Laravel 11
- **Frontend**: Blade + Tailwind CSS + Alpine.js
- **Database**: MySQL / MariaDB
- **Architecture**: Service Layer Pattern for business logic.

## 📦 Installation

1. **Clone the repository**:
   ```bash
   git clone git@github.com:Rafly-ras/laravel-booking-system.git
   cd laravel-booking-system
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install && npm run dev
   ```

3. **Configure Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database & Seeding**:
   ```bash
   php artisan migrate --seed
   ```
   *The seeder creates an admin account: `admin@example.com` / `password`.*

## 🧠 Clean Architecture
The project follows a "Service Layer" pattern to keep controllers thin and logic reusable. The core conflict detection logic resides in `app/Services/BookingService.php`, ensuring stay-dry and testable code.

---
Built with ❤️ using Laravel.
