<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Period;
use Carbon\Carbon;

class PeriodSeeder extends Seeder
{
    public function run(): void
    {
        Period::firstOrCreate(
            ['name' => 'Periode I 2025'],
            [
                'start_date' => Carbon::create(2025,1,1),
                'end_date' => Carbon::create(2025,3,31),
                'is_active' => true,
            ]
        );
    }
}
