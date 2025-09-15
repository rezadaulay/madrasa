<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;


    public function handleRecordCreation(array $data): Model
    {
        $student = static::getModel()::create($data);

        $user = \App\Models\User::create([
            'name' => $student['full_name'],
            // 'email' => $data['user']['email'] ?? null,
            'phone' => $student->phone,
            'password' => Hash::make($student->student_number),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $user->assignRole('guru');

        $student->user_id = $user->id;
        $student->save();

        return $student;
    }
}
