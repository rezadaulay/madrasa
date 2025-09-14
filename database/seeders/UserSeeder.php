<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@mosqube.com'],
            [
                'name' => 'Super Admin',
                'phone' => '0800000000',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdmin->assignRole('super_admin');
    }
}
