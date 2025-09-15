<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Filament\Resources\TeacherResource\RelationManagers;
use App\Models\Teacher;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rules\Unique;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Guru';
    protected static ?string $pluralNavigationLabel = 'Guru';
    protected static ?string $label = 'Guru';
    protected static ?string $pluralLabel = 'Guru';

    // protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make([

                    // Forms\Components\TextInput::make('user_id')
                    //     ->numeric(),
                    Forms\Components\TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('phone')
                        ->label('No. HP')
                        ->tel()
                        ->required()
                        // ->unique(ignoreRecord: true, table: Teacher::class, column: 'phone')
                        ->unique(table: User::class, column: 'phone', modifyRuleUsing: fn (Teacher | null $record, Unique $rule) => $record ? $rule->whereNot('id', $record->user_id) : null),
                    Forms\Components\Textarea::make('bio')
                        ->label('Bio')
                        ->columnSpanFull(),

                        Forms\Components\Fieldset::make('Akun Login')
                        ->schema([
                            // Forms\Components\TextInput::make('user.name')
                            //     ->label('Nama User')
                            //     ->required(),
                            Forms\Components\TextInput::make('user.email')
                                ->label('Email')
                                ->required()
                                ->email()
                                ->unique(table: User::class, column: 'email', modifyRuleUsing: fn (Teacher | null $record, Unique $rule) => $record ? $rule->whereNot('id', $record->user_id) : null),
                            Forms\Components\TextInput::make('user.password')
                                ->label('Password')
                                ->password()
                                ->required(fn (string $operation): bool => $operation === 'create')
                                ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                                ->dehydrated(fn($state) => filled($state)),
                        ])
                        ->columns(2),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->searchable()->copyable(),
                Tables\Columns\TextColumn::make('user.email'),
                Tables\Columns\TextColumn::make('classes.name')
                    ->label('Kelas'),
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
                Tables\Filters\SelectFilter::make('classes.name')
                    ->relationship('classes', 'name')
                ->multiple()
                    ->label('Kelas'),
            ])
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
            'index' => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
