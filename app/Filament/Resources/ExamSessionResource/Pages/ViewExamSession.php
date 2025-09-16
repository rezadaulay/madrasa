<?php

namespace App\Filament\Resources\ExamSessionResource\Pages;

use App\Filament\Resources\ExamSessionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;
use App\Models\ExamSession;

class ViewExamSession extends ViewRecord
{
    protected static string $resource = ExamSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('finish')
            ->label('Tandai Selesai')
            ->icon('heroicon-o-check')
            ->color('success')
            ->visible(fn ($record) => $record->status !== 'finished')
            ->requiresConfirmation()
            ->action(function (ExamSession $record) {
                $record->update(['status' => 'finished']);
                Notification::make()
                    ->title('Ujian berhasil ditandai selesai')
                    ->success()
                    ->send();
            }),
            Actions\EditAction::make()
            ->visible(fn ($record) => $record->status !== 'finished'),
        ];
    }
}
