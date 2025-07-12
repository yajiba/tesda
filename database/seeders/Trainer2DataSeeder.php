<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Trainer2DataSeeder extends Seeder
{
    /**
     * Run the database seeds to create comprehensive data for trainer ID 2.
     *
     * @return void
     */
    public function run()
    {
        $trainerId = 2;

        // 1. Add educational qualifications
        $this->createEducationalQualifications($trainerId);

        // 2. Add TMC certifications
        $this->createTMCCertifications($trainerId);

        // 3. Add NTTC certifications
        $this->createNTTCCertifications($trainerId);

        // 4. Add training schedules
        $this->createTrainingSchedules($trainerId);
    }

    /**
     * Create educational qualifications
     */
    private function createEducationalQualifications($trainerId)
    {
        $qualifications = [
            [
                'trainerID' => $trainerId,
                'qualificationID' => 1, // Computer Systems Servicing
                'tq_status' => 1,
                'tq_type' => 2,
                'date_started' => '2024-06-01',
                'date_finished' => '2024-10-30',
                'date_assessment' => '2024-11-15',
                'sy' => '2024-2025',
                'area_conducted' => 'TESDA Training Center',
                'learning_delivery' => 'Face to Face',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trainerID' => $trainerId,
                'qualificationID' => 2, // Programming
                'tq_status' => 1,
                'tq_type' => 2,
                'date_started' => '2024-07-01',
                'date_finished' => '2024-11-30',
                'date_assessment' => '2024-12-15',
                'sy' => '2024-2025',
                'area_conducted' => 'TESDA Training Center',
                'learning_delivery' => 'Blended Learning',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trainerID' => $trainerId,
                'qualificationID' => 3, // Web Development
                'tq_status' => 1,
                'tq_type' => 2,
                'date_started' => '2024-08-01',
                'date_finished' => '2024-12-30',
                'date_assessment' => '2025-01-15',
                'sy' => '2024-2025',
                'area_conducted' => 'TESDA Training Center',
                'learning_delivery' => 'Online',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        // First, delete existing educational qualifications for this trainer
        DB::table('trainer_qualifications')
            ->where('trainerID', $trainerId)
            ->where('tq_type', 2)
            ->delete();

        // Then insert new qualifications
        DB::table('trainer_qualifications')->insert($qualifications);
    }

    /**
     * Create TMC certifications
     */
    private function createTMCCertifications($trainerId)
    {
        $tmcCertifications = [
            [
                'trainer_assessor_tmcID' => $trainerId,
                'owner_type' => 'Trainer',
                'certificate_no' => 'TMC-2024-001',
                'level' => 'Level I',
                'issued_on' => '2024-01-15',
                'valid_until' => '2027-01-15',
                'ta_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trainer_assessor_tmcID' => $trainerId,
                'owner_type' => 'Trainer',
                'certificate_no' => 'TMC-2024-002',
                'level' => 'Level II',
                'issued_on' => '2024-02-20',
                'valid_until' => '2027-02-20',
                'ta_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trainer_assessor_tmcID' => $trainerId,
                'owner_type' => 'Trainer',
                'certificate_no' => 'TMC-2024-003',
                'level' => 'Level III',
                'issued_on' => '2024-03-25',
                'valid_until' => '2027-03-25',
                'ta_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        // First, delete existing TMC certifications for this trainer
        DB::table('trainer_assessor_tmc')
            ->where('trainer_assessor_tmcID', $trainerId)
            ->where('owner_type', 'Trainer')
            ->delete();

        // Then insert new TMC certifications
        DB::table('trainer_assessor_tmc')->insert($tmcCertifications);
    }

    /**
     * Create NTTC certifications
     */
    private function createNTTCCertifications($trainerId)
    {
        $nttcCertifications = [
            [
                'trainer_assessor_ID' => $trainerId,
                'owner_type' => 'Trainer',
                'qualificationID' => 1,
                'certificate_no' => 'NTTC-2024-001',
                'issued_on' => '2024-01-15',
                'valid_until' => '2027-01-15',
                'ta_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trainer_assessor_ID' => $trainerId,
                'owner_type' => 'Trainer',
                'qualificationID' => 2,
                'certificate_no' => 'NTTC-2024-002',
                'issued_on' => '2024-02-20',
                'valid_until' => '2027-02-20',
                'ta_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'trainer_assessor_ID' => $trainerId,
                'owner_type' => 'Trainer',
                'qualificationID' => 3,
                'certificate_no' => 'NTTC-2024-003',
                'issued_on' => '2024-03-25',
                'valid_until' => '2027-03-25',
                'ta_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        // First, delete existing NTTC certifications for this trainer
        DB::table('trainer_assessor_nttc')
            ->where('trainer_assessor_ID', $trainerId)
            ->where('owner_type', 'Trainer')
            ->delete();

        // Then insert new NTTC certifications
        DB::table('trainer_assessor_nttc')->insert($nttcCertifications);
    }

    /**
     * Create training schedules with enrolled students
     */
    private function createTrainingSchedules($trainerId)
    {
        // Get some random student IDs
        $studentIds = DB::table('users')
            ->where('roles_id', 4) // Student role
            ->where('status', 1)
            ->pluck('id')
            ->toArray();

        if (empty($studentIds)) {
            return; // No students available
        }

        // Get trainer's current qualifications
        $trainerQuals = DB::table('trainer_qualifications')
            ->where('trainerID', $trainerId)
            ->where('sy', '2024-2025')
            ->get();

        foreach ($trainerQuals as $qual) {
            // Enroll 5-10 students in each qualification
            $enrollCount = rand(5, 10);
            for ($i = 0; $i < $enrollCount; $i++) {
                $studentId = $studentIds[array_rand($studentIds)];

                // Create qualification enrollee
                DB::table('qualification_enrollee')->insert([
                    'trainer_qualID' => $qual->id,
                    'user_id' => $studentId,
                    'scholarship' => rand(0, 1) ? 'TWSP' : 'STEP',
                    'qe_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
