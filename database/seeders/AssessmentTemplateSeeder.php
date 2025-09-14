<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{AssessmentTemplate, Level, User};

class AssessmentTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $level = Level::where('name', 'Tahsin 1')->first();
        $creator = User::whereHas('roles', fn($q) => $q->where('name','staff'))->first()
            ?? User::whereHas('roles', fn($q) => $q->where('name','super_admin'))->first();

        $structure = [
            [
                "group" => "KETERAMPILAN",
                "weight" => 80,
                "items" => [
                    ["code" => "ketelitian_huruf", "label" => "Ketelitian Huruf"],
                    ["code" => "ketelitian_harokat", "label" => "Ketelitian Harokat"],
                    ["code" => "tajwid", "label" => "Tajwid"],
                    ["code" => "kelancaran", "label" => "Kelancaran Bacaan"]
                ]
            ],
            [
                "group" => "HAFALAN",
                "weight" => 10,
                "items" => [
                    ["code" => "hafalan_doa", "label" => "Hafalan Doa Harian"],
                    ["code" => "hafalan_surah_pendek", "label" => "Hafalan Surah Pendek"]
                ]
            ],
            [
                "group" => "KEILMUAN",
                "weight" => 10,
                "items" => [
                    ["code" => "pengetahuan_tajwid", "label" => "Pengetahuan Tajwid Dasar"]
                ]
            ]
        ];

        AssessmentTemplate::firstOrCreate(
            ['name' => 'KHS Tahsin Tingkat 1'],
            [
                'level_id' => $level->id,
                'structure' => $structure,
                'created_by' => $creator->id,
            ]
        );
    }
}
