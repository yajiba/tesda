<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;

class TrainerDataSeeder extends Seeder
{
    /**
     * Run the database seeds to create comprehensive trainer data.
     *
     * @return void
     */
    public function run()
    {
        // Create test trainers with detailed profiles
        $this->createTrainers();

        // Create qualifications if not enough exist
        $qualCount = DB::table('qualification')->count();
        if ($qualCount < 5) {
            $this->createQualifications(5 - $qualCount);
        }

        // Get qualification IDs
        $qualifications = DB::table('qualification')->pluck('id')->toArray();

        // Create trainer qualifications and certifications
        $trainers = User::where('roles_id', 5)->get();
        foreach ($trainers as $trainer) {
            $this->createTrainerProfile($trainer);
            $this->createTrainerQualifications($trainer->id, $qualifications);
            $this->createTrainerCertifications($trainer->id);
        }
    }

    /**
     * Create test trainers with detailed information
     */
    private function createTrainers()
    {
        $trainers = [
            [
                'fname' => 'Maria',
                'mname' => 'Santos',
                'lname' => 'Cruz',
                'email' => 'maria.cruz@tesda.gov.ph',
                'specialization' => 'Computer Programming',
                'teaching_exp' => '10 years',
                'industry_exp' => '5 years',
                'background' => 'Former Software Developer at Tech Corp',
            ],
            [
                'fname' => 'Juan',
                'mname' => 'Dela',
                'lname' => 'Torre',
                'email' => 'juan.torre@tesda.gov.ph',
                'specialization' => 'Network Administration',
                'teaching_exp' => '8 years',
                'industry_exp' => '7 years',
                'background' => 'Certified Network Engineer',
            ],
            [
                'fname' => 'Ana',
                'mname' => 'Reyes',
                'lname' => 'Garcia',
                'email' => 'ana.garcia@tesda.gov.ph',
                'specialization' => 'Database Management',
                'teaching_exp' => '12 years',
                'industry_exp' => '6 years',
                'background' => 'Database Administrator and Consultant',
            ],
        ];

        foreach ($trainers as $trainerData) {
            $user = User::create([
                'fname' => $trainerData['fname'],
                'mname' => $trainerData['mname'],
                'lname' => $trainerData['lname'],
                'email' => $trainerData['email'],
                'password' => Hash::make('password123'),
                'roles_id' => 5, // Trainer role
                'status' => 1,
            ]);

            DB::table('user_profile')->insert([
                'user_id' => $user->id,
                'uli' => 'TR' . str_pad($user->id, 6, '0', STR_PAD_LEFT),
                'mobile' => '09' . rand(100000000, 999999999),
                'gender' => rand(0, 1) ? 'Male' : 'Female',
                'civil_status' => 'Single',
                'nationality' => 'Filipino',
                'specialization' => $trainerData['specialization'],
                'teaching_experience' => $trainerData['teaching_exp'],
                'industry_experience' => $trainerData['industry_exp'],
                'professional_background' => $trainerData['background'],
                'teaching_methodology' => 'Blended Learning, Project-Based Training',
                'languages' => 'English, Filipino',
                'birthdate' => Carbon::now()->subYears(rand(30, 50))->format('Y-m-d'),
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
                'guardian_name' => 'Emergency Contact',
                'guardian_address' => 'Emergency Address',
                'educational_att' => "Bachelor's Degree",
                'elementary' => 'Sample Elementary School',
                'elem_year_graduated' => Carbon::now()->subYears(rand(35, 45))->year,
                'highschool' => 'Sample High School',
                'high_year_graduated' => Carbon::now()->subYears(rand(30, 40))->year,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Create trainer profile with additional professional information
     */
    private function createTrainerProfile($trainer)
    {
        // Add certifications
        $certifications = [
            'TESDA Trainer's Methodology Certificate Level I',
            'CompTIA Security+ Certification',
            'Cisco Certified Network Associate (CCNA)',
            'Microsoft Certified Trainer',
        ];

        // Add research and publications
        $publications = [
            'Best Practices in Technical Education',
            'Innovation in TVET Training Methods',
            'Impact of Online Learning in Technical Education',
        ];

        DB::table('user_profile')
            ->where('user_id', $trainer->id)
            ->update([
                'certifications' => json_encode(array_slice($certifications, 0, rand(1, count($certifications)))),
                'research_publications' => json_encode(array_slice($publications, 0, rand(1, count($publications)))),
                'updated_at' => now(),
            ]);
    }

    /**
     * Create trainer qualifications
     */
    private function createTrainerQualifications($trainerId, $qualifications)
    {
        foreach ($qualifications as $qualId) {
            if (rand(0, 1) == 1) { // 50% chance to add this qualification
                $dateStarted = Carbon::now()->subMonths(rand(1, 6));
                $dateFinished = Carbon::parse($dateStarted)->addMonths(rand(3, 5));

                DB::table('trainer_qualifications')->insert([
                    'trainerID' => $trainerId,
                    'qualificationID' => $qualId,
                    'tq_status' => 1,
                    'tq_type' => rand(1, 2), // Mix of taught and educational background
                    'date_started' => $dateStarted,
                    'date_finished' => $dateFinished,
                    'date_assessment' => Carbon::parse($dateFinished)->addDays(rand(5, 15)),
                    'sy' => '2024-2025',
                    'area_conducted' => 'TESDA Training Center',
                    'learning_delivery' => rand(0, 1) ? 'Face to Face' : 'Blended Learning',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Create trainer certifications (TMC and NTTC)
     */
    private function createTrainerCertifications($trainerId)
    {
        // Create TMC (Trainer's Methodology Certificate)
        $tmcLevels = ['I', 'II', 'III'];
        foreach ($tmcLevels as $level) {
            if (rand(0, 1) == 1) { // 50% chance to have each level
                $issuedDate = Carbon::now()->subMonths(rand(12, 36));

                DB::table('trainer_assessor_tmc')->insert([
                    'trainer_assessor_tmcID' => $trainerId,
                    'owner_type' => 'Trainer',
                    'certificate_no' => 'TMC-' . strtoupper(substr(md5(rand()), 0, 8)),
                    'issued_on' => $issuedDate,
                    'valid_until' => Carbon::parse($issuedDate)->addYears(3),
                    'level' => $level,
                    'ta_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Create NTTC (National TVET Trainer Certificate)
        $qualifications = DB::table('qualification')->get();
        foreach ($qualifications as $qual) {
            if (rand(0, 1) == 1) { // 50% chance to have NTTC for each qualification
                $issuedDate = Carbon::now()->subMonths(rand(12, 36));

                DB::table('trainer_assessor_nttc')->insert([
                    'trainer_assessor_ID' => $trainerId,
                    'qualificationID' => $qual->id,
                    'owner_type' => 'Trainer',
                    'certificate_no' => 'NTTC-' . strtoupper(substr(md5(rand()), 0, 8)),
                    'issued_on' => $issuedDate,
                    'valid_until' => Carbon::parse($issuedDate)->addYears(3),
                    'level' => rand(0, 1) ? 'II' : 'III',
                    'ta_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Create test qualifications if needed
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
}
