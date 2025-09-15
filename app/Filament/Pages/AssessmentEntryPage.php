<?php
namespace App\Filament\Pages;

use App\Models\{Classes, Student, AssessmentTemplate, Assessment, Period};
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class AssessmentEntryPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $title = 'Input Nilai KHS';
    protected static ?string $navigationLabel = 'Input Nilai KHS';
    protected static string $view = 'filament.pages.assessment-entry-page';

    public ?int $class_id = null;
    public ?array $templateStructure = null;
    public array $scores = [];

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('class_id')
                ->label('Kelas')
                ->options(Classes::where('teacher_id', Auth::user()->teacher?->id)
                    ->pluck('name','id'))
                ->reactive()
                ->afterStateUpdated(fn() => $this->loadTemplate())
                ->required(),
        ]);
    }

    public function loadTemplate(): void
    {
        if (!$this->class_id) return;

        $class = Classes::find($this->class_id);
        $period = Period::where('is_active', true)->first();

        $template = AssessmentTemplate::where('level_id', $class->level_id)
            ->where(function($q) use ($period) {
                $q->whereNull('period_id')
                  ->orWhere('period_id', $period->id);
            })
            ->first();

        if ($template) {
            $this->templateStructure = $template->structure;
            $students = Student::where('class_id', $this->class_id)->get();

            $this->scores = $students->mapWithKeys(function($s) use ($template) {
                $items = [];
                foreach ($template->structure as $group) {
                    foreach ($group['items'] as $item) {
                        $items[$item['code']] = null;
                    }
                }
                return [$s->id => [
                    'student_name' => $s->full_name,
                    'items' => $items,
                ]];
            })->toArray();
        }
    }

    public function save(): void
    {
        $class = Classes::find($this->class_id);
        $period = Period::where('is_active', true)->first();
        $template = AssessmentTemplate::where('level_id', $class->level_id)->first();

        foreach ($this->scores as $studentId => $row) {
            $final = $this->calculateFinal($row['items'], $template->structure);
            $predicate = $this->getPredicate($final);

            Assessment::updateOrCreate(
                [
                    'assessment_template_id' => $template->id,
                    'student_id' => $studentId,
                    'class_id' => $class->id,
                    'period_id' => $period->id,
                ],
                [
                    'scores' => $row['items'],
                    'final_score' => $final,
                    'predicate' => $predicate,
                    'created_by' => Auth::id(),
                ]
            );
        }

        Notification::make()->title('Nilai berhasil disimpan!')->success()->send();
        $this->scores = [];
    }

    private function calculateFinal(array $scores, array $structure): float
    {
        $total = 0;
        foreach ($structure as $group) {
            $groupScores = [];
            foreach ($group['items'] as $item) {
                if (isset($scores[$item['code']]) && is_numeric($scores[$item['code']])) {
                    $groupScores[] = $scores[$item['code']];
                }
            }
            $avg = count($groupScores) ? array_sum($groupScores) / count($groupScores) : 0;
            $total += ($avg * $group['weight'] / 100);
        }
        return round($total, 2);
    }

    private function getPredicate(float $score): string
    {
        if ($score >= 85) return 'Istimewa';
        if ($score >= 70) return 'Baik';
        return 'Cukup';
    }
}
