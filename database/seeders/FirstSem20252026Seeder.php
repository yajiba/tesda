<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FirstSem20252026Seeder extends Seeder
{
    /**
     * Run the database seeds for 1st Semester 2025-2026.
     * This seeder creates:
     * - Advising records for all active students
     * - Subject offerings (curriculum_subject_offering) for 1st sem 2025-2026
     * - Enrolled subjects linking students to subject offerings
     * - Working semester/school year record for admin
     */
    public function run(): void
    {
        $semester = '1st';
        $schoolYear = '2025-2026';

        $this->command->info("Creating data for {$semester} Semester {$schoolYear}...");

        // Step 1: Create/Update working_sem_sy for admin
        $this->createWorkingSemSy($semester, $schoolYear);

        // Step 2: Create subject offerings for 1st sem 2025-2026
        $subjectOfferings = $this->createSubjectOfferings($semester, $schoolYear);

        // Step 3: Create advising records for all active students
        $advisings = $this->createAdvisingRecords($semester, $schoolYear);

        // Step 4: Create enrolled subjects for students
        $this->createEnrolledSubjects($advisings, $subjectOfferings);

        $this->command->info("Successfully created data for {$semester} Semester {$schoolYear}!");
    }

    /**
     * Create or update working_sem_sy record for admin (user_id = 1 or first admin)
     */
    private function createWorkingSemSy($semester, $schoolYear)
    {
        $admin = DB::table('users')
            ->where('roles_id', 1) // Admin role
            ->first();

        if ($admin) {
            $exists = DB::table('working_sem_sy')
                ->where('user_id', $admin->id)
                ->exists();

            if ($exists) {
                DB::table('working_sem_sy')
                    ->where('user_id', $admin->id)
                    ->update([
                        'w_semester' => $semester,
                        'w_sy' => $schoolYear,
                        'status' => 1,
                        'updated_at' => Carbon::now(),
                    ]);
                $this->command->info("Updated working_sem_sy for admin (ID: {$admin->id})");
            } else {
                DB::table('working_sem_sy')->insert([
                    'user_id' => $admin->id,
                    'w_semester' => $semester,
                    'w_sy' => $schoolYear,
                    'status' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $this->command->info("Created working_sem_sy for admin (ID: {$admin->id})");
            }
        } else {
            $this->command->warn("No admin user found. Skipping working_sem_sy creation.");
        }
    }

    /**
     * Create subject offerings for the semester and school year
     */
    private function createSubjectOfferings($semester, $schoolYear)
    {
        // Get existing subjects
        $subjects = DB::table('subjects')
            ->where('subj_status', 1)
            ->get();

        if ($subjects->isEmpty()) {
            $this->command->warn("No subjects found. Creating sample subjects...");
            $this->createSampleSubjects();
            $subjects = DB::table('subjects')->where('subj_status', 1)->get();
        }

        // Get trainers
        $trainers = DB::table('users')
            ->where('roles_id', 5) // Trainer role
            ->where('status', 1)
            ->get();

        if ($trainers->isEmpty()) {
            $this->command->warn("No trainers found. Using first available user as trainer...");
            $trainer = DB::table('users')->where('status', 1)->first();
            if ($trainer) {
                $trainers = collect([$trainer]);
            } else {
                $this->command->error("No users found. Cannot create subject offerings.");
                return collect();
            }
        }

        // Get diploma curriculum IDs
        $diplomaCurriculums = DB::table('diploma_curriculum')
            ->where('status', 1)
            ->get();

        if ($diplomaCurriculums->isEmpty()) {
            $this->command->warn("No diploma curriculums found. Creating a default one...");
            $diplomaId = DB::table('diploma')->where('status', 1)->first()->id ?? 1;
            $curriculumId = DB::table('diploma_curriculum')->insertGetId([
                'diplomaID' => $diplomaId,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
            $diplomaCurriculums = collect([(object)['id' => $curriculumId]]);
        }

        $subjectOfferings = collect();
        $sections = ['A', 'B', 'C'];

        // Create subject offerings for each subject
        foreach ($subjects->take(10) as $index => $subject) { // Limit to 10 subjects
            $diplomaCurriculum = $diplomaCurriculums->random();
            $trainer = $trainers->random();
            $section = $sections[$index % count($sections)];

            // Check if subject offering already exists
            $exists = DB::table('curriculum_subject_offering')
                ->where('diplomaCurriculumID', $diplomaCurriculum->id)
                ->where('subjectID', $subject->id)
                ->where('trainerID', $trainer->id)
                ->where('semester', $semester)
                ->where('sy', $schoolYear)
                ->where('section', $section)
                ->exists();

            if (!$exists) {
                $offeringId = DB::table('curriculum_subject_offering')->insertGetId([
                    'diplomaCurriculumID' => $diplomaCurriculum->id,
                    'subjectID' => $subject->id,
                    'trainerID' => $trainer->id,
                    'section' => $section,
                    'semester' => $semester,
                    'sy' => $schoolYear,
                    'status' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                $subjectOfferings->push((object)[
                    'id' => $offeringId,
                    'subjectID' => $subject->id,
                    'diplomaCurriculumID' => $diplomaCurriculum->id,
                ]);
            } else {
                // Get existing offering
                $existing = DB::table('curriculum_subject_offering')
                    ->where('diplomaCurriculumID', $diplomaCurriculum->id)
                    ->where('subjectID', $subject->id)
                    ->where('trainerID', $trainer->id)
                    ->where('semester', $semester)
                    ->where('sy', $schoolYear)
                    ->where('section', $section)
                    ->first();

                if ($existing) {
                    $subjectOfferings->push((object)[
                        'id' => $existing->id,
                        'subjectID' => $subject->id,
                        'diplomaCurriculumID' => $diplomaCurriculum->id,
                    ]);
                }
            }
        }

        $this->command->info("Created/Found {$subjectOfferings->count()} subject offerings");
        return $subjectOfferings;
    }

    /**
     * Create sample subjects if none exist
     */
    private function createSampleSubjects()
    {
        $subjects = [
            ['subj_code' => 'COMP101', 'subj_description' => 'Introduction to Computer Programming', 'units' => 3],
            ['subj_code' => 'COMP102', 'subj_description' => 'Advanced Programming Concepts', 'units' => 3],
            ['subj_code' => 'NETW101', 'subj_description' => 'Network Fundamentals', 'units' => 3],
            ['subj_code' => 'DBMS101', 'subj_description' => 'Database Management Systems', 'units' => 3],
            ['subj_code' => 'WEB101', 'subj_description' => 'Web Development', 'units' => 3],
            ['subj_code' => 'MATH101', 'subj_description' => 'Mathematics for Computing', 'units' => 3],
            ['subj_code' => 'ENG101', 'subj_description' => 'English Communication', 'units' => 3],
            ['subj_code' => 'ETH101', 'subj_description' => 'Ethics and Professional Practice', 'units' => 3],
        ];

        foreach ($subjects as $subject) {
            DB::table('subjects')->insert([
                'subj_code' => $subject['subj_code'],
                'subj_description' => $subject['subj_description'],
                'lec_units' => $subject['units'],
                'lab_units' => 0,
                'units' => $subject['units'],
                'subj_status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }

    /**
     * Create advising records for all active students
     */
    private function createAdvisingRecords($semester, $schoolYear)
    {
        $students = DB::table('users')
            ->where('roles_id', 4) // Student role
            ->where('status', 1)
            ->get();

        $advisings = collect();

        foreach ($students as $student) {
            // Check if advising record already exists
            $exists = DB::table('advising')
                ->where('user_id', $student->id)
                ->where('adv_semester', $semester)
                ->where('adv_sy', $schoolYear)
                ->exists();

            if (!$exists) {
                // Get diploma ID (use first available or default to 1)
                $diploma = DB::table('diploma')
                    ->where('status', 1)
                    ->first();

                $advisingId = DB::table('advising')->insertGetId([
                    'user_id' => $student->id,
                    'diplomaID' => $diploma->id ?? 1,
                    'adv_year_level' => '1st Year',
                    'adv_semester' => $semester,
                    'adv_sy' => $schoolYear,
                    'status' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                $advisings->push((object)['id' => $advisingId, 'user_id' => $student->id]);
            } else {
                // Get existing advising record
                $existing = DB::table('advising')
                    ->where('user_id', $student->id)
                    ->where('adv_semester', $semester)
                    ->where('adv_sy', $schoolYear)
                    ->first();

                if ($existing) {
                    $advisings->push((object)['id' => $existing->id, 'user_id' => $student->id]);
                }
            }
        }

        $this->command->info("Created/Found {$advisings->count()} advising records");
        return $advisings;
    }

    /**
     * Create enrolled subjects for students
     */
    private function createEnrolledSubjects($advisings, $subjectOfferings)
    {
        if ($subjectOfferings->isEmpty()) {
            $this->command->warn("No subject offerings available. Skipping enrolled subjects creation.");
            return;
        }

        $enrolledCount = 0;

        foreach ($advisings as $advising) {
            // Each student enrolls in 3-5 random subjects
            $numSubjects = rand(3, min(5, $subjectOfferings->count()));
            $selectedOfferings = $subjectOfferings->random($numSubjects);

            foreach ($selectedOfferings as $offering) {
                // Check if already enrolled
                $exists = DB::table('advising_enrolled_subjects')
                    ->where('advisingID', $advising->id)
                    ->where('subjectOfferingID', $offering->id)
                    ->exists();

                if (!$exists) {
                    // 70% pass rate (grades 1-3), 30% fail (grades 4-5)
                    // Grade column cannot be NULL, so always assign a grade
                    $grade = rand(1, 100) <= 70 ? rand(1, 3) : rand(4, 5);

                    DB::table('advising_enrolled_subjects')->insert([
                        'advisingID' => $advising->id,
                        'subjectOfferingID' => $offering->id,
                        'status' => 1,
                        'grade' => $grade,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);

                    $enrolledCount++;
                }
            }
        }

        $this->command->info("Created {$enrolledCount} enrolled subject records");
    }
}
