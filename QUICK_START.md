# ERMS - Quick Start Guide

## Installation & Setup (Step by Step)

### Step 1: Navigate to Project Directory
```bash
cd c:\Users\Student\Desktop\laravel\Practice
```

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Install Node Dependencies
```bash
npm install
```

### Step 4: Generate Application Key
```bash
php artisan key:generate
```

### Step 5: Configure Environment (.env)
Update the `.env` file with MySQL credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ERMS
DB_USERNAME=root
DB_PASSWORD=
```

### Step 6: Create MySQL Database
Open phpMyAdmin (http://localhost/phpmyadmin) and create database named `ERMS`, or use terminal:
```bash
mysql -u root -p -e "CREATE DATABASE ERMS;"
```

### Step 7: Run Migrations
```bash
php artisan migrate
```

### Step 8: Seed Database (Optional - for test data)
```bash
php artisan db:seed
```

This will create:
- 1 Admin account
- 3 Test Applicant accounts
- 3 Job Positions
- 3 Applicants with applications
- 6 Marks/Scores

### Step 9: Compile Frontend Assets
```bash
npm run dev
```

### Step 10: Start the Development Server
```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

---

## Test Credentials

### Admin Account
- **Username:** admin
- **Password:** Admin@12345
- **Email:** admin@dab.com

### Test Applicant Accounts
1. **Username:** johndoe | **Password:** Applicant@12345 | **Email:** john@example.com
2. **Username:** janesmith | **Password:** Applicant@12345 | **Email:** jane@example.com
3. **Username:** mikejohnson | **Password:** Applicant@12345 | **Email:** mike@example.com

---

## Testing the Application

### 1. Test Login
1. Go to http://localhost:8000/login
2. Enter admin credentials
3. Should redirect to dashboard

### 2. Test Job Position Management (Admin)
1. Login as admin
2. Go to "Job Positions" menu
3. Click "Add Position" button
4. Fill form and submit
5. Should see the new position in the list

### 3. Test Applicant Registration
1. Go to /register
2. Fill registration form
3. Select "Applicant" as account type
4. Create account
5. Verify account created with strong password

### 4. Test Application Submission
1. Login as an applicant
2. Click "Apply Now"
3. Fill applicant details
4. Submit
5. Should see success message

### 5. Test Mark Management (Admin)
1. Login as admin
2. Go to "Marks" menu
3. Click "Add Mark"
4. Select an applicant and job position
5. Enter score (0-100)
6. Save
7. Edit the mark to test update
8. Delete to test delete operation

### 6. Test Reports
1. Login as admin
2. Go to "Reports"
3. Should see all job positions
4. Each position shows applicants who applied
5. Each applicant shows their score
6. Top applicant for each position is highlighted

---

## Common Issues & Solutions

### Issue: "SQLSTATE[HY000] [2002] Connection refused"
**Solution:** 
- Ensure MySQL is running in XAMPP
- Check .env database credentials
- Verify database name is `ERMS`

### Issue: "Module not found" when running npm
**Solution:**
```bash
rm -rf node_modules package-lock.json
npm install
```

### Issue: "Class not found" errors
**Solution:**
```bash
composer dump-autoload
php artisan cache:clear
php artisan config:clear
```

### Issue: Views not loading
**Solution:**
```bash
npm run dev
php artisan cache:clear
```

### Issue: Password validation fails
**Password must contain:**
- At least 8 characters
- At least 1 uppercase letter (A-Z)
- At least 1 lowercase letter (a-z)
- At least 1 number (0-9)
- At least 1 special character (@$!%*?&)

Example valid password: `Password@123`

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php        # Authentication logic
│   ├── JobPositionController.php  # Job position CRUD
│   ├── ApplicantController.php    # Applicant operations
│   ├── MarkController.php         # Mark management
│   └── ReportController.php       # Reports generation
├── Models/
│   ├── User.php
│   ├── JobPosition.php
│   ├── Applicant.php
│   └── Mark.php
└── Providers/
    └── AppServiceProvider.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2026_05_13_000001_update_users_table.php
│   ├── 2026_05_13_000002_create_job_positions_table.php
│   ├── 2026_05_13_000003_create_applicants_table.php
│   └── 2026_05_13_000004_create_marks_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/
├── layouts/app.blade.php
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── job-positions/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── show.blade.php
├── applicants/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── show.blade.php
├── marks/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
└── reports/
    └── index.blade.php

routes/
└── web.php
```

---

## Features Checklist

- [x] ERD Database Design
- [x] MySQL Database Schema
- [x] User Authentication (Login/Register)
- [x] Strong Password Requirements
- [x] Role-Based Access Control (Admin/Applicant)
- [x] Job Position Management (Insert only)
- [x] Applicant Management (Insert only)
- [x] Mark Management (Full CRUD)
- [x] Comprehensive Reports
- [x] Responsive UI with Bootstrap
- [x] Form Validation
- [x] Error Handling
- [x] Session Management

---

## Development Notes

### Password Security
All passwords are hashed using bcrypt and are irreversible. The system validates password strength at registration.

### Database Relations
- User 1:1 Applicant (optional)
- Applicant 1:Many Mark
- JobPosition 1:Many Mark
- Applicant N:M JobPosition (through Mark)

### Authorization
- Admin users: Full access to all modules
- Applicant users: Can only create applications, cannot edit/delete

### Validation
All forms include server-side validation. Browser validation is also available for better UX.

---

## For Production Deployment

1. Set `APP_DEBUG=false` in .env
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Ensure `.env` has strong `APP_KEY`
5. Use HTTPS
6. Set proper file permissions
7. Use a production database (ensure backups)
8. Enable application logging

---

## Troubleshooting Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Regenerate autoload files
composer dump-autoload

# Reset database (WARNING: Deletes all data)
php artisan migrate:refresh
php artisan migrate:refresh --seed

# Check Laravel version
php artisan --version

# Check PHP version
php --version
```

---

## Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- MySQL Documentation: https://dev.mysql.com/doc/
- Bootstrap Documentation: https://getbootstrap.com/docs

---

**Created:** May 2026  
**Organization:** DAB Enterprise Ltd.  
**System:** Employment Records Management System (ERMS)
