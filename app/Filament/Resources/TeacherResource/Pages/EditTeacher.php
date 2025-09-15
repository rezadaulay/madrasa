<?php

namespace App\Filament\Resources\TeacherResource\Pages;

use App\Filament\Resources\TeacherResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;

class EditTeacher extends EditRecord
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Log::info($data['user']);
        $data['user'] = User::find($data['user_id']);

        return $data;
    }

    public function mutateFormDataBeforeSave(array $data): array
    {
        Log::info($data);
        if (isset($data['user'])) {
            // $user = \App\Models\User::find($data['user_id']);
            // $user->update([
            //     'name' => $data['user']['name'],
            //     'email' => $data['user']['email'] ?? null,
            //     'phone' => $data['user']['phone'] ?? null,
            //     'password' => $data['user']['password'] ?? $user->password,
            // ]);
            unset($data['user']);
        }
        return $data;
    }
}
