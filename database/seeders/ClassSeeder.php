<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Teacher, Student, Level, Classes, Period};
use Illuminate\Support\Facades\Hash;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $period = Period::first();
        $level = Level::where('name', 'Tahsin 1')->first();

        // Guru
        $guruUser = User::firstOrCreate(
            ['email' => 'guru@mosqube.test'],
            ['name' => 'Ustadz Ahmad', 'password' => Hash::make('password')]
        );
        $guruUser->assignRole('guru');
        $teacher = Teacher::firstOrCreate(['user_id' => $guruUser->id], ['name' => 'Ustadz Ahmad']);

        // Ketua kelas
        $ketuaUser = User::firstOrCreate(
            ['email' => 'ketua@mosqube.test'],
            ['name' => 'Ketua Kelas', 'password' => Hash::make('password')]
        );
        $ketuaUser->assignRole('ketua_kelas');

        // Kelas
        $class = Classes::firstOrCreate(
            ['name' => 'Tahsin 1A'],
            [
                'level_id' => $level->id,
                'teacher_id' => $teacher->id,
                // 'class_president_id' => $ketuaUser->id,
                'period_id' => $period->id,
            ]
        );

        // Siswa
        for ($i=1; $i<=5; $i++) {
            $studentUser = User::firstOrCreate(
                ['email' => "siswa{$i}@mosqube.test"],
                ['name' => "Siswa {$i}", 'password' => Hash::make('password')]
            );
            $studentUser->assignRole('siswa');

            Student::firstOrCreate(
                ['user_id' => $studentUser->id],
                [
                    'student_number' => 'NIS'.$i,
                    'full_name' => "Siswa {$i}",
                    'class_id' => $class->id,
                    'status' => 'active',
                ]
            );
        }
    }
}

