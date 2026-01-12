<?php

namespace App\Livewire\Pages\User\Exams;

use App\Models\{ExamAttempt, Package, Review};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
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

    // Review
    public bool $show_review = false;
    public int $review_index = 0;
    public Collection $review_data;

    // Rating
    public bool $show_review_form = false;
    public int $rating = 5;
    public string $comment = '';

    public function mount(Package $package): void
    {
        $this->package = $package;
        $this->initializeAttempt();
        $this->questions = $package->questions()->orderBy('order')->get();
        $this->remaining_time = $this->attempt->getRemainingTime();
        $this->session_started_at = now();

        if ($this->attempt->isCompleted()) {
            $this->finished = true;
            $this->loadReviewData();
        }

        $this->loadQuestion();
    }

    private function initializeAttempt(): void
    {
        $this->attempt = ExamAttempt::firstOrCreate(
            ['user_id' => Auth::id(), 'package_id' => $this->package->id],
            ['status' => 'in_progress', 'time_spent' => 0]
        );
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
        // Get all questions and match them with answers
        $this->review_data = $this->questions->map(function ($question) {
            $answer = $this->attempt->answers()
                ->where('question_id', $question->id)
                ->first();

            return [
                'id' => $question->id,
                'order' => $question->order,
                'question_text' => $question->question_text,
                'type' => $question->type,
                'options' => $question->options,
                'context' => $question->context,
                'instructions' => $question->instructions,
                'user_answer' => $answer->user_answer ?? '',
                'work_shown' => $answer->work_shown ?? '',
                'correct_answers' => $question->answers,
                'calculation' => $question->calculation,
                'explanation' => $question->explanation,
                'is_correct' => $answer->correct ?? false,
                'points' => ($answer && $answer->correct) ? $question->points : 0,
                'max_points' => $question->points,
            ];
        })->sortBy('order')->values();
    }

    public function setQuestion(int $index): void
    {
        $this->saveCurrentAnswer();
        $this->current = $index;
        $this->loadQuestion();
    }

    public function setReviewQuestion(int $index): void
    {
        $this->review_index = $index;
    }

    public function flag(): void
    {
        $this->flagged = !$this->flagged;
        $this->saveCurrentAnswer();
        $this->dispatch('alert', [
            'type' => 'success',
            'message' => $this->flagged ? 'Vraag gemarkeerd' : 'Markering verwijderd',
        ]);
    }

    public function finish(): void
    {
        // Check for unanswered questions
        $answeredCount = $this->attempt->answers()->whereNotNull('user_answer')->where('user_answer', '!=', '')->count();
        $totalQuestions = $this->questions->count();
        $unansweredCount = $totalQuestions - $answeredCount;

        if ($unansweredCount > 0) {
            $this->dispatch('show-unanswered-warning', [
                'count' => $unansweredCount,
                'total' => $totalQuestions
            ]);
            return;
        }

        $this->confirmFinish();
    }

    public function confirmFinish(): void
    {
        $this->saveCurrentAnswer();
        $sessionSeconds = Carbon::parse($this->session_started_at)->diffInSeconds(now());
        $this->attempt->complete($sessionSeconds);
        $this->finished = true;
        $this->loadReviewData();
    }

    public function navigate(string $direction): void
    {
        $this->saveCurrentAnswer();

        if ($direction === 'next' && $this->current < $this->questions->count() - 1) {
            $this->current++;
        } elseif ($direction === 'prev' && $this->current > 0) {
            $this->current--;
        }

        $this->loadQuestion();
    }

    public function next(): void
    {
        $this->navigate('next');
    }

    public function prev(): void
    {
        $this->navigate('prev');
    }

    public function startReview(): void
    {
        $this->show_review = true;
        $this->review_index = 0;
    }

    public function navigateReview(string $direction): void
    {
        if ($direction === 'next' && $this->review_index < $this->review_data->count() - 1) {
            $this->review_index++;
        } elseif ($direction === 'prev' && $this->review_index > 0) {
            $this->review_index--;
        }
    }

    public function nextReview(): void
    {
        $this->navigateReview('next');
    }

    public function prevReview(): void
    {
        $this->navigateReview('prev');
    }

    public function exitReview(): void
    {
        $this->show_review = false;
    }

    public function submitReview(): void
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        $user = Auth::user();
        Review::create([
            'first_name' => $user->name,
            'last_name' => " ",
            'email' => $user->email,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'status' => 'pending',
            'ip_address' => request()->ip(),
        ]);

        $this->show_review_form = false;
        $this->reset(['rating', 'comment']);
        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Thank you for your review! It will be published after approval.',
        ]);
        redirect()->route('user.dashboard.exams');
    }

    public function render()
    {
        return view('livewire.pages.user.exams.exam');
    }
}
