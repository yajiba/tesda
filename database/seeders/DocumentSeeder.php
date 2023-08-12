<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Document;
class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Document::create(['name' => 'Enrollment Form']);  
        Document::create(['name' => 'Birth Certificate (Photocopy)']); 
        Document::create(['name' => 'Report Card (Form138)']); 
        Document::create(['name' => 'Marriage Contract (Photocopy)']); 
        Document::create(['name' => 'Good Moral Character Certificate']); 
        Document::create(['name' => 'Honorable Dismissal']); 
        Document::create(['name' => 'Endorsement from Barangay Captain']); 
        Document::create(['name' => 'Medical Certificate']); 
        Document::create(['name' => '2 Passport size Picture']); 
        Document::create(['name' => '4 1x1 size Picture']); 
        Document::create(['name' => 'TOR']); 
        Document::create(['name' => 'Form 137A']); 
        Document::create(['name' => 'YP4C Result']); 
        Document::create(['name' => 'NCAE Result']); 
        Document::create(['name' => 'Student Clearance Form']); 
        Document::create(['name' => 'Promisory Note']); 
        Document::create(['name' => 'Others']); 
    }
}
