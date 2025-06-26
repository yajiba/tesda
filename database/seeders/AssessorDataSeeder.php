<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;

class AssessorDataSeeder extends Seeder
{
    /**
     * Run the database seeds to create test data for assessor dashboard and analytics.
     *
     * @return void
     */
    public function run()
    {
        // Use existing assessor with ID 4
        $assessor = User::find(4);

        if (!$assessor) {
            $this->command->error('Assessor with ID 4 not found. Please make sure this assessor exists.');
            return;
        }

        // Create test students if not enough exist
        $studentCount = User::where('roles_id', 4)->count();
        if ($studentCount < 20) {
            $this->createTestStudents(20 - $studentCount);
        }

        // Create test qualifications if not enough exist
        $qualCount = DB::table('qualification')->count();
        if ($qualCount < 5) {
            $this->createTestQualifications(5 - $qualCount);
        }

        // Get qualification IDs
        $qualifications = DB::table('qualification')->pluck('id')->toArray();

        // Create assessor qualifications
        $this->createAssessorQualifications($assessor->id, $qualifications);

        // Create trainer qualifications
        $trainers = User::where('roles_id', 5)->get();
        if ($trainers->count() < 3) {
            $this->createTestTrainers(3 - $trainers->count());
            $trainers = User::where('roles_id', 5)->get();
        }

        foreach ($trainers as $trainer) {
            $this->createTrainerQualifications($trainer->id, $qualifications);
        }

        // Get all students
        $students = User::where('roles_id', 4)->get();

        // Create qualification enrollees and assessments
        $this->createQualificationEnrollees($students, $assessor->id);

        // Create working semester and school year for the assessor
        $this->createWorkingSemSy($assessor->id);
    }

