<?php

namespace App\Livewire\Pages\User\Exam;

use Livewire\Component;
use App\Models\Package;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public Package $package;
    public ExamAttempt $attempt;

    public $started = false;
    public $completed = false;
    public $current = 0;
    public $questions = [];
    public $answers = [];

    public $results = [
        'total_points' => 0,
        'earned_points' => 0,
        'percentage' => 0,
        'passed' => false,
    ];

    protected $listeners = ['questionFlagToggled'];

    public function mount(Package $package)
    {
        $this->package = $package;
        $this->loadOrCreateAttempt();
        $this->loadQuestions();
        $this->restoreAnswers();
    }

    protected function loadOrCreateAttempt()
    {
        $this->attempt = ExamAttempt::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'package_id' => $this->package->id,
            ],
            [
                'status' => 'in_progress',
                'started_at' => now(),
            ]
        );
    }

    protected function loadQuestions()
    {
        if (!$this->attempt->questions) {
            $this->attempt->update([
                'questions' => $this->package->questions()
                    ->where('status', 'active')
                    ->orderBy('order')
                    ->get()
                    ->map(fn($q) => [
                        'id' => $q->id,
                        'order' => $q->order,
                        'points' => $q->points,
                        'type' => $q->type,
                        'question_text' => $q->question_text,
                        'context' => $q->context,
                        'instructions' => $q->instructions,
                        'options' => $q->options,
                        'answers' => $q->answers,
                        'hint' => $q->hint,
                        'status' => 'unanswered',
                        'user_answer' => null,
                        'flagged' => false,
                    ])
                    ->toArray()
            ]);
        }

        $this->questions = $this->attempt->questions;
    }

    protected function restoreAnswers()
    {
        foreach ($this->questions as $q) {
            if (!empty($q['user_answer'])) {
                $this->answers[$q['id']] = $q['user_answer'];
            }
        }
    }

    public function start()
    {
        $this->started = true;
        $this->attempt->update([
            'started_at' => now(),
            'status' => 'in_progress',
        ]);
    }

    public function updatedAnswers($value, $key)
    {
        $questionIndex = collect($this->questions)->search(fn($q) => $q['id'] == $key);

        if ($questionIndex !== false) {
            $this->questions[$questionIndex]['user_answer'] = $value;
            $this->questions[$questionIndex]['status'] = 'answered';
            $this->attempt->update(['questions' => $this->questions]);
        }
    }

    public function setCurrent($index)
    {
        $this->current = $index;
    }

    public function prevQuestion()
    {
        $this->current = max(0, $this->current - 1);
    }

    public function nextQuestion()
    {
        $this->current = min(count($this->questions) - 1, $this->current + 1);
    }

    public function markQuestion()
    {
        $this->questions[$this->current]['flagged'] = !($this->questions[$this->current]['flagged'] ?? false);
        $this->attempt->update(['questions' => $this->questions]);
    }

    public function questionFlagToggled($index, $flagged)
    {
        if (isset($this->questions[$index])) {
            $this->questions[$index]['flagged'] = $flagged;
            $this->attempt->update(['questions' => $this->questions]);
        }
    }

    public function submitExam()
    {
        $earned = 0;
        $failed = [];

        foreach ($this->questions as $i => $q) {
            $user = trim($q['user_answer'] ?? '');
            $correct = array_map('trim', $q['answers'] ?? []);

            if ($user && in_array($user, $correct)) {
                $earned += $q['points'];
                $this->questions[$i]['status'] = 'correct';
            } else {
                $failed[] = $q['id'];
                $this->questions[$i]['status'] = 'failed';
            }
        }

        $total = collect($this->questions)->sum('points');
        $percentage = $total > 0 ? round(($earned / $total) * 100, 2) : 0;
        $passed = $this->package->passing_score ? $percentage >= $this->package->passing_score : true;

        $this->attempt->update([
            'status' => 'completed',
            'submitted_at' => now(),
            'completed_at' => now(),
            'questions' => $this->questions,
            'score' => $earned,
            'percentage' => $percentage,
            'passed' => $passed,
            'answered_questions' => collect($this->questions)
                ->filter(fn($q) => !empty($q['user_answer']))
                ->pluck('id')
                ->toArray(),
            'failed_questions' => $failed,
        ]);

        $this->completed = true;
        $this->started = false;

        $this->results = [
            'total_points' => $total,
            'earned_points' => $earned,
            'percentage' => $percentage,
            'passed' => $passed,
        ];
    }

    public function render()
    {
        $currentQuestion = $this->questions[$this->current] ?? null;
        return view('livewire.pages.user.exam.index', compact('currentQuestion'));
    }
}
