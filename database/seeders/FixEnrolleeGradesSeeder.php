<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixEnrolleeGradesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get the trainer qualification and verify it belongs to trainer ID 2
        $trainerQual = DB::table('trainer_qualifications')
            ->where('id', 4374)
            ->where('trainerID', 2)
            ->first();

        if (!$trainerQual) {
            $this->command->error('Trainer qualification 4374 not found or does not belong to trainer ID 2!');
            return;
        }

        $this->command->info('Found qualification: ' . $trainerQual->id);

        // Get all enrollees for this qualification
        $enrollees = DB::table('qualification_enrollee')
            ->where('trainer_qualID', $trainerQual->id)
            ->get();

        if ($enrollees->isEmpty()) {
            $this->command->error('No enrollees found for this qualification!');
            return;
        }

        $this->command->info('Found ' . $enrollees->count() . ' enrollees.');

        // Get all competencies for this qualification
        $competencies = DB::table('qualification_competencies')
            ->where('qual_id', $trainerQual->qualificationID)
            ->get();

        if ($competencies->isEmpty()) {
            $this->command->error('No competencies found for this qualification!');
            return;
        }

        $this->command->info('Found ' . $competencies->count() . ' competencies.');

        // For each enrollee
        foreach ($enrollees as $enrollee) {
            $this->command->info('Processing enrollee ID: ' . $enrollee->id);

            // For each competency, check if a grade entry exists, if not create it
            foreach ($competencies as $competency) {
                $existingGrade = DB::table('enrollee_grade')
                    ->where('qual_comp_id', $competency->id)
                    ->where('qual_enrollee_id', $enrollee->id)
                    ->first();

                if (!$existingGrade) {
                    DB::table('enrollee_grade')->insert([
                        'qual_comp_id' => $competency->id,
                        'qual_enrollee_id' => $enrollee->id,
                        'grades' => 0.00, // Default grade
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $this->command->info('Created grade entry for competency: ' . $competency->comp_desc);
                } else {
                    $this->command->line('Grade entry already exists for competency: ' . $competency->comp_desc);
                }
            }
        }

        $this->command->info('Grade entries fix completed!');
    }
}
