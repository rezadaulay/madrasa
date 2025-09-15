<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'name' => 'Tahsin 1',
                'description' => 'Pemula tahsin',
                'assessment_structure' => [
                    [
                        "group" => "KETERAMPILAN",
                        "weight" => 80,
                        "items" => [
                            ["code" => "ketelitian_huruf", "label" => "Ketelitian Huruf"],
                            ["code" => "ketelitian_harokat", "label" => "Ketelitian Harokat"],
                            ["code" => "tajwid", "label" => "Tajwid"],
                            ["code" => "kelancaran", "label" => "Kelancaran Bacaan"],
                        ]
                    ],
                    [
                        "group" => "HAFALAN",
                        "weight" => 10,
                        "items" => [
                            ["code" => "hafalan_doa", "label" => "Hafalan Doa Harian"],
                            ["code" => "hafalan_surah_pendek", "label" => "Hafalan Surah Pendek"],
                        ]
                    ],
                    [
                        "group" => "KEILMUAN",
                        "weight" => 10,
                        "items" => [
                            ["code" => "pengetahuan_tajwid", "label" => "Pengetahuan Tajwid Dasar"],
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Tartil 1',
                'description' => 'Pemula tartil',
                'assessment_structure' => [
                    [
                        "group" => "KETERAMPILAN",
                        "weight" => 80,
                        "items" => [
                            ["code" => "tajwid_tilawah", "label" => "Tajwid dalam Tilawah"],
                            ["code" => "fasohah", "label" => "Fasohah Bacaan"],
                            ["code" => "lagu_irama", "label" => "Lagu/Irama Bacaan"],
                        ]
                    ],
                    [
                        "group" => "HAFALAN",
                        "weight" => 10,
                        "items" => [
                            ["code" => "hafalan_juz30", "label" => "Hafalan Juz 30"],
                        ]
                    ],
                    [
                        "group" => "KEILMUAN",
                        "weight" => 10,
                        "items" => [
                            ["code" => "pemahaman_ilmu_quran", "label" => "Ilmu Tajwid Lanjutan"],
                        ]
                    ]
                ]
            ],
        ];

        foreach ($levels as $level) {
            Level::updateOrCreate(
                ['name' => $level['name']],
                [
                    'description' => $level['description'],
                    'assessment_structure' => $level['assessment_structure'],
                ]
            );
        }
    }
}
