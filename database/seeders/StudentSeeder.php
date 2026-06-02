<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 50; $i++) {
            Student::create([
                'student_id' => 'STU' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'name' => $faker->name(),
                'gender' => $faker->randomElement(['Male', 'Female']),
                'dob' => $faker->dateTimeBetween('-18 years', '-10 years')->format('Y-m-d'),
                'phone' => $faker->phoneNumber(),
                'address' => $faker->address(),
                'photo' => null,
            ]);
        }
    }
}
