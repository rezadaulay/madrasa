<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rules\Unique;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationLabel = 'Siswa';
    protected static ?string $pluralNavigationLabel = 'Siswa';
    protected static ?string $label = 'Siswa';
    protected static ?string $pluralLabel = 'Siswa';

    // protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 5;

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make([
                    Infolists\Components\TextEntry::make('student_number')->label('NIS')->copyable(),
                    Infolists\Components\TextEntry::make('full_name')->label('Nama')->copyable(),
                    Infolists\Components\TextEntry::make('phone')->label('No. HP'),
                    Infolists\Components\TextEntry::make('status')->label('Status')->badge()->color(fn($state) => $state === 'active' ? 'success' : 'secondary'),
                    Infolists\Components\TextEntry::make('class.name')->label('Kelas')->placeholder('-'),
                    Infolists\Components\TextEntry::make('class.period.name')->label('Periode')->placeholder('-'),
                    Infolists\Components\TextEntry::make('address')->label('Alamat')->placeholder('-'),
                    Infolists\Components\TextEntry::make('notes')->label('Catatan')->placeholder('-'),
                    // Infolists\Components\TextEntry::make('bio')->label('Bio')->placeholder('-'),
                ])->columns(2),
            ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make([
                    Forms\Components\TextInput::make('full_name')
                    ->required()
                    ->label('Nama Lengkap')
                    ->columnSpanFull()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('phone')
                            ->label('No. HP')
                            ->tel()
                            ->required()
                            // ->unique(ignoreRecord: true, table: Student::class, column: 'phone')
                            ->unique(table: User::class, column: 'phone', modifyRuleUsing: fn (Student | null $record, Unique $rule) => $record ? $rule->whereNot('id', $record->user_id) : null),
                            // ->maxLength(255),
                    Forms\Components\Select::make('status')
                        ->options([
                            'active' => 'Active',
                            'inactive' => 'Inactive',
                        ])
                        ->default('active'),
                    Forms\Components\Select::make('class_id')
                        ->label('Kelas')
                        ->relationship('class', 'name')
                        ->required()->columnSpanFull(),
                    Forms\Components\Textarea::make('address')
                            ->label('Alamat')
                            ->columnSpanFull()
                            ->maxLength(255),
                        // Forms\Components\FileUpload::make('photo_url')
                        //     ->image(),
                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan')
                        ->columnSpanFull()
                        ->maxLength(255),
                        // Forms\Components\Textarea::make('bio')
                        // ->label('Bio')
                        // ->columnSpanFull(),

                        // Forms\Components\Fieldset::make('Akun Login')
                        // ->schema([
                            // Forms\Components\TextInput::make('user.name')
                            //     ->label('Nama User')
                            //     ->required(),
                            // Forms\Components\TextInput::make('user.email')
                            //     ->label('Email')
                            //     ->required()
                            //     ->email()
                            //     ->unique(table: User::class, column: 'email', modifyRuleUsing: fn (Student | null $record, Unique $rule) => $record ? $rule->whereNot('id', $record->user_id) : null),
                            // Forms\Components\TextInput::make('user.password')
                            //     ->label('Password')
                            //     ->password()
                            //     ->required(fn (string $operation): bool => $operation === 'create')
                            //     ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                            //     ->dehydrated(fn($state) => filled($state)),
                        // ])
                        // ->columns(2),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('student_number')->label('NIS')->copyable()->sortable()->searchable(),
            Tables\Columns\TextColumn::make('full_name')->label('Nama')->copyable()->sortable()->searchable(),
            Tables\Columns\TextColumn::make('phone')->copyable()->sortable()->searchable(),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn($state) => $state === 'active' ? 'success' : 'secondary')->sortable(),
            Tables\Columns\TextColumn::make('class.name')->label('Kelas'),
            Tables\Columns\TextColumn::make('class.period.name')->label('Periode'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('class_id')->relationship('class','name')->label('Kelas'),
            Tables\Filters\SelectFilter::make('period_id')->relationship('class.period','name')->label('Periode'),
            Tables\Filters\SelectFilter::make('status')->options([
                'active' => 'Active',
                'inactive' => 'Inactive',
            ]),
        ])
        ->defaultSort('student_number', 'asc')
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
            'view' => Pages\ViewStudent::route('/{record}'),
        ];
    }
}
