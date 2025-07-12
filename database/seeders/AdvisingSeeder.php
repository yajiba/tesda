<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdvisingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = DB::table('users')
            ->where('roles_id', 4)
            ->where('status', 1)
            ->get();

        foreach ($students as $student) {
            // Check if advising record already exists for this student for 2nd sem 2024-2025
            $exists = DB::table('advising')
                ->where('user_id', $student->id)
                ->where('adv_semester', '2nd')
                ->where('adv_sy', '2024-2025')
                ->exists();
            if (!$exists) {
                DB::table('advising')->insert([
                    'user_id' => $student->id,
                    'diplomaID' => 1, // or set to a valid diplomaID
                    'adv_year_level' => '1st Year',
                    'adv_semester' => '2nd',
                    'adv_sy' => '2024-2025',
                    'status' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
