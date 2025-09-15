<?php
namespace App\Filament\Pages;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Classes;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\Action;

class AttendanceRecapPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static string $view = 'filament.pages.attendance-recap-page';
    protected static ?string $navigationLabel = 'Rekap Absensi';
    protected static ?string $title = 'Rekap Absensi';

    public ?int $class_id = null;
    public ?int $student_id = null;
    public array $recapData = [];
    public ?string $mode = 'summary'; // summary | sessions | student

    protected function getHeaderActions(): array
    {
        return [
            Action::make('input')
                ->url(AttendanceSessionPage::getUrl())
                ->label('Input Absensi'),
        ];
    }

    public function mount(): void
    {
        $user = Auth::user();

        if ($user->hasRole('ketua_kelas')) {
            $class = Classes::where('class_president_id', $user->student?->id)->first();
            if ($class) {
                $this->class_id = $class->id;
                $this->loadRecap();
            }
        }
    }

    public function form(Form $form): Form
    {
        $user = Auth::user();

        $schema = [];

        // Pilihan kelas hanya untuk guru/staff
        if ($user->hasRole('guru')) {
            $schema[] = Forms\Components\Select::make('class_id')
                ->label('Kelas')
                ->options(Classes::query()
                    ->where('teacher_id', $user->teacher?->id)
                    ->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn() => $this->loadRecap())
                ->required();
        } elseif ($user->hasRole('ketua_kelas')) {
            // $schema[] = Forms\Components\Select::make('class_id')
            //     ->label('Kelas')
            //     ->options(Classes::query()
            //         ->where('class_president_id', $user->student?->id)
            //         ->pluck('name', 'id'))
            //     ->reactive()
            //     ->afterStateUpdated(fn() => $this->loadRecap())
            //     ->required();
        } elseif ($user->hasRole('staff') || $user->hasRole('super_admin')) {
            $schema[] = Forms\Components\Select::make('class_id')
                ->label('Kelas')
                ->options(Classes::pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(fn() => $this->loadRecap())
                ->required();
        } else {
            $schema[] = Forms\Components\Placeholder::make('class_name')
                ->label('Kelas')
                ->content(Classes::find($this->class_id)?->name ?? '-');
        }

        $schema[] = Forms\Components\Select::make('mode')
            ->label('Mode Tampilan')
            ->visible(fn () => $this->class_id)
            ->options([
                'summary' => 'Ringkasan Per Siswa',
                'sessions' => 'Daftar Pertemuan',
                'detail_student' => 'Detail Per Siswa',
            ])
            ->reactive()
            ->afterStateUpdated(fn() => $this->loadRecap());

        // Pilih siswa hanya untuk mode detail_student
        // if ($this->class_id) {
        $schema[] = Forms\Components\Select::make('student_id')
            ->label('Pilih Siswa')
            ->options(Student::where('class_id', $this->class_id)->pluck('full_name', 'id'))
            ->visible(fn ($get) => $get('mode') === 'detail_student')
            ->reactive()
            ->afterStateUpdated(fn() => $this->loadRecap());
        // }

        return $form->schema($schema);
    }

    public function loadRecap(): void
    {
        if (!$this->class_id) return;

        if ($this->mode === 'sessions') {
            $this->recapData = AttendanceSession::withCount([
                'attendances as hadir_count' => fn($q) => $q->where('status', 'hadir'),
                'attendances as izin_count' => fn($q) => $q->where('status', 'izin'),
                'attendances as alpa_count' => fn($q) => $q->where('status', 'alpa'),
                'attendances as tanpa_count' => fn($q) => $q->where('status', 'tanpa_keterangan'),
            ])->where('class_id', $this->class_id)
              ->orderBy('session_date')
              ->get()
              ->toArray();
        } else if ($this->mode === 'detail_student' && $this->student_id) {
            $this->recapData = Attendance::whereHas('attendanceSession', fn($q) =>
                $q->where('class_id', $this->class_id))
                ->where('student_id', $this->student_id)
                ->with('attendanceSession')
                // ->orderByDesc('attendanceSession.session_date')
                ->get()
                ->sortByDesc(function ($a) {
                    return $a->attendanceSession->session_date;
                })
                // ->sortBy('session_date')
                ->map(fn($a) => [
                    'session_date' => $a->attendanceSession->session_date,
                    'status' => $a->status,
                ])
                ->toArray();
        } else {
            $students = Student::where('class_id', $this->class_id)->get();
            $this->recapData = $students->map(function ($s) {
                $total = $s->attendances()->count();
                $hadir = $s->attendances()->where('status', 'hadir')->count();
                $izin = $s->attendances()->where('status', 'izin')->count();
                $alpa = $s->attendances()->where('status', 'alpa')->count();
                $tanpa = $s->attendances()->where('status', 'tanpa_keterangan')->count();
                $percent = $total > 0 ? round($hadir / $total * 100, 1) : 0;

                return [
                    'name' => $s->full_name,
                    'hadir' => $hadir,
                    'izin' => $izin,
                    'alpa' => $alpa,
                    'tanpa' => $tanpa,
                    'percent' => $percent,
                ];
            })->toArray();
        }
    }
}

