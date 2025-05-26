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


        for ($i = 0; $i < 1000; $i++) {
            $gender = $faker->randomElement(['Male', 'Female']);
            $title = $gender === 'Male' ? $faker->title('male') : $faker->title('female');
            $firstName = $faker->firstName($gender);

            $mobileNumber = '9' . $faker->numberBetween(100000000, 999999999);



            $user = User::create([
                'fname' => $firstName,
                'lname' => $faker->lastName,
                'mname' => $faker->firstNameMale,
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'roles_id' => $faker->randomElement(['2','3','4','5']),
                'status' => $faker->randomElement(['1', '0']),
            ]);

            Profile::create([
                'user_id' => $user->id,
                'mobile' => $mobileNumber,
                'uli' => bcrypt($mobileNumber),
                'tel' => $faker->phoneNumber,
                'gender' => $gender,
                'civil_status' => $faker->randomElement(['Single', 'Married', 'Divorced', 'Widowed']),
                'nationality' => 'Filipino',
                'photo' => "/assets/media/svg/avatars/048-boy-21.svg", // Set the generated photo data
                'birthdate' => $faker->date('Y-m-d', '-15 years'),
                'birth_region' => "110000000", // Use the regionName method
                'birth_province' =>  $faker->randomElement(['1182','1123','1124','1186','1125']),
                'birth_city' =>  $faker->randomElement(['112501','112502','112503','112504','112505','112509','112506','112507','112508','112510','112511']),
                'birth_postal' => $faker->numberBetween(8200 , 8210),
                'street' => $faker->streetAddress,
                'barangay' => $faker->randomElement(['112507001','112507003','112507006','112507008','112507009','112507010','112507011','112507013','112507014','112507015','112507016','112507017','112507019','112507021','112507022','112507024','112507028','112507029','112507030','112507032','112507033']),
                'postal' => $faker->numberBetween(8200 , 8210),
                'full_address' => $faker->address,
                'add_region' => "Davao Region",
                'add_province' => "Davao Oriental",
                'add_city' => "Lupon",
                'add_barangay' => "Poblacion",
                'region' => '110000000', // Use the regionName method
                'province' => $faker->randomElement(['1182','1123','1124','1186','1125']),
                'city' =>  $faker->randomElement(['112501','112502','112503','112504','112505','112509','112506','112507','112508','112510','112511']),
                'guardian_name' => $faker->name,
                'guardian_address' => $faker->address,
                'highschool' => $faker->randomElement(['LVHS','LCNHS']),
                'high_year_graduated' => $faker->randomElement(['2009']),
                'elementary' => $faker->randomElement(['Central 1','Central 2']),
                'elem_year_graduated' => $faker->randomElement(['1996']),
                'educational_att' => $faker->randomElement(['College','Undergraduate']),
                'classifications' => "[1,3,5,6]",
                'submitted_documents' => "[1,4,5,7]",
            ]);
        }
    }
}
