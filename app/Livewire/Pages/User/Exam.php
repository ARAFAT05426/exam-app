<?php

namespace App\Livewire\Pages\User;

use App\Models\Package;
use Livewire\Component;
use Carbon\Carbon;

class Exam extends Component
{
    public Package $package;
    public $questions = [];
    public $current = 0;
    public $answers = [];
    public $started = false;
    public $timer = 0; // in seconds
    public $endTime;

    public function mount(Package $package)
    {
        $this->package = $package;
        $this->questions = $package->questions()->active()->orderBy('order')->get()->toArray();
        $this->timer = $package->duration ? $package->duration * 60 : 0;
    }

    public function startExam()
    {
        $this->started = true;
        if ($this->timer > 0) {
            $this->endTime = now()->addSeconds($this->timer);
        }
    }

    public function nextQuestion()
    {
        if ($this->current < count($this->questions) - 1) {
            $this->current++;
        }
    }

    public function prevQuestion()
    {
        if ($this->current > 0) {
            $this->current--;
        }
    }

    public function updatedAnswers($value, $key)
    {
        $this->answers[$key] = $value;
    }

    public function render()
    {
        return view('livewire.pages.user.exam');
    }
}
