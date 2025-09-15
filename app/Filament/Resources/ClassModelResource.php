<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClassModelResource\Pages;
use App\Filament\Resources\ClassModelResource\RelationManagers;
use App\Filament\Resources\ClassModelResource\RelationManagers\StudentsRelationManager;
use App\Models\Classes;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ClassModelResource extends Resource
{
    protected static ?string $model = Classes::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Kelas';
    protected static ?string $pluralNavigationLabel = 'Kelas';
    protected static ?string $label = 'Kelas';
    protected static ?string $pluralLabel = 'Kelas';

    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 27;

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make([
                Infolists\Components\TextEntry::make('name')->label('Nama')->columnSpanFull(),
                Infolists\Components\TextEntry::make('level.name')->label('Level'),
                Infolists\Components\TextEntry::make('teacher.name')->label('Guru'),
                Infolists\Components\TextEntry::make('classPresident.full_name')->label('Ketua Kelas')->placeholder('-'),
                Infolists\Components\TextEntry::make('period.name')->label('Periode'),
                Infolists\Components\RepeatableEntry::make('schedule')
                    ->label('Jadwal')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Infolists\Components\TextEntry::make('hari')->formatStateUsing(fn($state) => ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Ahad'][$state]),
                        Infolists\Components\TextEntry::make('jam_mulai')->formatStateUsing(fn($state) => date('H:i', strtotime($state))),
                        Infolists\Components\TextEntry::make('jam_selesai')->formatStateUsing(fn($state) => date('H:i', strtotime($state))),
                    ]),
            ])->columns(2),
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make([
                Forms\Components\TextInput::make('name')->required()->columnSpanFull()->label('Nama'),
                Forms\Components\Select::make('level_id')
                    ->relationship('level', 'name')
                    ->required(),
                Forms\Components\Select::make('teacher_id')
                    ->relationship('teacher', 'name')
                    ->label('Guru'),
                // Forms\Components\Select::make('class_president_id')
                //     ->relationship('classPresident', 'name') // relasi ke students
                //     ->label('Ketua Kelas')
                //     ->searchable()
                //     ->nullable(), // opsional
                // Forms\Components\TextInput::make('capacity')->numeric(),
                // Forms\Components\TextInput::make('location'),
                Forms\Components\Select::make('period_id')
                    ->relationship('period', 'name')
                    ->label('Periode Aktif')
                    ->nullable(),

                // schedule: hari, jam mulai, jam selesai
                Forms\Components\Repeater::make('schedule')
                    ->label('Jadwal')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Forms\Components\Select::make('hari')
                            ->options([
                                'monday' => 'Senin',
                                'tuesday' => 'Selasa',
                                'wednesday' => 'Rabu',
                                'thursday' => 'Kamis',
                                'friday' => 'Jumat',
                                'saturday' => 'Sabtu',
                                'sunday' => 'Ahad',
                            ]),
                        Forms\Components\TimePicker::make('jam_mulai')
                            ->seconds(false)
                            ->label('Jam Mulai')
                            ->required(),
                        Forms\Components\TimePicker::make('jam_selesai')
                        ->seconds(false)
                            ->label('Jam Selesai')
                            ->required(),
                    ]),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable()->label('Nama'),
                Tables\Columns\TextColumn::make('level.name')->label('Level'),
                Tables\Columns\TextColumn::make('teacher.name')->label('Guru'),
                Tables\Columns\TextColumn::make('classPresident.full_name')->label('Ketua Kelas')->placeholder('-'),
                Tables\Columns\TextColumn::make('period.name')->label('Periode'),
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
            StudentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassModels::route('/'),
            'create' => Pages\CreateClassModel::route('/create'),
            'edit' => Pages\EditClassModel::route('/{record}/edit'),
            'view' => Pages\ViewClassModel::route('/{record}'),
        ];
    }
}
