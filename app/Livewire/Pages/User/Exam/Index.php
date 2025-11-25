<?php

namespace App\Livewire\Pages\User\Exam;

use App\Models\Package;
use Livewire\Component;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public Package $package;
    public $questions = [];
    public $current = 0;
    public $answers = [];
    public $started = false;
    public $completed = false;
    public $results = [
        'questions' => [],
        'summary' => [
            'total_points' => 0,
            'earned_points' => 0,
            'percentage' => 0,
            'passed' => false,
        ],
    ];

    public function mount(Package $package)
    {
        $this->package = $package;
        $this->questions = $package->questions()
            ->active()
            ->orderBy('order')
            ->get()
            ->toArray();
    }

    public function start()
    {
        $this->started = true;
    }

    public function prevQuestion()
    {
        $this->current = max(0, $this->current - 1);
    }

    public function nextQuestion()
    {
        $this->current = min(count($this->questions) - 1, $this->current + 1);
    }

    public function updatedAnswers($value, $key)
    {
        $this->answers[$key] = $value;
    }


    public function submitExam()
    {
        $totalPoints = $earnedPoints = 0;

        foreach ($this->questions as $q) {
            $questionId = $q['id'];
            $totalPoints += $q['points'];
            $userAnswer = $this->answers[$questionId] ?? null;
            $correctAnswers = $q['answers'] ? $q['answers'] : [];
            $isCorrect = in_array(trim($userAnswer), array_map('trim', $correctAnswers));

            if ($isCorrect) $earnedPoints += $q['points'];
        }

        $percentage = $totalPoints ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
        $passed = $this->package->passing_score ? $percentage >= $this->package->passing_score : true;

        // Save exam attempt
        ExamAttempt::create([
            'user_id' => Auth::id(),
            'package_id' => $this->package->id,
            'status' => 'submitted',
            'started_at' => now(),
            'submitted_at' => now(),
            'total_time_spent' => 0, // optionally track duration
            'score' => $earnedPoints,
            'percentage' => $percentage,
            'passed' => $passed,
            'answered_questions' => json_encode($this->answers),
            'failed_questions' => json_encode(
                array_filter($this->questions, fn($q) => !in_array(trim($this->answers[$q['id']] ?? ''), array_map('trim', json_decode($q['answers'] ?? '[]', true))))
            ),
        ]);

        $this->completed = true;
        $this->started = false;

        // Keep results summary for Blade
        $this->results['summary'] = [
            'total_points' => $totalPoints,
            'earned_points' => $earnedPoints,
            'percentage' => $percentage,
            'passed' => $passed,
        ];
    }


    public function render()
    {
        return view('livewire.pages.user.exam.index');
    }
}
