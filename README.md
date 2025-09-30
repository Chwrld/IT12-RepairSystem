# Repair System

A web-based repair service management system.

## Setup Instructions

1. Clone the repository:

```bash
git clone https://github.com/CodeWithErza/RepairSystem.git
cd RepairSystem
```

2. Install dependencies:

```bash
composer install
```

This will:

- Install required packages (including PHPMailer)
- Set up autoloading
- Create initial configuration files

3. Configure mail settings:

- The `config/mail.example.php` will be automatically copied to `config/mail.php`
- Edit `config/mail.php` with your SMTP credentials:
  ```php
  'smtp' => [
      'host' => 'smtp.gmail.com',
      'port' => 587,
      'username' => 'your-email@gmail.com',
      'password' => 'your-app-password'
  ]
  ```

4. Database setup:

- Import the database schema from `database/repairsystem.sql`
- Configure database connection in `config/database.php`

5. Start the development server:

```bash
php -S localhost:8000 -t public/
```

## Directory Structure

```
RepairSystem/
├── src/              # Application source code
├── public/           # Public files
├── config/           # Configuration files
├── assets/           # Static assets (CSS, JS, images)
└── vendor/           # Composer dependencies
```

## Features

- Staff Management
- Customer Management
- Service Reports
- Parts Inventory
- Password Reset System
- Email Notifications

## Security Notes

- Never commit `config/mail.php` as it contains sensitive information
- Always use environment-specific configuration
- Keep the vendor directory in .gitignore