    /**
     * Create test students
     */
    private function createTestStudents($count)
    {
        $firstNames = ['John', 'Mary', 'James', 'Sarah', 'Robert', 'Linda', 'Michael', 'Patricia', 'William', 'Jennifer'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Jones', 'Brown', 'Davis', 'Miller', 'Wilson', 'Moore', 'Taylor'];

        for ($i = 0; $i < $count; $i++) {
            $fname = $firstNames[array_rand($firstNames)];
            $lname = $lastNames[array_rand($lastNames)];

            User::create([
                'fname' => $fname,
                'lname' => $lname,
                'mname' => substr($lname, 0, 1) . '.',
                'email' => strtolower($fname) . '.' . strtolower($lname) . rand(100, 999) . '@student.tesda.gov.ph',
                'password' => Hash::make('password123'),
                'roles_id' => 4, // Student role
                'status' => 1,
            ]);
        }
    }

    /**
     * Create test trainers
     */
    private function createTestTrainers($count)
    {
        $firstNames = ['David', 'Susan', 'Richard', 'Karen', 'Joseph', 'Nancy', 'Thomas', 'Lisa'];
        $lastNames = ['Anderson', 'Thompson', 'Garcia', 'Martinez', 'Robinson', 'Clark', 'Rodriguez', 'Lewis'];

        for ($i = 0; $i < $count; $i++) {
            $fname = $firstNames[array_rand($firstNames)];
            $lname = $lastNames[array_rand($lastNames)];

            User::create([
                'fname' => $fname,
                'lname' => $lname,
                'mname' => substr($lname, 0, 1) . '.',
                'email' => strtolower($fname) . '.' . strtolower($lname) . rand(100, 999) . '@trainer.tesda.gov.ph',
                'password' => Hash::make('password123'),
                'roles_id' => 5, // Trainer role
                'status' => 1,
            ]);
        }
    }

    /**
     * Create test qualifications
     */
    private function createTestQualifications($count)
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

        for ($i = 0; $i < min($count, count($qualifications)); $i++) {
            DB::table('qualification')->insert([
                'qual_code' => $qualifications[$i]['qual_code'],
                'qual_description' => $qualifications[$i]['qual_description'],
                'nc_type' => $qualifications[$i]['nc_type'],
                'nominal_hours' => $qualifications[$i]['nominal_hours'],
                'actual_hours' => $qualifications[$i]['actual_hours'],
                'qual_status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Get the qualification ID
            $qualId = DB::getPdo()->lastInsertId();

            // Create competencies for this qualification
            $this->createQualificationCompetencies($qualId);
        }
    }

    /**
     * Create qualification competencies
     */
    private function createQualificationCompetencies($qualId)
    {
        $competencyCategories = ['Basic', 'Common', 'Core'];
        $competenciesPerCategory = 3;

        foreach ($competencyCategories as $category) {
            for ($i = 1; $i <= $competenciesPerCategory; $i++) {
                DB::table('qualification_competencies')->insert([
                    'qual_id' => $qualId,
                    'comp_category' => $category,
                    'comp_desc' => $category . ' Competency ' . $i,
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Create assessor qualifications
     */
    private function createAssessorQualifications($assessorId, $qualifications)
    {
        // Clear existing assessor qualifications
        DB::table('assess_qualifications')->where('assessorID', $assessorId)->delete();

        foreach ($qualifications as $qualId) {
            $accreditationNumber = 'CA-' . strtoupper(substr(md5(rand()), 0, 15));
            $dateAccreditation = Carbon::now()->subMonths(rand(6, 24));
            $dateExpiry = Carbon::parse($dateAccreditation)->addYears(3);

            DB::table('assess_qualifications')->insert([
                'assessorID' => $assessorId,
                'qualificationID' => $qualId,
                'accreditation_number' => $accreditationNumber,
                'date_accreditation' => $dateAccreditation,
                'date_expiry' => $dateExpiry,
                'aq_status' => 1,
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
        // Clear existing trainer qualifications
        DB::table('trainer_qualifications')->where('trainerID', $trainerId)->delete();

        $schoolYears = ['2024-2025']; // Updated to only use 2024-2025

        foreach ($qualifications as $qualId) {
            if (rand(0, 1) == 1) { // 50% chance to add this qualification
                $dateStarted = Carbon::now()->subMonths(rand(1, 6));
                $dateFinished = Carbon::parse($dateStarted)->addMonths(rand(3, 5));

                DB::table('trainer_qualifications')->insert([
                    'trainerID' => $trainerId,
                    'qualificationID' => $qualId,
                    'tq_status' => 1,
                    'tq_type' => 1,
                    'date_started' => $dateStarted,
                    'date_finished' => $dateFinished,
                    'date_assessment' => Carbon::parse($dateFinished)->addDays(rand(5, 15)),
                    'sy' => $schoolYears[array_rand($schoolYears)],
                    'area_conducted' => 'Test Area',
                    'learning_delivery' => 'Online',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Create qualification enrollees and assessments
     */
    private function createQualificationEnrollees($students, $assessorId)
    {
        // Get trainer qualifications specifically for 2024-2025
        $trainerQualifications = DB::table('trainer_qualifications')
            ->where('tq_status', 1)
            ->where('sy', '2024-2025')
            ->get();

        // If no qualifications for 2024-2025 exist, create some
        if ($trainerQualifications->count() == 0) {
            // Get all trainers
            $trainers = User::where('roles_id', 5)->get();
            if ($trainers->count() > 0) {
                // Get qualification IDs
                $qualifications = DB::table('qualification')->pluck('id')->toArray();

                foreach ($trainers as $trainer) {
                    foreach ($qualifications as $qualId) {
                        $dateStarted = Carbon::now()->subMonths(rand(1, 3));
                        $dateFinished = Carbon::parse($dateStarted)->addMonths(rand(2, 4));

                        DB::table('trainer_qualifications')->insert([
                            'trainerID' => $trainer->id,
                            'qualificationID' => $qualId,
                            'tq_status' => 1,
                            'tq_type' => 1,
                            'date_started' => $dateStarted,
                            'date_finished' => $dateFinished,
                            'date_assessment' => Carbon::parse($dateFinished)->addDays(rand(5, 15)),
                            'sy' => '2024-2025',
                            'area_conducted' => 'Test Area',
                            'learning_delivery' => 'Online',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // Get the newly created qualifications
                $trainerQualifications = DB::table('trainer_qualifications')
                    ->where('tq_status', 1)
                    ->where('sy', '2024-2025')
                    ->get();
            }
        }

        if ($trainerQualifications->count() == 0) {
            return;
        }

        // Status distribution for realistic data
        $statusDistribution = [
            1 => 30, // Pending (30%)
            2 => 70, // Completed (70%)
        ];

        // Grade distribution for realistic data
        $gradeDistribution = [
            1 => 60, // Competent - Grade 1 (60%)
            2 => 15, // Competent - Grade 2 (15%)
            3 => 5,  // Competent - Grade 3 (5%)
            4 => 15, // Not Yet Competent - Grade 4 (15%)
            5 => 5,  // Not Yet Competent - Grade 5 (5%)
        ];

        // Clear existing enrollees for this assessor to avoid duplicates
        $existingEnrolleeIds = DB::table('qualification_enrollee_assessor')
            ->where('assessor_id', $assessorId)
            ->pluck('qual_enrollee_id')
            ->toArray();

        if (!empty($existingEnrolleeIds)) {
            DB::table('qualification_enrollee')->whereIn('id', $existingEnrolleeIds)->delete();
        }

        // Create enrollees with different creation dates for trend data
        foreach ($students as $student) {
            // Each student enrolls in 1-3 qualifications
            $enrollCount = rand(1, 3);
            $shuffledQualifications = $trainerQualifications->shuffle();

            for ($i = 0; $i < min($enrollCount, $shuffledQualifications->count()); $i++) {
                $trainerQual = $shuffledQualifications[$i];

                // Determine creation date (for trend data) - keep within the last 6 months
                $monthsAgo = rand(0, 5); // 0-5 months ago
                $creationDate = Carbon::now()->subMonths($monthsAgo)->subDays(rand(0, 30));
                $updateDate = Carbon::parse($creationDate)->addDays(rand(5, 30));

                // Determine status based on distribution
                $status = $this->getRandomWeighted($statusDistribution);

                // Create qualification enrollee
                DB::table('qualification_enrollee')->insert([
                    'trainer_qualID' => $trainerQual->id,
                    'user_id' => $student->id,
                    'scholarship' => rand(0, 1) ? 'TWSP' : 'STEP',
                    'qe_status' => $status,
                    'created_at' => $creationDate,
                    'updated_at' => $updateDate,
                ]);

                $enrolleeId = DB::getPdo()->lastInsertId();

                // Create qualification enrollee assessor
                DB::table('qualification_enrollee_assessor')->insert([
                    'qual_enrollee_id' => $enrolleeId,
                    'assessor_id' => $assessorId,
                    'qual_enrollee_status' => $status,
                    'created_at' => $creationDate,
                    'updated_at' => $updateDate,
                ]);

                $enrolleeAssessorId = DB::getPdo()->lastInsertId();

                // If status is completed, add grades
                if ($status == 2) {
                    // Get competencies for this qualification
                    $competencies = DB::table('qualification_competencies')
                        ->where('qual_id', $trainerQual->qualificationID)
                        ->get();

                    // Determine overall grade for this student
                    $overallGrade = $this->getRandomWeighted($gradeDistribution);

                    foreach ($competencies as $competency) {
                        // Add some variation to individual competency grades
                        $variation = rand(-1, 1);
                        $grade = max(1, min(5, $overallGrade + $variation));

                        DB::table('qualification_enrollee_assessor_grades')->insert([
                            'qual_comp_id' => $competency->id,
                            'qual_enrollee_assessor_id' => $enrolleeAssessorId,
                            'grades' => $grade,
                            'created_at' => $updateDate,
                            'updated_at' => $updateDate,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Create working semester and school year for the assessor
     */
    private function createWorkingSemSy($assessorId)
    {
        // Check if record exists
        $exists = DB::table('working_sem_sy')->where('user_id', $assessorId)->exists();

        if (!$exists) {
            DB::table('working_sem_sy')->insert([
                'user_id' => $assessorId,
                'w_semester' => '2nd Semester', // Updated to 2nd Semester
                'w_sy' => '2024-2025', // Updated to 2024-2025
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('working_sem_sy')
                ->where('user_id', $assessorId)
                ->update([
                    'w_semester' => '2nd Semester', // Updated to 2nd Semester
                    'w_sy' => '2024-2025', // Updated to 2024-2025
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Get a random value based on weighted distribution
     */
    private function getRandomWeighted(array $weightedValues)
    {
        $rand = rand(1, array_sum($weightedValues));

        foreach ($weightedValues as $key => $value) {
            $rand -= $value;
            if ($rand <= 0) {
                return $key;
            }
        }

        return array_key_first($weightedValues);
    }
}
