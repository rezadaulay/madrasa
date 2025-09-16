<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LevelResource\Pages;
use App\Filament\Resources\LevelResource\RelationManagers;
use App\Models\Level;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LevelResource extends Resource
{
    protected static ?string $model = Level::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Level';
    protected static ?string $pluralNavigationLabel = 'Level';
    protected static ?string $label = 'Level';
    protected static ?string $pluralLabel = 'Level';

    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 29;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make([
                    Forms\Components\TextInput::make('name')->label('Nama')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('category')->label('Kategori')
                        ->label('Kategori')
                        ->required(),
                    Forms\Components\Toggle::make('use_daily_score')->label('Gunakan Nilai Harian')
                        ->label('Gunakan Nilai Harian')
                        ->required(),
                    Forms\Components\TextInput::make('order')->label('Urutan')
                        ->label('Urutan')
                        ->required(),
                    Forms\Components\Textarea::make('description')->label('Deskripsi')
                        ->columnSpanFull(),
                    Forms\Components\Section::make('Aturan Kelulusan')
                        ->schema([
                            Forms\Components\TextInput::make('passing_rules.min_average_score')
                                ->numeric()->default(75)
                                ->label('Minimal Nilai Rata-rata'),

                            Forms\Components\TextInput::make('passing_rules.min_attendance_percentage')
                                ->numeric()->default(80)
                                ->label('Minimal Persentase Kehadiran (%)'),
                        ])->columns(2),
                        Forms\Components\Repeater::make('assessment_structure')
                        ->label('Aspek Penilaian')
                        ->columnSpanFull()
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('group')
                                ->label('Group')
                                ->required(),

                            Forms\Components\TextInput::make('weight')
                                ->label('Bobot (Weight)')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),

                            Forms\Components\Repeater::make('items')
                                ->label('Items')
                                ->columns(2)
                                ->columnSpanFull()
                                ->schema([
                                    Forms\Components\TextInput::make('code')
                                        ->label('Code')
                                        ->required(),
                                    Forms\Components\TextInput::make('label')
                                        ->label('Label')
                                        ->required(),
                                ])
                                // ->collapsible()
                                ->default([])
                                // ->addButtonLabel('Tambah Item'),
                        ])
                        // ->collapsible()
                        ->default([])
                        // ->addButtonLabel('Tambah Group')

                    // Forms\Components\KeyValue::make('default_weights')
                    //     ->required()
                    //     ->columns(2)
                    //     ->keyLabel('Keterampilan')
                    //     ->valueLabel('Nilai')
                    //     ->keyPlaceholder('Keterampilan')
                    //     ->valuePlaceholder('Nilai')
                        // ->keyValidationRules(['required', 'string', 'max:255'])
                        // ->valueValidationRules(['required', 'numeric']),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('order')->label('Urutan')
                    ->searchable()->sortable(),
                // Tables\Columns\TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->defaultSort('order', 'asc')
            ->actions([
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLevels::route('/'),
            'create' => Pages\CreateLevel::route('/create'),
            'edit' => Pages\EditLevel::route('/{record}/edit'),
        ];
    }
}
