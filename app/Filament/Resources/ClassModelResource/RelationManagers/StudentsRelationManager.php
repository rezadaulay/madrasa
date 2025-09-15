<?php

namespace App\Filament\Resources\ClassModelResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    // label
    protected static ?string $label = 'Siswa';
    protected static ?string $pluralLabel = 'Siswa';

    // title
    protected static ?string $title = 'Siswa';
    protected static ?string $pluralTitle = 'Siswa';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('full_name')
                    ->required()
                    ->label('Nama Lengkap')
                    ->columnSpanFull()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->required()
                    ->label('No. HP')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->default('active'),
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('full_name')
            ->columns([
                Tables\Columns\TextColumn::make('student_number')->label('NIS')->copyable()->sortable(),
                Tables\Columns\TextColumn::make('full_name')->label('Nama')->copyable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->copyable()->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn($state) => $state === 'active' ? 'success' : 'secondary')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ]),
            ])
            ->defaultSort('student_number', 'asc')
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
                Tables\Actions\AssociateAction::make()->label('Tambah Siswa')->multiple(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
                Tables\Actions\DissociateAction::make()->label('Hapus Siswa'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
