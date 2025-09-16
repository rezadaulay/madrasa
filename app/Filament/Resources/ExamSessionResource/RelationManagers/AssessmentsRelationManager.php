<?php

namespace App\Filament\Resources\ExamSessionResource\RelationManagers;

use App\Models\Assessment;
use App\Services\AssessmentCalculator;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;
use Filament\Forms\Get;
use Filament\Forms\Set;
// use Illuminate\Support\Str;

use Filament\Infolists;
use Filament\Infolists\Infolist;

class AssessmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assessments';

    // label
    protected static ?string $label = 'Nilai';
    protected static ?string $pluralLabel = 'Nilai';

    // title
    protected static ?string $title = 'Nilai';
    protected static ?string $pluralTitle = 'Nilai';


    public function isReadOnly(): bool
    {
        return false;
    }


    // public static function infolist(Infolist $infolist): Infolist
    // {
    //     return $infolist
    //         ->schema([
    //             Infolists\Components\Section::make([
    //                 Infolists\Components\TextEntry::make('student_number')->label('NIS')->copyable(),
    //                 Infolists\Components\TextEntry::make('full_name')->label('Nama')->copyable(),
    //                 Infolists\Components\TextEntry::make('phone')->label('No. HP'),
    //                 Infolists\Components\TextEntry::make('status')->label('Status')->badge()->color(fn($state) => $state === 'active' ? 'success' : 'secondary'),
    //                 Infolists\Components\TextEntry::make('class.name')->label('Kelas')->placeholder('-'),
    //                 Infolists\Components\TextEntry::make('class.period.name')->label('Periode')->placeholder('-'),
    //                 Infolists\Components\TextEntry::make('address')->label('Alamat')->placeholder('-'),
    //                 Infolists\Components\TextEntry::make('notes')->label('Catatan')->placeholder('-'),
    //                 // Infolists\Components\TextEntry::make('bio')->label('Bio')->placeholder('-'),
    //             ])->columns(2),
    //         ]);
    // }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Siswa')
                ->relationship('student')
                ->schema([
                    Forms\Components\TextInput::make('student_number')
                        ->label('NIS')
                        ->disabled(),
                    Forms\Components\TextInput::make('full_name')
                        ->label('Nama Siswa')
                        ->disabled(),
                ])->columns(2),

                Forms\Components\Section::make('Absensi')
                ->schema([
                    Forms\Components\TextInput::make('attendance_total')
                        ->numeric()
                        ->label('Pertemuan')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                            if ($get('attendance_present') == null && $get('attendance_total') == null) {
                                return;
                            }
                            $set('attendance_percentage', ceil($get('attendance_present') / $state * 100));
                            // Notification::make()->title('Total Pertemuan berhasil diupdate')->success()->send();
                        }),
                        // ->disabled(),

                    Forms\Components\TextInput::make('attendance_present')
                        ->numeric()
                        ->label('Hadir')
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                            if ($get('attendance_present') == null && $get('attendance_total') == null) {
                                return;
                            }
                            // Notification::make()->title('Total Pertemuan berhasil diupdate')->success()->send();
                            $set('attendance_percentage', ceil($state / $get('attendance_total') * 100));
                        })
                        ->live(onBlur: true)
                        ->required(),

                    Forms\Components\TextInput::make('attendance_izin')
                        ->numeric()
                        ->label('Izin')
                        ->required(),

                    Forms\Components\TextInput::make('attendance_alpa')
                        ->numeric()
                        ->label('Alpa')
                        ->required(),

                    Forms\Components\TextInput::make('attendance_percentage')
                        ->numeric()
                        ->label('Persentase')
                        ->suffix('%')
                        // ->live()
                        ->inputMode('decimal')
                        ->maxValue(100),
                        // ->extraAttributes(['readonly' => true]),
                        // ->disabled(),
                ])->columns(5),

            // Forms\Components\Section::make('Kehadiran')
            //     ->schema([
            //         Forms\Components\TextInput::make('attendance_present')
            //             ->numeric()
            //             ->label('Jumlah Hadir')
            //             ->live()
            //             ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
            //                 if ($get('attendance_present') == null && $get('attendance_total') == null) {
            //                     return;
            //                 }
            //                 $set('attendance_percentage', ceil($state / $get('attendance_total') * 100));
            //             }),
            //         Forms\Components\TextInput::make('attendance_total')
            //             ->numeric()
            //             ->label('Total Pertemuan')
            //             ->live()
            //             ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
            //                 if ($get('attendance_present') == null && $get('attendance_total') == null) {
            //                     return;
            //                 }
            //                 // Notification::make()->title('Total Pertemuan berhasil diupdate')->success()->send();
            //                 $set('attendance_percentage', ceil($get('attendance_present') / $state * 100));
            //             }),
            //         Forms\Components\TextInput::make('attendance_percentage')
            //             ->numeric()
            //             ->inputMode('decimal')
            //             ->label('Persentase Kehadiran')
            //             ->suffix('%')->maxValue(100),
            //     ])->columns(3),

            Forms\Components\Section::make('Detail Penilaian Ujian')
            ->schema(function ($context, $record) {
                $fields = [];
                $structure = $record?->examSession?->level?->assessment_structure ?? [];
                $useDaily = $record?->examSession?->level?->use_daily_score ?? true;

                foreach ($structure as $group) {
                    $groupFields = [];
                    foreach ($group['items'] as $item) {
                        if ($useDaily) {
                            $groupFields[] = Forms\Components\TextInput::make("scores.{$item['code']}.daily")
                                ->numeric()->minValue(0)->maxValue(100)
                                ->label($item['label'] . ' (Harian)');
                        }
                        $groupFields[] = Forms\Components\TextInput::make("scores.{$item['code']}.exam")
                            ->numeric()->minValue(0)->maxValue(100)
                            ->label($item['label'] . ' (Ujian)');
                    }

                    $fields[] = Forms\Components\Fieldset::make($group['group'])
                        ->schema($groupFields)
                        ->columns(2);
                }

                return $fields;
            }),

            Forms\Components\Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('student_id')
            ->columns([
                Tables\Columns\TextColumn::make('student.student_number')->label('NIS')->copyable()->sortable(),
                Tables\Columns\TextColumn::make('student.full_name')->label('Nama')->sortable(),
                Tables\Columns\TextColumn::make('exam_score')->label('Nilai Rata-rata')
                    ->numeric()
                    ->sortable()
                    ->default('-'),
                Tables\Columns\TextColumn::make('predicate')
                    ->label('Keterangan')
                    ->badge()
                    ->colors([
                        'success' => 'Lulus',
                        'warning' => 'Mengulang',
                        // 'danger' => 'Cukup',
                    ])
                    ->default('-'),
                Tables\Columns\TextColumn::make('attendance_percentage')
                    ->label('Kehadiran %')
                    ->suffix('%'),
                // Tables\Columns\TextColumn::make('student.phone')->label('No. HP'),

                // Tables\Columns\TextColumn::make('student.status'),
                // Tables\Columns\TextColumn::make('student.class.name'),
                // Tables\Columns\TextColumn::make('student.class.period.name'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('view_detail')
                ->label('Detail')
                ->icon('heroicon-o-eye')
                ->modalHeading('Detail Nilai Siswa')
                ->infolist(function ($record) {
                    return Infolists\Infolist::make()
                        ->record($record)
                        ->schema([
                            Infolists\Components\Section::make('Identitas Siswa')->relationship('student')->schema([
                                Infolists\Components\TextEntry::make('student_number')->label('NIS')->copyable(),
                                Infolists\Components\TextEntry::make('full_name')->label('Nama')->copyable(),
                                Infolists\Components\TextEntry::make('phone')->label('No. HP'),
                                Infolists\Components\TextEntry::make('status')->label('Status')->badge()->color(fn($state) => $state === 'active' ? 'success' : 'secondary'),
                                // Infolists\Components\TextEntry::make('level.name')->label('Level')->placeholder('-'),
                                // Infolists\Components\TextEntry::make('class.period.name')->label('Periode')->placeholder('-'),
                                // Infolists\Components\TextEntry::make('address')->label('Alamat')->placeholder('-'),
                                // Infolists\Components\TextEntry::make('bio')->label('Bio')->placeholder('-'),
                            ])->columns(4),


                            Infolists\Components\Section::make('Detail Ujian')->schema([
                                Infolists\Components\TextEntry::make('level.name')->label('Level')->placeholder('-'),
                                Infolists\Components\TextEntry::make('examSession.session_date')->label('Tanggal Ujian')->placeholder('-')->formatStateUsing(fn($state) => Carbon::parse($state)->translatedFormat('d F Y')),
                                Infolists\Components\TextEntry::make('examSession.teacher.name')->label('Guru')->placeholder('-'),
                                Infolists\Components\TextEntry::make('examSession.supervisor.name')->label('Pengawas')->placeholder('-'),
                            ])->columns(4),



                            Infolists\Components\Section::make('Hasil Nilai')
                                ->schema([
                                    Infolists\Components\ViewEntry::make('hasil_nilai')->hiddenLabel(true)->view('filament.assessments.view-detail'),
                                ])->columns(1),

                            Infolists\Components\Section::make('Rekap Nilai Akhir')
                                ->schema([
                                    // Infolists\Components\TextEntry::make('daily_score')->label('Nilai Harian Global'),
                                    Infolists\Components\TextEntry::make('exam_score')->label('Rata-rata Nilai'),
                                    // Infolists\Components\TextEntry::make('average_score')->label('Rata-rata Akhir'),
                                    Infolists\Components\TextEntry::make('predicate')->label('Keterangan'),
                                ])->columns(4),


                            Infolists\Components\Section::make('Absensi')
                                ->schema([
                                    Infolists\Components\TextEntry::make('attendance_total')->label('Pertemuan'),
                                    Infolists\Components\TextEntry::make('attendance_present')->label('Hadir'),
                                    Infolists\Components\TextEntry::make('attendance_izin')->label('Izin'),
                                    Infolists\Components\TextEntry::make('attendance_alpa')->label('Alpa'),
                                    Infolists\Components\TextEntry::make('attendance_percentage')
                                        ->label('Persentase')
                                        ->suffix('%'),
                                ])->columns(5),

                            Infolists\Components\TextEntry::make('notes')->label('Catatan')->columnSpanFull()->placeholder('-'),

                        ]);
                }),
                // ->modalContent(function ($record) {
                //     $structure = $record->examSession->level->assessment_structure ?? [];
                //     $useDaily = $record->examSession->level->use_daily_score ?? true;

                //     return view('filament.assessments.view-table', [
                //         'assessment' => $record,
                //         'structure' => $structure,
                //         'useDaily' => $useDaily,
                //     ]);
                // }),
                Tables\Actions\EditAction::make()
                ->visible(fn ($record) => $record->examSession->status !== 'finished')
                ->modalHeading('Edit Nilai')
                ->closeModalByClickingAway(false)
                // ->modalWidth('lg')
                ->mutateFormDataUsing(function (array $data, Assessment $record): array {
                    $updated = AssessmentCalculator::updateAssessment($record, $data);
                    return $updated->toArray();
                })
                ->after(fn () => Notification::make()->title('Nilai diperbarui')->success()->send()),
                Tables\Actions\DeleteAction::make()->visible(fn ($record) => $record->examSession->status !== 'finished'),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
