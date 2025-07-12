<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;

class StudentDataSeeder extends Seeder
{
    /**
     * Run the database seeds to create comprehensive student dashboard data.
     *
     * @return void
     */
    public function run()
    {
        // Create test students with distributed created_at dates
        $this->createTestStudents(30);

        // Create qualifications if not enough exist
        $qualCount = DB::table('qualification')->count();
        if ($qualCount < 5) {
            $this->createQualifications(5 - $qualCount);
        }

        // Create trainers if not enough exist
        $trainerCount = User::where('roles_id', 5)->count();
        if ($trainerCount < 3) {
            $this->createTestTrainers(3 - $trainerCount);
        }

        // Get qualification IDs
        $qualifications = DB::table('qualification')->pluck('id')->toArray();

        // Create trainer qualifications
        $trainers = User::where('roles_id', 5)->get();
        foreach ($trainers as $trainer) {
            $this->createTrainerQualifications($trainer->id, $qualifications);
        }

        // Get test student
        $student = User::where('email', 'student@tesda.gov.ph')->first();
        if (!$student) {
            $this->command->error('Test student not found. Please run the seeder again.');
            return;
        }

        // Create comprehensive student data
        $this->createStudentEnrollments($student->id, $trainers, $qualifications);
        $this->createStudentGrades($student->id);
        $this->createStudentSubjects($student->id);
        $this->createStudentProfile($student->id);

        $this->command->info('Student dashboard data created successfully!');
        $this->command->info('Login with: student@tesda.gov.ph / password123');
    }

    /**
     * Create test students with distributed created_at dates for registration trend
     */
    private function createTestStudents($count = 30)
    {
        for ($i = 1; $i <= $count; $i++) {
            $email = "student{$i}@tesda.gov.ph";
            if (!User::where('email', $email)->exists()) {
                $monthsAgo = rand(0, 5);
                $createdAt = now()->subMonths($monthsAgo)->subDays(rand(0, 28));
                $updatedAt = $createdAt;
                User::create([
                    'fname' => 'Student',
                    'mname' => 'Test',
                    'lname' => $i,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'roles_id' => 4, // Student role
                    'status' => 1,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]);
            }
        }
    }

    /**
     * Create test trainers
     */
    private function createTestTrainers($count)
    {
        $trainers = [
            [
                'fname' => 'Maria',
                'mname' => 'Santos',
                'lname' => 'Garcia',
                'email' => 'maria.garcia@tesda.gov.ph',
            ],
            [
                'fname' => 'Pedro',
                'mname' => 'Reyes',
                'lname' => 'Martinez',
                'email' => 'pedro.martinez@tesda.gov.ph',
            ],
            [
                'fname' => 'Ana',
                'mname' => 'Lopez',
                'lname' => 'Rodriguez',
                'email' => 'ana.rodriguez@tesda.gov.ph',
            ],
        ];

        foreach (array_slice($trainers, 0, $count) as $trainerData) {
            User::create([
                'fname' => $trainerData['fname'],
                'mname' => $trainerData['mname'],
                'lname' => $trainerData['lname'],
                'email' => $trainerData['email'],
                'password' => Hash::make('password123'),
                'roles_id' => 5, // Trainer role
                'status' => 1,
            ]);
        }
    }

