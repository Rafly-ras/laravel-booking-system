# Modern Booking System (Laravel)

A clean, scalable, and premium booking system built with Laravel 11, designed to handle resource reservations (rooms, courts, services) with strict conflict detection, automated tasks, and real-time user feedback.

## 🚀 Key Features

### 1. Advanced Booking Logic
- **Strict Conflict Detection**: Implements a dedicated Service Layer (`BookingService`) to prevent overlapping schedules across resources.
- **Auto-Cancellation System**: Automatically cancels `pending` bookings older than 15 minutes using the Laravel Scheduler to ensure resource availability.
- **Flexible Status Workflow**: Supports `pending`, `approved`, `rejected`, and `cancelled` statuses.

### 2. Premium Visualization & UI
- **Interactive Calendar**: FullCalendar v6 integration providing Monthly, Weekly, and Daily views of all approved and pending bookings.
- **Notification System**: 
    - Real-time database notifications for users and admins.
    - Premium notification bell with color-coded status indicators (Blue: New, Green: Approved, Red: Rejected).
- **Modern UI Redesign**: Custom-built, split-pane Login and Registration pages for a professional "SaaS-ready" look.
- **Responsive Navigation**: Full sidebar and notification dropdown optimization for mobile and desktop.

### 3. Authentication & Roles (RBAC)
- **Laravel Breeze Foundation**: Secure login, registration, and profile management.
- **Granular Admin Control**: 
    - Full Resource CRUD.
    - Direct User Role Management from the dashboard.
    - Global booking oversight (Approve/Reject).

### 4. Enterprise Security
- **Environment-Based Seeding**: Uses `.env` variables (`ADMIN_SEED_PASSWORD`) for secure database initialization.
- **Git History Sanitization**: Follows best practices to ensure no sensitive credentials remain in the repository history.

## 🛠️ Tech Stack
- **Framework**: Laravel 11
- **UI Architecture**: Tailwind CSS + Alpine.js
- **Calendar Engine**: FullCalendar v6
- **Automation**: Laravel Command & Scheduler
- **Architecture**: Service Layer Pattern (Thin Controllers, Fat Services)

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
   *Note: Set your `ADMIN_SEED_PASSWORD` in `.env` for the admin account.*

4. **Database & Seeding**:
   ```bash
   php artisan migrate --seed
   ```

5. **Start Automation (Critical)**:
   To enable the automatic booking expiration system, ensure the Laravel scheduler is running in the background:
   ```bash
   php artisan schedule:work
   ```

## 🧠 Clean Architecture
The project adheres to "Thin Controller" principles. Business logic, such as conflict detection and expiration routines, is centralized in `app/Services/BookingService.php`, making the system highly testable and extensible.

---
Built with ❤️ and Modern Laravel Best Practices.
