<?php
/* composer require mbezhanov/faker-provider-collection */
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\User;
use App\Models\Profile;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('en_PH'); // Set the locale to 'en_PH'
        $philippineRegions = [
            'NCR', 'CAR', 'Region I', 'Region II', 'Region III',
            'Region IV-A', 'Region IV-B', 'Region V', 'Region VI',
            'Region VII', 'Region VIII', 'Region IX', 'Region X',
            'Region XI', 'Region XII', 'Region XIII',
        ];
        $philippineProvinces = [
            'NCR' => [
                'Metro Manila',
            ],
            'CAR' => [
                'Abra', 'Apayao', 'Benguet', 'Ifugao', 'Kalinga', 'Mountain Province',
            ],
            'Region I' => [
                'Ilocos Norte', 'Ilocos Sur', 'La Union', 'Pangasinan',
            ],
            'Region II' => [
                'Batanes', 'Cagayan', 'Isabela', 'Nueva Vizcaya', 'Quirino',
            ],
            'Region III' => [
                'Aurora', 'Bataan', 'Bulacan', 'Nueva Ecija', 'Pampanga', 'Tarlac', 'Zambales',
            ],
            'Region IV-A' => [
                'Batangas', 'Cavite', 'Laguna', 'Quezon', 'Rizal',
            ],
            'Region IV-B' => [
                'Marinduque', 'Occidental Mindoro', 'Oriental Mindoro', 'Palawan', 'Romblon',
            ],
            'Region V' => [
                'Albay', 'Camarines Norte', 'Camarines Sur', 'Catanduanes', 'Masbate', 'Sorsogon',
            ],
            'Region VI' => [
                'Aklan', 'Antique', 'Capiz', 'Guimaras', 'Iloilo', 'Negros Occidental',
            ],
            'Region VII' => [
                'Bohol', 'Cebu', 'Negros Oriental', 'Siquijor',
            ],
            'Region VIII' => [
                'Biliran', 'Eastern Samar', 'Leyte', 'Northern Samar', 'Samar', 'Southern Leyte',
            ],
            'Region IX' => [
                'Zamboanga del Norte', 'Zamboanga del Sur', 'Zamboanga Sibugay',
            ],
            'Region X' => [
                'Bukidnon', 'Camiguin', 'Lanao del Norte', 'Misamis Occidental', 'Misamis Oriental',
            ],
            'Region XI' => [
                'Compostela Valley', 'Davao del Norte', 'Davao del Sur', 'Davao Occidental', 'Davao Oriental',
            ],
            'Region XII' => [
                'Cotabato', 'Sarangani', 'South Cotabato', 'Sultan Kudarat',
            ],
            'Region XIII' => [
                'Agusan del Norte', 'Agusan del Sur', 'Dinagat Islands', 'Surigao del Norte', 'Surigao del Sur',
            ],
        ];
        $philippineCities = [
            'NCR' => [
                'Metro Manila' => ['Manila', 'Quezon City', 'Caloocan', 'Las Piñas', 'Makati', 'Malabon', 'Mandaluyong', 'Marikina', 'Muntinlupa', 'Navotas', 'Parañaque', 'Pasay', 'Pasig', 'San Juan', 'Taguig', 'Valenzuela'],
            ],
            'CAR' => [
                'Abra' => ['Bangued'],
                'Apayao' => ['Kabugao'],
                'Benguet' => ['La Trinidad'],
                'Ifugao' => ['Lagawe'],
                'Kalinga' => ['Tabuk'],
                'Mountain Province' => ['Bontoc'],
            ],
            'Region I' => [
                'Ilocos Norte' => ['Laoag'],
                'Ilocos Sur' => ['Vigan'],
                'La Union' => ['San Fernando'],
                'Pangasinan' => ['Lingayen', 'Urdaneta', 'Dagupan'],
            ],
            'Region II' => [
                'Batanes' => ['Basco'],
                'Cagayan' => ['Tuguegarao'],
                'Isabela' => ['Ilagan', 'Cauayan'],
                'Nueva Vizcaya' => ['Bayombong'],
                'Quirino' => ['Cabarroguis'],
            ],
            'Region III' => [
                'Aurora' => ['Baler'],
                'Bataan' => ['Balanga'],
                'Bulacan' => ['Malolos', 'Meycauayan', 'San Jose del Monte'],
                'Nueva Ecija' => ['Palayan', 'Cabanatuan', 'San Jose'],
                'Pampanga' => ['City of San Fernando', 'Angeles'],
                'Tarlac' => ['Tarlac City'],
                'Zambales' => ['Iba', 'Olongapo'],
            ],
            'Region IV-A' => [
                'Batangas' => ['Batangas City', 'Lipa'],
                'Cavite' => ['Cavite City', 'Tagaytay', 'Dasmariñas', 'Imus'],
                'Laguna' => ['Santa Cruz', 'San Pablo', 'Calamba', 'Biñan'],
                'Quezon' => ['Lucena', 'Tayabas'],
                'Rizal' => ['Antipolo', 'Cainta', 'Rodriguez'],
            ],
            'Region IV-B' => [
                'Marinduque' => ['Boac'],
                'Occidental Mindoro' => ['Mamburao'],
                'Oriental Mindoro' => ['Calapan', 'Roxas'],
                'Palawan' => ['Puerto Princesa', 'El Nido'],
                'Romblon' => ['Romblon', 'Odiongan'],
            ],
            'Region V' => [
                'Albay' => ['Legazpi', 'Ligao'],
                'Camarines Norte' => ['Daet'],
                'Camarines Sur' => ['Naga', 'Iriga'],
                'Catanduanes' => ['Virac'],
                'Masbate' => ['Masbate City', 'Sorsogon City'],
                'Sorsogon' => ['Sorsogon City'],
            ],
            'Region VI' => [
                'Aklan' => ['Kalibo'],
                'Antique' => ['San Jose'],
                'Capiz' => ['Roxas City'],
                'Guimaras' => ['Jordan'],
                'Iloilo' => ['Iloilo City'],
                'Negros Occidental' => ['Bacolod', 'Bago'],
            ],
            'Region VII' => [
                'Bohol' => ['Tagbilaran'],
                'Cebu' => ['Cebu City', 'Lapu-Lapu', 'Mandaue'],
                'Negros Oriental' => ['Dumaguete'],
                'Siquijor' => ['Siquijor'],
            ],
            'Region VIII' => [
                'Biliran' => ['Naval'],
                'Eastern Samar' => ['Borongan'],
                'Leyte' => ['Tacloban', 'Ormoc'],
                'Northern Samar' => ['Catarman'],
                'Samar' => ['Catbalogan'],
                'Southern Leyte' => ['Maasin'],
            ],
            'Region IX' => [
                'Zamboanga del Norte' => ['Dipolog'],
                'Zamboanga del Sur' => ['Pagadian'],
                'Zamboanga Sibugay' => ['Ipil'],
            ],
            'Region X' => [
                'Bukidnon' => ['Malaybalay'],
                'Camiguin' => ['Mambajao'],
                'Lanao del Norte' => ['Iligan'],
                'Misamis Occidental' => ['Oroquieta'],
                'Misamis Oriental' => ['Cagayan de Oro', 'Gingoog'],
            ],
            'Region XI' => [
                'Compostela Valley' => ['Nabunturan'],
                'Davao del Norte' => ['Tagum'],
                'Davao del Sur' => ['Digos'],
                'Davao Occidental' => ['Malita'],
                'Davao Oriental' => ['Mati'],
            ],
            'Region XII' => [
                'Cotabato' => ['Kidapawan'],
                'Sarangani' => ['Alabel'],
                'South Cotabato' => ['Koronadal'],
                'Sultan Kudarat' => ['Isulan'],
            ],
            'Region XIII' => [
                'Agusan del Norte' => ['Butuan'],
                'Agusan del Sur' => ['San Francisco'],
                'Dinagat Islands' => ['San Jose'],
                'Surigao del Norte' => ['Surigao City'],
                'Surigao del Sur' => ['Tandag'],
            ],
            // ... Add more regions and provinces as needed...
        ];
        
        for ($i = 0; $i < 1000; $i++) {
            $gender = $faker->randomElement(['Male', 'Female']);
            $title = $gender === 'Male' ? $faker->title('male') : $faker->title('female');
            $firstName = $faker->firstName($gender);

            $mobileNumber = '9' . $faker->numberBetween(100000000, 999999999);

            $region = $faker->randomElement($philippineRegions);
            $province = $faker->randomElement($philippineProvinces[$region]);
            $city = $faker->randomElement($philippineCities[$region][$province]);

            $user = User::create([
                'fname' => $firstName,
                'lname' => $faker->lastName,
                'mname' => $faker->firstNameMale,
                'uli' => bcrypt($mobileNumber),
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                'password' => bcrypt('password'), 
                'roles_id' => $faker->randomElement(['1', '4']),
                'status' => $faker->randomElement(['1', '0']),
            ]);

            Profile::create([
                'user_id' => $user->id,
                'mobile' => $mobileNumber,
                'tel' => $faker->phoneNumber,
                'gender' => $gender,
                'civil_status' => $faker->randomElement(['Single', 'Married', 'Divorced', 'Widowed']),
                'nationality' => 'Filipino',
                'photo' => null, // Set the generated photo data
                'birthdate' => $faker->date('Y-m-d', '-18 years'),
                'birth_region' => $region, // Use the regionName method
                'birth_province' => $province,
                'birth_city' => $city,
                'street' => $faker->streetAddress,
                'barangay' => 'Poblaction',
                'district' => "1",
                'region' => $region, // Use the regionName method
                'province' => $province,
                'city' => $city,
                'guardian_name' => $faker->name,
                'guardian_address' => $faker->address,
                'educational_att' => $faker->sentence,
            ]);
        }
    }
}
