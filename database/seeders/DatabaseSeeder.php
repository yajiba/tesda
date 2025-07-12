<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Uncomment the seeders you want to run
        // $this->call(RoleSeeder::class);
        // $this->call(UserSeeder::class);
        // $this->call(ClassificationSeeder::class);
        // $this->call(DocumentSeeder::class);

        // Test data for assessor dashboard and analytics
        $this->call(AssessorDataSeeder::class);

        // Test data for trainers with comprehensive information
        $this->call(TrainerDataSeeder::class);

        // Additional data for trainer ID 2
        $this->call(Trainer2DataSeeder::class);

        // Fix missing grade entries for enrollee 4374
        $this->call(FixEnrolleeGradesSeeder::class);

        // Test data for student dashboard
        $this->call(StudentDataSeeder::class);

        // Create qualification competencies
        $this->call(QualificationCompetenciesSeeder::class);
    }
}
