<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $schoolClass = SchoolClass::firstOrCreate([
            'class_name' => '7A',
            'academic_year' => '2026/2027',
        ]);

        Subject::firstOrCreate([
            'subject_code' => 'MTK',
        ], [
            'subject_name' => 'Matematika',
        ]);

        $password = Hash::make('password');

        User::firstOrCreate(['email' => 'admin@school.test'], [
            'name' => 'Administrator',
            'password' => $password,
            'role' => 'admin',
        ]);

        User::firstOrCreate(['email' => 'guru@school.test'], [
            'name' => 'Guru Demo',
            'password' => $password,
            'role' => 'guru',
        ]);

        User::firstOrCreate(['email' => 'siswa@school.test'], [
            'name' => 'Siswa Demo',
            'password' => $password,
            'role' => 'siswa',
            'class_id' => $schoolClass->id,
        ]);
    }
}
