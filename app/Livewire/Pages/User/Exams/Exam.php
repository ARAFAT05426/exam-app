<?php

namespace App\Livewire\Pages\User\Exams;

use App\Models\{ExamAttempt, Package};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Carbon\Carbon;

class Exam extends Component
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

    // Review Mode
    public bool $show_review = false;
    public int $review_index = 0;
    public Collection $review_data;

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
            $this->loadReviewData();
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

    private function loadReviewData(): void
    {
        $this->review_data = $this->attempt->answers()
            ->with('question')
            ->get()
            ->map(function ($answer) {
                $question = $answer->question;
                return [
                    'id' => $question->id,
                    'order' => $question->order,
                    'question_text' => $question->question_text,
                    'type' => $question->type,
                    'options' => $question->options,
                    'context' => $question->context,
                    'instructions' => $question->instructions,
                    'user_answer' => $answer->user_answer,
                    'work_shown' => $answer->work_shown,
                    'correct_answers' => $question->answers,
                    'explanation' => $question->explanation,
                    'is_correct' => $answer->correct,
                    'points' => $answer->correct ? $question->points : 0,
                    'max_points' => $question->points,
                ];
            })
            ->sortBy('order')
            ->values();
    }

    #[On('set-current')]
    public function setQuestion(int $index): void
    {
        $this->saveCurrentAnswer();
        $this->current = $index;
        $this->loadQuestion();
    }

    #[On('flag-question')]
    public function flag(): void
    {
        $this->flagged = !$this->flagged;
        $this->saveCurrentAnswer(); // Save immediately

        $this->dispatch('alert', [
            'type' => 'success',
            'message' => $this->flagged ? 'Question flagged' : 'Flag removed',
        ]);
    }

    #[On('finish-exam')]
    public function finish(): void
    {
        $this->saveCurrentAnswer();

        $sessionSeconds = Carbon::parse($this->session_started_at)->diffInSeconds(now());
        $this->attempt->complete($sessionSeconds);

        $this->finished = true;
        $this->loadReviewData();
    }

    #[On('next-question')]
    public function next(): void
    {
        $this->saveCurrentAnswer();

        if ($this->current < $this->questions->count() - 1) {
            $this->current++;
            $this->loadQuestion();
        }
    }

    #[On('prev-question')]
    public function prev(): void
    {
        $this->saveCurrentAnswer();

        if ($this->current > 0) {
            $this->current--;
            $this->loadQuestion();
        }
    }

    #[On('start-review')]
    public function startReview(): void
    {
        $this->show_review = true;
        $this->review_index = 0;
    }

    #[On('next-review')]
    public function nextReview(): void
    {
        if ($this->review_index < $this->review_data->count() - 1) {
            $this->review_index++;
        }
    }

    #[On('prev-review')]
    public function prevReview(): void
    {
        if ($this->review_index > 0) {
            $this->review_index--;
        }
    }

    #[On('exit-review')]
    public function exitReview(): void
    {
        $this->show_review = false;
    }

    public function render()
    {
        return view('livewire.pages.user.exams.exam');
    }
}
