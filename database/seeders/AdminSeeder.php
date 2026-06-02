<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::updateOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name'      => 'អ្នកគ្រប់គ្រង',
                'email'     => 'admin@school.com',
                'password'  => Hash::make('password'),
                'role'      => 'super_admin',
                'is_active' => true,
            ]
        );

        // Teacher account
        User::updateOrCreate(
            ['email' => 'teacher@school.com'],
            [
                'name'      => 'គ្រូបង្រៀន',
                'email'     => 'teacher@school.com',
                'password'  => Hash::make('password'),
                'role'      => 'teacher',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Admin accounts created:');
        $this->command->info('   Email: admin@school.com | Password: password');
        $this->command->info('   Email: teacher@school.com | Password: password');
    }
}
