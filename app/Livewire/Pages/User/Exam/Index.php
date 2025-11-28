<?php

namespace App\Livewire\Pages\User\Exam;

use App\Models\{ExamAttempt, Package};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Carbon\Carbon;

class Index extends Component
{
    public Package $package;
    public ExamAttempt $attempt;
    public Collection $questions;

    public int $current = 0;
    public $current_question;

    public string $user_answer = '';
    public string $work_shown = '';
    public bool $flagged = false;
    public bool $finished = false;

    public ?int $remaining_time = null;
    public $session_started_at;

    public function mount(Package $package): void
    {
        $this->package = $package;

        $this->attempt = ExamAttempt::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'package_id' => $package->id,
            ],
            [
                'status' => 'in_progress',
                'time_spent' => 0,
            ]
        );

        if ($this->attempt->isCompleted()) {
            $this->finished = true;
        }

        $this->session_started_at = now();
        $this->questions = $package->questions()->orderBy('order')->get();
        $this->remaining_time = $this->attempt->getRemainingTime();

        $this->loadQuestion();
    }

    private function loadQuestion(): void
    {
        $this->current_question = $this->questions[$this->current];

        $answer = $this->attempt->answers()
            ->where('question_id', $this->current_question->id)
            ->first();

        $this->user_answer = $answer->user_answer ?? '';
        $this->work_shown = $answer->work_shown ?? '';
        $this->flagged = $answer->flagged ?? false;
    }

    private function saveCurrentAnswer(): void
    {
        $this->attempt->answers()->updateOrCreate(
            ['question_id' => $this->current_question->id],
            [
                'user_answer' => $this->user_answer,
                'work_shown' => $this->work_shown,
                'flagged' => $this->flagged,
            ]
        );
    }

    #[On('set_current')]
    public function setQuestion(int $index): void
    {
        $this->saveCurrentAnswer();
        $this->current = $index;
        $this->loadQuestion();
    }

    public function next(): void
    {
        $this->saveCurrentAnswer();

        if ($this->current < $this->questions->count() - 1) {
            $this->current++;
            $this->loadQuestion();
        }
    }

    public function prev(): void
    {
        $this->saveCurrentAnswer();

        if ($this->current > 0) {
            $this->current--;
            $this->loadQuestion();
        }
    }

    public function flag(): void
    {
        $this->flagged = !$this->flagged;

        $this->dispatch('alert', [
            'type' => 'success',
            'message' => $this->flagged ? 'Question flagged' : 'Flag removed',
        ]);
    }

    public function finish(): void
    {
        $this->saveCurrentAnswer();

        $sessionSeconds = Carbon::parse($this->session_started_at)->diffInSeconds(now());
        $this->attempt->complete($sessionSeconds);

        $this->finished = true;
    }

    public function retry(): void
    {
        $this->attempt->reset();

        $this->current = 0;
        $this->finished = false;
        $this->user_answer = '';
        $this->work_shown = '';
        $this->flagged = false;
        $this->session_started_at = now();
        $this->remaining_time = $this->attempt->getRemainingTime();

        $this->loadQuestion();

        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Exam reset successfully. Good luck!',
        ]);
    }

    public function render()
    {
        return view('livewire.pages.user.exam.index');
    }
}
