<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JobPosition;
use App\Models\Applicant;
use App\Models\Mark;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $adminUser = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@dab.com',
            'password' => Hash::make('Admin@12345'),
            'user_role' => 'admin',
        ]);

        // Create Job Positions
        $position1 = JobPosition::create([
            'position_name' => 'Software Developer',
            'department' => 'IT',
            'required_qualification' => 'Bachelor in Computer Science',
            'description' => 'We are looking for an experienced software developer to join our growing IT team.',
        ]);

        $position2 = JobPosition::create([
            'position_name' => 'Accountant',
            'department' => 'Finance',
            'required_qualification' => 'Bachelor in Accounting',
            'description' => 'Seeking a skilled accountant to manage financial records and reporting.',
        ]);

        $position3 = JobPosition::create([
            'position_name' => 'Human Resources Manager',
            'department' => 'HR',
            'required_qualification' => 'Bachelor in HR Management',
            'description' => 'Join our HR team to manage recruitment and employee relations.',
        ]);

        // Create Applicant Users
        $applicantUser1 = User::create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => Hash::make('Applicant@12345'),
            'user_role' => 'applicant',
        ]);

        $applicantUser2 = User::create([
            'name' => 'Jane Smith',
            'username' => 'janesmith',
            'email' => 'jane@example.com',
            'password' => Hash::make('Applicant@12345'),
            'user_role' => 'applicant',
        ]);

        $applicantUser3 = User::create([
            'name' => 'Mike Johnson',
            'username' => 'mikejohnson',
            'email' => 'mike@example.com',
            'password' => Hash::make('Applicant@12345'),
            'user_role' => 'applicant',
        ]);

        // Create Applicants
        $applicant1 = Applicant::create([
            'applicant_names' => 'John Doe',
            'national_id' => 'ID001',
            'email' => 'john@example.com',
            'contact_number' => '+1234567890',
            'application_date' => Carbon::now()->subDays(5),
            'user_id' => $applicantUser1->id,
        ]);

        $applicant2 = Applicant::create([
            'applicant_names' => 'Jane Smith',
            'national_id' => 'ID002',
            'email' => 'jane@example.com',
            'contact_number' => '+1234567891',
            'application_date' => Carbon::now()->subDays(3),
            'user_id' => $applicantUser2->id,
        ]);

        $applicant3 = Applicant::create([
            'applicant_names' => 'Mike Johnson',
            'national_id' => 'ID003',
            'email' => 'mike@example.com',
            'contact_number' => '+1234567892',
            'application_date' => Carbon::now()->subDays(1),
            'user_id' => $applicantUser3->id,
        ]);

        // Create Marks
        Mark::create([
            'applicant_id' => $applicant1->id,
            'job_position_id' => $position1->id,
            'score' => 85.5,
        ]);

        Mark::create([
            'applicant_id' => $applicant1->id,
            'job_position_id' => $position2->id,
            'score' => 78.0,
        ]);

        Mark::create([
            'applicant_id' => $applicant2->id,
            'job_position_id' => $position1->id,
            'score' => 92.0,
        ]);

        Mark::create([
            'applicant_id' => $applicant2->id,
            'job_position_id' => $position3->id,
            'score' => 88.5,
        ]);

        Mark::create([
            'applicant_id' => $applicant3->id,
            'job_position_id' => $position2->id,
            'score' => 81.0,
        ]);

        Mark::create([
            'applicant_id' => $applicant3->id,
            'job_position_id' => $position3->id,
            'score' => 79.5,
        ]);
    }
}
