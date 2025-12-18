Project & Employee Management System

A Laravel-based application for efficient management of projects and employees, featuring robust authentication, data handling, and automated notifications.

Features

1. Authentication: Secure user login and registration flows.
Dashboard: Real-time overview of active projects and employee statistics with performance caching.

2. Project Management:
  - CRUD operations for projects.
  - Status tracking (Planned, Active, On Hold, Completed, Cancelled).
  - Search and filter functionality.
  - Soft delete and restore capabilities.
3. Employee Management:
  - Add, edit, remove, and restore employees within projects.
  - Role assignment.
4. Authorization: Strict policy-based access control ensuring users only view and manage their own data.
5. Notifications: Background queue system for sending welcome emails to new employees.
6. UI/UX: Responsive design built with Tailwind CSS.

Tech Stack

Backend: Laravel 12 / PHP 8.2+
Frontend: Blade Templates, Tailwind CSS
Database: MySQL
Queue: Database Driver

Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL

Installation

1. composer install
2. npm install
3. Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in your `.env` file.
4. Generate Application Key: php artisan key:generate
5. Database Migration: php artisan migrate
6. Build Frontend Assets: npm run build

Running the Application

1. Start the Development Server: php artisan serve
2. Start the Queue Worker: php artisan queue:work
