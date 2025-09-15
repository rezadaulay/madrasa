<?php

namespace App\Filament\Resources\ClassModelResource\Pages;

use App\Filament\Resources\ClassModelResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms;
use App\Models\Student;
use Filament\Notifications\Notification;

class ViewClassModel extends ViewRecord
{
    protected static string $resource = ClassModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('setKetuaKelas')
                ->color('info')
                ->label('Pilih Ketua Kelas')
                ->form([
                    Forms\Components\Select::make('class_president_id')
                        ->label('Ketua Kelas')
                        ->options(function ($record) {
                            return Student::where('class_id', $record->id)
                                // ->whereNotNull('user_id')
                                // ->with('user')
                                ->get()
                                ->mapWithKeys(fn($s) => [$s->id => $s->full_name]);
                        })
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data, $record) {
                    $record->update([
                        'class_president_id' => $data['class_president_id']
                    ]);

                    Notification::make()
                        ->title('Ketua kelas berhasil diperbarui')
                        ->success()
                        ->send();
                })
                ->modalWidth('sm')
                ->modalHeading('Pilih Ketua Kelas')
                ->modalSubmitActionLabel('Simpan'),
            Actions\EditAction::make(),
        ];
    }
}
