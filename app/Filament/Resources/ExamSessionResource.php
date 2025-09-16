<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamSessionResource\Pages;
use App\Filament\Resources\ExamSessionResource\RelationManagers;
use App\Models\ExamSession;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use App\Models\Classes;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ExamSessionResource extends Resource
{
    protected static ?string $model = ExamSession::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Sesi Ujian';

    protected static ?string $pluralNavigationLabel = 'Sesi Ujian';
    protected static ?string $label = 'Sesi Ujian';
    protected static ?string $pluralLabel = 'Sesi Ujian';

    // protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 2;

    // public static function canAccess(): bool
    // {
    //     return Auth::user()->hasRole('guru') || Auth::user()->hasRole('staff') || Auth::user()->hasRole('super_admin');
    // }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make([
                    Infolists\Components\TextEntry::make('name')->label('Nama Ujian'),
                    Infolists\Components\TextEntry::make('classModel.name')->label('Kelas'),
                    Infolists\Components\TextEntry::make('level.name')->label('Level'),
                    Infolists\Components\TextEntry::make('session_date')->label('Tanggal Ujian')->formatStateUsing(fn($state) => date('d-m-Y', strtotime($state))),
                    Infolists\Components\TextEntry::make('supervisor.name')->label('Guru Pengawas'),
                    Infolists\Components\TextEntry::make('creator.name')->label('Dibuat oleh'),
                    // Infolists\Components\TextEntry::make('created_at')->label('Dibuat')->formatStateUsing(fn($state) => date('d-m-Y', strtotime($state))),
                ])->columns(2),
            ]);
    }

    public static function form(Form $form): Form
    {
        $user = Auth::user();

        return $form->schema([
            Forms\Components\Section::make([
                Forms\Components\Select::make('class_id')
                    // ->columnSpanFull()
                    ->label('Kelas')
                    ->options(function () use ($user) {
                        if ($user->hasRole('guru')) {
                            return Classes::where('teacher_id', $user->teacher?->id)
                                ->pluck('name', 'id');
                        }
                        return Classes::pluck('name', 'id');
                    })
                    // ->live()
                    ->required(),
                Forms\Components\Select::make('supervisor_id')
                    ->label('Guru Pengawas')
                    ->relationship('supervisor', 'name')
                    // ->searchable()
                    ->required(),
                // Forms\Components\Select::make('level_id')
                //     ->label('Level')
                //     ->options(\App\Models\Level::pluck('name', 'id'))
                //     ->default(fn ($get) => Classes::find($get('class_id'))?->level_id)
                //     ->disabled() // karena otomatis dari kelas
                //     ->dehydrated(true), // tetap simpan ke DB
                Forms\Components\TextInput::make('name')->required()->label('Nama Ujian'),
                Forms\Components\DatePicker::make('session_date')->required()->label('Tanggal Ujian'),
                Forms\Components\Textarea::make('notes')->label('Catatan')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()->label('Nama Ujian'),
                Tables\Columns\TextColumn::make('classModel.name')->label('Kelas'),
                Tables\Columns\TextColumn::make('level.name')->label('Level'),
                Tables\Columns\TextColumn::make('session_date')->date()->label('Tanggal Ujian'),
                Tables\Columns\TextColumn::make('supervisor.name')->label('Guru Pengawas'),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()->color(fn($state) => $state === 'finished' ? 'success' : 'secondary')->formatStateUsing(fn($state) => $state === 'finished' ? 'Selesai' : 'Draft'),
                // Tables\Columns\TextColumn::make('creator.name')->label('Dibuat oleh'),
                // Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Dibuat'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AssessmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamSessions::route('/'),
            'create' => Pages\CreateExamSession::route('/create'),
            'view' => Pages\ViewExamSession::route('/{record}'),
            'edit' => Pages\EditExamSession::route('/{record}/edit'),
        ];
    }
}