    /**
     * Create qualifications
     */
    private function createQualifications($count)
    {
        $qualifications = [
            [
                'qual_code' => 'ICTPRG001',
                'qual_description' => 'Computer Programming NC IV',
                'nc_type' => 'NC IV',
                'nominal_hours' => '320',
                'actual_hours' => '320',
            ],
            [
                'qual_code' => 'ICTNET001',
                'qual_description' => 'Computer Systems Network and Security NC III',
                'nc_type' => 'NC III',
                'nominal_hours' => '280',
                'actual_hours' => '280',
            ],
            [
                'qual_code' => 'ICTDBS001',
                'qual_description' => 'Database Systems Development NC IV',
                'nc_type' => 'NC IV',
                'nominal_hours' => '300',
                'actual_hours' => '300',
            ],
            [
                'qual_code' => 'ICTGAM001',
                'qual_description' => 'Game Programming NC III',
                'nc_type' => 'NC III',
                'nominal_hours' => '240',
                'actual_hours' => '240',
            ],
            [
                'qual_code' => 'ICTMOB001',
                'qual_description' => 'Mobile App Development NC III',
                'nc_type' => 'NC III',
                'nominal_hours' => '260',
                'actual_hours' => '260',
            ],
        ];

        foreach (array_slice($qualifications, 0, $count) as $qual) {
            DB::table('qualification')->insert([
                'qual_code' => $qual['qual_code'],
                'qual_description' => $qual['qual_description'],
                'nc_type' => $qual['nc_type'],
                'nominal_hours' => $qual['nominal_hours'],
                'actual_hours' => $qual['actual_hours'],
                'qual_status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Create trainer qualifications
     */
    private function createTrainerQualifications($trainerId, $qualifications)
    {
        $schoolYear = '2024-2025';

        foreach ($qualifications as $qualId) {
            // Create both training schedules and completed qualifications
            $statuses = [1, 0]; // 1 = Active, 0 = Completed

            foreach ($statuses as $status) {
                $dateStarted = Carbon::now()->subMonths(rand(1, 6));
                $dateFinished = $status == 0 ? Carbon::parse($dateStarted)->addMonths(3) : null;
                $dateAssessment = $status == 0 ? Carbon::parse($dateStarted)->addMonths(3) : Carbon::now()->addMonths(rand(1, 3));

                DB::table('trainer_qualifications')->insert([
                    'trainerID' => $trainerId,
                    'qualificationID' => $qualId,
                    'tq_type' => 1, // Training schedule
                    'tq_status' => $status,
                    'sy' => $schoolYear,
                    'date_started' => $dateStarted->format('Y-m-d'),
                    'date_finished' => $dateFinished ? $dateFinished->format('Y-m-d') : null,
                    'date_assessment' => $dateAssessment->format('Y-m-d'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Create student enrollments
     */
    private function createStudentEnrollments($studentId, $trainers, $qualifications)
    {
        $schoolYear = '2024-2025';

        // Get trainer qualifications
        $trainerQualifications = DB::table('trainer_qualifications')
            ->where('sy', $schoolYear)
            ->get();

        // Create enrollments for different scenarios
        $enrollmentScenarios = [
            // Active enrollment
            [
                'status' => 1,
                'months_ago' => 2,
                'scholarship' => 'TWSP'
            ],
            // Completed enrollment
            [
                'status' => 1,
                'months_ago' => 6,
                'scholarship' => 'STEP'
            ],
            // Another active enrollment
            [
                'status' => 1,
                'months_ago' => 1,
                'scholarship' => 'TWSP'
            ],
            // Completed enrollment
            [
                'status' => 1,
                'months_ago' => 4,
                'scholarship' => 'STEP'
            ],
        ];

        foreach ($enrollmentScenarios as $scenario) {
            $trainerQual = $trainerQualifications->random();

            $createdAt = Carbon::now()->subMonths($scenario['months_ago']);
            $updatedAt = Carbon::parse($createdAt)->addDays(rand(5, 30));

            DB::table('qualification_enrollee')->insert([
                'trainer_qualID' => $trainerQual->id,
                'user_id' => $studentId,
                'scholarship' => $scenario['scholarship'],
                'qe_status' => $scenario['status'],
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);
        }
    }

    /**
     * Create student grades
     */
    private function createStudentGrades($studentId)
    {
        // Get student enrollments
        $enrollments = DB::table('qualification_enrollee')
            ->where('user_id', $studentId)
            ->get();

        foreach ($enrollments as $enrollment) {
            // Get trainer qualification
            $trainerQual = DB::table('trainer_qualifications')
                ->where('id', $enrollment->trainer_qualID)
                ->first();

            if (!$trainerQual) continue;

            // Get qualification competencies
            $competencies = DB::table('qualification_competencies')
                ->where('qual_id', $trainerQual->qualificationID)
                ->get();

            // Create grades for each competency
            foreach ($competencies as $competency) {
                // Grade distribution: 60% competent (1-3), 40% not yet competent (4-5)
                $grade = rand(1, 100) <= 60 ? rand(1, 3) : rand(4, 5);

                // Add some variation - some competencies might not have grades yet
                if (rand(1, 10) <= 8) { // 80% chance of having a grade
                    DB::table('enrollee_grade')->insert([
                        'qual_comp_id' => $competency->id,
                        'qual_enrollee_id' => $enrollment->id,
                        'grades' => $grade,
                        'created_at' => Carbon::now()->subDays(rand(1, 30)),
                        'updated_at' => Carbon::now()->subDays(rand(1, 30)),
                    ]);
                }
            }
        }
    }

    /**
     * Create student subjects (for enrolled subjects table)
     */
    private function createStudentSubjects($studentId)
    {
        // Create subjects if not exist
        $subjects = [
            ['subj_code' => 'COMP101', 'subj_description' => 'Introduction to Computer Programming', 'units' => 3],
            ['subj_code' => 'COMP102', 'subj_description' => 'Advanced Programming Concepts', 'units' => 3],
            ['subj_code' => 'NETW101', 'subj_description' => 'Network Fundamentals', 'units' => 3],
            ['subj_code' => 'DBMS101', 'subj_description' => 'Database Management Systems', 'units' => 3],
            ['subj_code' => 'WEB101', 'subj_description' => 'Web Development', 'units' => 3],
        ];

        foreach ($subjects as $subject) {
            $existingSubject = DB::table('subjects')
                ->where('subj_code', $subject['subj_code'])
                ->first();

            if (!$existingSubject) {
                DB::table('subjects')->insert([
                    'subj_code' => $subject['subj_code'],
                    'subj_description' => $subject['subj_description'],
                    'lec_units' => $subject['units'],
                    'lab_units' => 0,
                    'units' => $subject['units'],
                    'subj_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Create advising record
        $advising = DB::table('advising')->insertGetId([
            'user_id' => $studentId,
            'diplomaID' => 1,
            'adv_year_level' => '1',
            'adv_semester' => '2nd Semester',
            'adv_sy' => '2024-2025',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create enrolled subjects
        $subjects = DB::table('subjects')->get();

        foreach ($subjects as $subject) {
            $grade = rand(1, 100) <= 70 ? rand(1, 3) : rand(4, 5); // 70% pass rate

            DB::table('advising_enrolled_subjects')->insert([
                'advisingID' => $advising,
                'subjectOfferingID' => $subject->id,
                'grade' => $grade,
                'status' => 1, // Enrolled
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Create student profile
     */
    private function createStudentProfile($studentId)
    {
        $existingProfile = DB::table('user_profile')
            ->where('user_id', $studentId)
            ->first();

        if (!$existingProfile) {
            DB::table('user_profile')->insert([
                'user_id' => $studentId,
                'uli' => 'ST' . str_pad($studentId, 6, '0', STR_PAD_LEFT),
                'mobile' => '09' . rand(100000000, 999999999),
                'gender' => 'Male',
                'civil_status' => 'Single',
                'nationality' => 'Filipino',
                'photo' => '/assets/media/svg/avatars/048-boy-21.svg',
                'birthdate' => Carbon::now()->subYears(20)->format('Y-m-d'),
                'birth_region' => 'NCR',
                'birth_province' => 'Metro Manila',
                'birth_city' => 'Manila',
                'birth_postal' => '1000',
                'street' => 'Sample Street',
                'region' => 'NCR',
                'province' => 'Metro Manila',
                'city' => 'Manila',
                'barangay' => 'Sample Barangay',
                'postal' => '1000',
                'guardian_name' => 'Parent Name',
                'guardian_address' => 'Guardian Address',
                'educational_att' => 'High School Graduate',
                'elementary' => 'Sample Elementary School',
                'elem_year_graduated' => '2015',
                'highschool' => 'Sample High School',
                'high_year_graduated' => '2019',
                'classifications' => '[1,3,5]',
                'submitted_documents' => '[1,4,5,7]',
                'add_region' => 'NCR',
                'add_province' => 'Metro Manila',
                'add_city' => 'Manila',
                'add_barangay' => 'Sample Barangay',
                'full_address' => 'Sample Street, Manila, Metro Manila, NCR',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
