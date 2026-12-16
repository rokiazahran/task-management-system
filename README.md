
# Task Management System

A simple and user-friendly Task Management System built with Laravel. The application allows users to manage their daily tasks, track their progress, and stay organized.

## Features

- User Registration and Login
- Secure Authentication
- Create, Read, Update, and Delete Tasks (CRUD)
- Task Status Management:
  - Pending
  - In Progress
  - Completed
- Search Tasks
- Filter Tasks by Status
- Dashboard with Task Statistics
- User Profile Management
- Each user can manage their own tasks

## Technologies Used

- PHP
- Laravel 10
- MySQL
- Blade Templates
- Tailwind CSS
- Alpine.js
- HTML
- CSS
- JavaScript
- Git & GitHub

## Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/rokiazahran/task-management-system.git
```

### 2. Navigate to the project directory

```bash
cd task-manager
```

### 3. Install dependencies

```bash
composer install
npm install
```

### 4. Create environment file

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure the database

Update your database credentials in the `.env` file.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Build frontend assets

```bash
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## Project Structure

- `app/Models` - Application models
- `app/Http/Controllers` - Application controllers
- `resources/views` - Blade views
- `routes/web.php` - Application routes
- `database/migrations` - Database migrations

## GitHub Repository

[Task Management System](https://github.com/rokiazahran/task-management-system.git)

## License

This project is open-sourced under the MIT license.
