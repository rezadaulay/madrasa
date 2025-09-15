<?php

namespace App\Filament\Pages;

use App\Models\{Classes, Student, AttendanceSession, Attendance};
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceSessionPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static string $view = 'filament.pages.attendance-session-page';
    protected static ?string $navigationLabel = 'Absensi Kelas';
    protected static ?string $title = 'Absensi Kelas';

    public ?int $class_id = null;
    public array $attendanceData = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        $user = Auth::user();

        if ($user->hasRole('ketua_kelas')) {
            // Auto-assign class ketua
            $class = Classes::where('class_president_id', $user->student?->id)->first();
            if ($class) {
                $this->class_id = $class->id;
                $this->loadStudents();
            }

            // Tidak tampilkan form select kelas
            return $form->schema([
                Forms\Components\Placeholder::make('class_name')
                    ->label('Kelas')
                    ->content($class?->name ?? 'Belum ada kelas yang ditetapkan'),
            ]);
        }

        // Jika guru → tetap pilih kelas
        return $form->schema([
            Forms\Components\Select::make('class_id')
                ->label('Kelas')
                ->options(
                    Classes::query()
                        ->where('teacher_id', $user->teacher?->id)
                        ->pluck('name','id')
                )
                ->reactive()
                ->afterStateUpdated(fn() => $this->loadStudents())
                ->required(),
        ]);
    }


    public function loadStudents(): void
    {
        if (!$this->class_id) return;
        $students = Student::where('class_id',$this->class_id)->get();
        $this->attendanceData = $students->map(fn($s)=>[
            'student_id' => $s->id,
            'name' => $s->full_name,
            'status' => 'hadir'
        ])->toArray();
    }

    public function save(): void
    {
        $session = AttendanceSession::create([
            'class_id' => $this->class_id,
            'session_date' => Carbon::now(),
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
            ->title('Absensi berhasil disimpan!')
            ->success()
            ->send();

        $this->attendanceData = [];
    }
}
