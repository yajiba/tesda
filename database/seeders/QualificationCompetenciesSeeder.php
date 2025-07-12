<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QualificationCompetenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all qualifications
        $qualifications = DB::table('qualification')->get();

        foreach ($qualifications as $qualification) {
            $this->createCompetenciesForQualification($qualification->id, $qualification->qual_code);
        }

        $this->command->info('Qualification competencies created successfully!');
    }

    /**
     * Create competencies for a specific qualification
     */
    private function createCompetenciesForQualification($qualId, $qualCode)
    {
        $competencies = [];

        // Basic competencies (3)
        $competencies[] = [
            'qual_id' => $qualId,
            'comp_category' => 'Basic',
            'comp_desc' => 'Participate in workplace communication',
            'comp_status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $competencies[] = [
            'qual_id' => $qualId,
            'comp_category' => 'Basic',
            'comp_desc' => 'Work in a team environment',
            'comp_status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $competencies[] = [
            'qual_id' => $qualId,
            'comp_category' => 'Basic',
            'comp_desc' => 'Practice career professionalism',
            'comp_status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Common competencies (3)
        $competencies[] = [
            'qual_id' => $qualId,
            'comp_category' => 'Common',
            'comp_desc' => 'Apply quality standards',
            'comp_status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $competencies[] = [
            'qual_id' => $qualId,
            'comp_category' => 'Common',
            'comp_desc' => 'Perform computer operations',
            'comp_status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $competencies[] = [
            'qual_id' => $qualId,
            'comp_category' => 'Common',
            'comp_desc' => 'Use mathematical concepts and techniques',
            'comp_status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Core competencies (3) - specific to qualification
        switch ($qualCode) {
            case 'ICTPRG001':
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Apply programming fundamentals',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Create and maintain databases',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Develop and deploy applications',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                break;

            case 'ICTNET001':
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Configure network systems',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Maintain network security',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Troubleshoot network issues',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                break;

            case 'ICTDBS001':
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Design database systems',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Implement database solutions',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Optimize database performance',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                break;

            case 'ICTGAM001':
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Develop game concepts',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Create game assets',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Implement game mechanics',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                break;

            case 'ICTMOB001':
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Design mobile applications',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Develop mobile apps',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Deploy mobile applications',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                break;

            default:
                // Generic core competencies
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Apply technical skills',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Implement solutions',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $competencies[] = [
                    'qual_id' => $qualId,
                    'comp_category' => 'Core',
                    'comp_desc' => 'Maintain systems',
                    'comp_status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                break;
        }

        // Insert competencies
        foreach ($competencies as $competency) {
            DB::table('qualification_competencies')->insert($competency);
        }
    }
}
