<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Classroom;

class ClassroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classrooms = [
            [
                'name' => 'A',
                'grade' => 'ថ្នាក់ទី១',
                'description' => 'ថ្នាក់ទី១ សម្រាប់កុមារអាយុ ៦-៧ ឆ្នាំ',
                'capacity' => 30,
                'room_number' => '101',
                'is_active' => true,
            ],
            [
                'name' => 'B',
                'grade' => 'ថ្នាក់ទី១',
                'description' => 'ថ្នាក់ទី១ សម្រាប់កុមារអាយុ ៦-៧ ឆ្នាំ',
                'capacity' => 30,
                'room_number' => '102',
                'is_active' => true,
            ],
            [
                'name' => 'A',
                'grade' => 'ថ្នាក់ទី២',
                'description' => 'ថ្នាក់ទី២ សម្រាប់កុមារអាយុ ៧-៨ ឆ្នាំ',
                'capacity' => 32,
                'room_number' => '201',
                'is_active' => true,
            ],
            [
                'name' => 'B',
                'grade' => 'ថ្នាក់ទី២',
                'description' => 'ថ្នាក់ទី២ សម្រាប់កុមារអាយុ ៧-៨ ឆ្នាំ',
                'capacity' => 32,
                'room_number' => '202',
                'is_active' => true,
            ],
            [
                'name' => 'A',
                'grade' => 'ថ្នាក់ទី៣',
                'description' => 'ថ្នាក់ទី៣ សម្រាប់កុមារអាយុ ៨-៩ ឆ្នាំ',
                'capacity' => 35,
                'room_number' => '301',
                'is_active' => true,
            ],
            [
                'name' => 'ពិសេស',
                'grade' => 'ថ្នាក់ទី៦',
                'description' => 'ថ្នាក់ពិសេសសម្រាប់សិស្សពូកែ',
                'capacity' => 25,
                'room_number' => 'A-01',
                'is_active' => true,
            ],
        ];

        foreach ($classrooms as $classroom) {
            Classroom::create($classroom);
        }
    }
}