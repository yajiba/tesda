<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Classification;
class ClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Classification::create(['name' => '4Ps Beneficiary']);
        Classification::create(['name' => 'Agrarian Reform Beneficiary']);
        Classification::create(['name' => 'Balik Probinsya']);
        Classification::create(['name' => 'Displaced Workers']);
        Classification::create(['name' => 'Drug Dependents Surrenderees/Surrenderers']);
        Classification::create(['name' => 'Family Members of AFP and PNP Killed-in-Action']);
        Classification::create(['name' => 'Family Members of AFP and PNP Wounded-in-Action']);
        Classification::create(['name' => 'Farmers and Fishermen']);
        Classification::create(['name' => 'Indigenous People & Cultural Communities']);
        Classification::create(['name' => 'Industry Workers']);
        Classification::create(['name' => 'Inmates and Detainees']);
        Classification::create(['name' => 'MILF Beneficiary']);
        Classification::create(['name' => 'Out-of-School-Youth']);
        Classification::create(['name' => 'Overseas Filipino Workers (OFW) Dependents']);
        Classification::create(['name' => 'RCEF-RESP']);
        Classification::create(['name' => 'Rebel Returnees/Decommissioned Combatants']);
        Classification::create(['name' => 'Returning/Repatriated Overseas Filipino Workers (OFW)']);
        Classification::create(['name' => 'Student']);
        Classification::create(['name' => 'TESDA Alumni']);
        Classification::create(['name' => 'TVET Trainers']);
        Classification::create(['name' => 'Uniformed Personnel']);
        Classification::create(['name' => 'Victim of Natural Disasters and Calamities']);
        Classification::create(['name' => 'Wounded-in-Action AFP & PNP Personnel']);
        Classification::create(['name' => 'Others']);
    }
}
