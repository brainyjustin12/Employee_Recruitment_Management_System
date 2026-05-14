# Employment Records Management System (ERMS)

## Project Overview

ERMS is a Laravel-based web application designed for DAB Enterprise Ltd. to manage employment records, job positions, applicant information, and assessment scores.

## System Requirements

- PHP 8.1 or higher
- Laravel 11.x
- MySQL 5.7 or higher (with XAMPP)
- Composer
- Node.js & npm (for asset compilation)

## Setup Instructions

### 1. Install Dependencies

```bash
cd c:\Users\Student\Desktop\laravel\Practice
composer install
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` file with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ERMS
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Create MySQL Database

Start XAMPP MySQL service and create the database:

```sql
CREATE DATABASE ERMS;
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Compile Assets

```bash
npm run dev
```

For production:
```bash
npm run build
```

### 6. Start the Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## Default Test Accounts

### Admin Account
- **Username:** admin
- **Password:** Admin@12345
- **Role:** Administrator

### Applicant Account
- **Username:** applicant
- **Password:** Applicant@12345
- **Role:** Applicant

## Features

### 1. Authentication System
- Secure login and registration
- Strong password requirements (uppercase, lowercase, numbers, special characters)
- Password encryption using bcrypt
- Session-based authentication
- Role-based access control (Admin/Applicant)

### 2. Job Positions Management (Admin Only)
- Create new job positions
- Add position details (name, department, qualification, description)
- View all positions
- Insert operations only

### 3. Applicant Management
- **Applicants view:** Admins can view all applicants
- **Apply form:** Applicants can submit applications
- Insert operations for applicants

### 4. Mark Management (Admin Only)
- Add marks for applicants on specific positions
- Edit existing marks
- Delete marks
- View mark details
- Full CRUD operations

### 5. Reporting Dashboard
- View all job positions with department information
- See all applicants who applied for each position
- Display applicant names and phone numbers
- Show scores for each applicant
- Highlight the top-scoring applicant for each position
- Professional report format for DAB Enterprise Ltd.

### 6. User Interface
- Responsive Bootstrap-based design
- Intuitive navigation menu
- Form validation
- Alert notifications
- Pagination for large datasets

## Database Schema

### Tables

1. **users**
   - id, name, username, email, password, user_role, applicant_id

2. **job_positions**
   - id, position_name, department, required_qualification, description

3. **applicants**
   - id, applicant_names, national_id, email, contact_number, application_date, user_id

4. **marks**
   - id, applicant_id, job_position_id, score

## Navigation

### Admin Dashboard
- Job Positions - Create and view job openings
- Applicants - View all applicants
- Marks - Manage applicant scores
- Reports - View comprehensive employment records

### Applicant Dashboard
- Apply Now - Submit new applications

## File Structure

```
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php (Main layout)
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── job-positions/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── show.blade.php
│   ├── applicants/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── show.blade.php
│   ├── marks/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── reports/
│       └── index.blade.php
├── controllers/
│   ├── AuthController.php
│   ├── JobPositionController.php
│   ├── ApplicantController.php
│   ├── MarkController.php
│   └── ReportController.php
└── models/
    ├── User.php
    ├── JobPosition.php
    ├── Applicant.php
    └── Mark.php
```

## Validation Rules

### Registration
- Username: Required, unique, minimum 3 characters
- Password: Required, minimum 8 characters, must contain uppercase, lowercase, number, and special character
- Email: Required, valid email, unique

### Job Position
- Position Name: Required, unique
- Department: Required
- Required Qualification: Required
- Description: Required

### Applicant
- Name: Required
- National ID: Required, unique
- Email: Required, unique, valid email
- Contact Number: Required
- Application Date: Required

### Mark
- Applicant: Required, must exist
- Job Position: Required, must exist
- Score: Required, numeric, between 0-100

## Testing the System

### Test Flow

1. **Register as Admin**
   - Go to /register
   - Enter credentials with username "test_admin"
   - Select "Admin" as account type
   - Submit

2. **Create a Job Position**
   - Go to Job Positions
   - Click "Add Position"
   - Fill in the form and submit

3. **Register as Applicant**
   - Logout
   - Go to /register
   - Enter credentials with username "test_applicant"
   - Select "Applicant" as account type
   - Submit

4. **Submit Application**
   - Go to "Apply Now"
   - Fill in applicant details
   - Submit application

5. **Add Mark (as Admin)**
   - Logout and login as admin
   - Go to Marks
   - Click "Add Mark"
   - Select applicant and position
   - Enter score and submit

6. **View Report**
   - Go to Reports
   - View all positions with applicants and their scores
   - See the top applicant for each position

## Security Features

- Passwords are hashed using bcrypt
- Strong password requirements enforced
- CSRF token protection on all forms
- SQL injection prevention via Eloquent ORM
- Role-based access control
- Authorization checks on all protected routes

## Troubleshooting

### Database Connection Error
- Ensure XAMPP MySQL is running
- Check .env database credentials
- Verify database exists

### Migration Errors
- Clear cached config: `php artisan config:clear`
- Rollback migrations: `php artisan migrate:rollback`
- Re-run migrations: `php artisan migrate`

### Asset Loading Issues
- Clear cache: `php artisan cache:clear`
- Recompile assets: `npm run dev`

## Contact & Support

For issues or questions regarding this system, please contact the development team.

---

**Project:** Employment Records Management System (ERMS)
**Organization:** DAB Enterprise Ltd.
**Created:** May 2026
**Version:** 1.0.0
