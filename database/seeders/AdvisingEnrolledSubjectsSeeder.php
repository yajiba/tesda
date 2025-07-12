<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdvisingEnrolledSubjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all advising records for 2nd sem, 2024-2025
        $advisings = DB::table('advising')
            ->where('adv_semester', '2nd')
            ->where('adv_sy', '2024-2025')
            ->get();

        // Get a valid subjectOfferingID for 2nd sem, 2024-2025
        $subjectOffering = DB::table('curriculum_subject_offering')
            ->where('semester', '2nd')
            ->where('sy', '2024-2025')
            ->first();
        if (!$subjectOffering) {
            // If none found, just pick any subject offering
            $subjectOffering = DB::table('curriculum_subject_offering')->first();
        }
        if (!$subjectOffering) {
            // No subject offerings at all
            return;
        }

        foreach ($advisings as $advising) {
            // Check if already enrolled
            $exists = DB::table('advising_enrolled_subjects')
                ->where('advisingID', $advising->id)
                ->where('subjectOfferingID', $subjectOffering->id)
                ->exists();
            if (!$exists) {
                DB::table('advising_enrolled_subjects')->insert([
                    'advisingID' => $advising->id,
                    'subjectOfferingID' => $subjectOffering->id,
                    'status' => 1,
                    'grade' => rand(1, 5), // Always assign a random grade between 1 and 5
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
