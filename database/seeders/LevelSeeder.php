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
                'default_weights' => ['keterampilan' => 80, 'hafalan' => 10, 'keilmuan' => 10],
            ],
            [
                'name' => 'Tahsin 2',
                'description' => 'Menengah tahsin',
                'default_weights' => ['keterampilan' => 80, 'hafalan' => 10, 'keilmuan' => 10],
            ],
            [
                'name' => 'Tartil 1',
                'description' => 'Pemula tartil',
                'default_weights' => ['keterampilan' => 80, 'hafalan' => 10, 'keilmuan' => 10],
            ],
        ];

        foreach ($levels as $level) {
            Level::firstOrCreate(['name' => $level['name']], $level);
        }
    }
}
