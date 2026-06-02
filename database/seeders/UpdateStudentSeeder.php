<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Classroom;

class UpdateStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all classrooms
        $classrooms = Classroom::all();
        
        if ($classrooms->isEmpty()) {
            $this->command->info('No classrooms found. Please run ClassroomSeeder first.');
            return;
        }

        // Create some sample students if none exist
        if (Student::count() == 0) {
            $students = [
                [
                    'student_id' => 'STU001',
                    'name' => 'សុខ វិចិត្រា',
                    'gender' => 'Female',
                    'dob' => '2010-03-15',
                    'phone' => '012345678',
                    'address' => 'ភ្នំពេញ, កម្ពុជា',
                ],
                [
                    'student_id' => 'STU002',
                    'name' => 'លី ដារ៉ា',
                    'gender' => 'Male',
                    'dob' => '2009-07-22',
                    'phone' => '012345679',
                    'address' => 'សៀមរាប, កម្ពុជា',
                ],
                [
                    'student_id' => 'STU003',
                    'name' => 'ចាន់ សុភា',
                    'gender' => 'Female',
                    'dob' => '2010-11-08',
                    'phone' => '012345680',
                    'address' => 'បាត់ដំបង, កម្ពុជា',
                ],
                [
                    'student_id' => 'STU004',
                    'name' => 'ពេជ្រ សុវណ្ណ',
                    'gender' => 'Male',
                    'dob' => '2009-12-03',
                    'phone' => '012345681',
                    'address' => 'កំពត, កម្ពុជា',
                ],
                [
                    'student_id' => 'STU005',
                    'name' => 'មាស ចន្ទនី',
                    'gender' => 'Female',
                    'dob' => '2010-05-18',
                    'phone' => '012345682',
                    'address' => 'កណ្តាល, កម្ពុជា',
                ],
                [
                    'student_id' => 'STU006',
                    'name' => 'ហេង សុភ័ក្ត្រ',
                    'gender' => 'Male',
                    'dob' => '2008-09-12',
                    'phone' => '012345683',
                    'address' => 'ព្រះសីហនុ, កម្ពុជា',
                ],
            ];

            foreach ($students as $index => $studentData) {
                // Assign to random classroom
                $classroom = $classrooms->random();
                $studentData['classroom_id'] = $classroom->id;
                
                Student::create($studentData);
            }
        } else {
            // Update existing students with random classroom assignments
            $students = Student::whereNull('classroom_id')->get();
            
            foreach ($students as $student) {
                $classroom = $classrooms->random();
                $student->update(['classroom_id' => $classroom->id]);
            }
        }

        $this->command->info('Students updated with classroom assignments successfully!');
    }
}