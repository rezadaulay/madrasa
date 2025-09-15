<?php

namespace App\Filament\Resources\TeacherResource\Pages;

use App\Filament\Resources\TeacherResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;
class CreateTeacher extends CreateRecord
{
    protected static string $resource = TeacherResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        Log::info($data);
        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['user']['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'password' => $data['user']['password'] ?? bcrypt('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $user->assignRole('guru');

        $data['user_id'] = $user->id;
        unset($data['user']); // remove nested
        return $data;
    }
}
