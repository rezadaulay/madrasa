<?php

namespace App\Filament\Pages;

use App\Models\{Classes, Student, AttendanceSession, Attendance};
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Filament\Actions\Action;
class AttendanceSessionPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static string $view = 'filament.pages.attendance-session-page';
    protected static ?string $navigationLabel = 'Absensi Kelas';
    protected static ?string $title = 'Absensi Kelas';

    public ?int $class_id = null;
    public array $attendanceData = [];
    public string $notes = '';
    public string $date;

    protected static ?int $navigationSort = 4;

    public function mount(): void
    {
        $this->date = now()->format('Y-m-d');

        $user = Auth::user();

        if ($user->hasRole('ketua_kelas')) {
            $class = Classes::where('class_president_id', $user->student?->id)->first();
            if ($class) {
                $this->class_id = $class->id;
                $this->loadStudents();
            }
        }
    }

    public function form(Form $form): Form
    {
        $user = Auth::user();

        $schema = [];

        // Pilih kelas hanya untuk guru
        if ($user->hasRole('guru')) {
            $schema[] = Forms\Components\Select::make('class_id')
                ->label('Kelas')
                ->options(Classes::query()
                    ->where('teacher_id', $user->teacher?->id)
                    ->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn() => $this->loadStudents())
                ->required();
        } elseif ($user->hasRole('ketua_kelas')) {
            // $schema[] = Forms\Components\Select::make('class_id')
            //     ->label('Kelas')
            //     ->options(Classes::query()
            //         ->where('class_president_id', $user->student?->id)
            //         ->pluck('name', 'id'))
            //     ->reactive()
            //     ->afterStateUpdated(fn() => $this->loadStudents())
            //     ->required();
        } elseif ($user->hasRole('staff') || $user->hasRole('super_admin')) {
            $schema[] = Forms\Components\Select::make('class_id')
                ->label('Kelas')
                ->options(Classes::query()->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn() => $this->loadStudents())
                ->required();
        } else {
            $schema[] = Forms\Components\Placeholder::make('class_name')
                ->label('Kelas')
                ->content('Anda tidak memiliki akses ke halaman ini');
        }

        // Input catatan & tanggal
        $schema[] = Forms\Components\DatePicker::make('date')
            ->label('Tanggal')
            ->required();
        $schema[] = Forms\Components\Textarea::make('notes')
            ->label('Catatan');

        return $form->schema($schema);
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('save')
            // ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
            ->requiresConfirmation()
            ->submit('save')
            ->keyBindings(['mod+s']);
    }

    public function loadStudents(): void
    {
        if (!$this->class_id) return;

        $students = Student::where('class_id', $this->class_id)->get();

        $this->attendanceData = $students->map(fn($s) => [
            'student_id' => $s->id,
            'name' => $s->full_name,
            'status' => 'hadir', // default hadir
        ])->toArray();
    }

    public function save(): void
    {
        if (AttendanceSession::where('class_id', $this->class_id)->where('session_date', $this->date)->exists()) {
            Notification::make()
                ->title('Absensi sudah ada')
                ->danger()
                ->send();
            return;
        }
        $session = AttendanceSession::create([
            'class_id' => $this->class_id,
            'session_date' => $this->date,
            'notes' => $this->notes,
            'recorded_by' => Auth::id(),
        ]);

        foreach ($this->attendanceData as $row) {
            Attendance::create([
                'attendance_session_id' => $session->id,
                'student_id' => $row['student_id'],
                'status' => $row['status'],
            ]);
        }

        Notification::make()
            ->title('Absensi berhasil disimpan')
            ->success()
            ->send();

        $this->redirect(AttendanceSessionPage::getUrl());
    }
}
