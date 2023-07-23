<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('en_PH');
        
        for ($i = 0; $i < 1000; $i++) {
            $gender = $faker->randomElement(['Male', 'Female']);

            $title = $gender === 'Male' ? $faker->title('male') : $faker->title('female');
            $firstName = $faker->firstName($gender);

            $fullName = $title . ' ' . $firstName;

            // Generate Philippine mobile number with a random provider prefix
            $mobilePrefixes = ['0817', '0905', '0906', '0915', '0916', '0917', '0925', '0926', '0927', '0935', '0936', '0937', '0945', '0956', '0957', '0975', '0977', '0979', '0995', '0996', '0997'];
            $mobileNumber = $faker->randomElement($mobilePrefixes) . $faker->numberBetween(1000000, 9999999);

            User::create([
                'fname' => $firstName,
                'lname' => $faker->lastName,
                'mname' => $faker->firstNameMale,
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                'password' => bcrypt('password'), // You may set a default password
                'address' => $faker->address,
                'contact_no' => $mobileNumber,
                'gender' => $gender,
                'roles_id' => $faker->randomElement(['1', '4']),
                'birthdate' => $faker->date('Y-m-d', '-18 years'), // Generate birthdates within the last 18 years
                'status' => $faker->randomElement(['1', '0']),
            ]);
        }
    }
}
