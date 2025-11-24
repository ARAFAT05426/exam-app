<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Models\Question;
use App\Models\Package;

new class extends Component {
    public ?int $package_id = null;
    public string $title = '';
    public string $slug = '';
    public int $order = 1;
    public int $points = 1;
    public ?int $estimated_time = null;
    public string $question_text = '';
    public ?string $context = null;
    public ?string $instructions = null;
    public string $type = 'calculation';
    public array $options = [];
    public array $answers = [];
    public ?string $calculation = null;
    public string $difficulty = 'medium';
    public ?string $hint = null;
    public ?string $explanation = null;
    public string $status = 'active';

    // Initialize the component
    public function mount()
    {
        // Debug: Log that the component has mounted
        \Log::info('Create Question component mounted');
    }

    // Auto-generate slug from title
    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    protected function rules(): array
    {
        return [
            'package_id' => ['nullable', 'exists:packages,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:questions,slug'],
            'order' => ['required', 'integer', 'min:1'],
            'points' => ['required', 'integer', 'min:1'],
            'estimated_time' => ['nullable', 'integer', 'min:1'],
            'question_text' => ['required', 'string'],
            'context' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'type' => ['required', Rule::in(['calculation', 'text', 'multiple_choice', 'checkbox', 'fill_in_the_blank'])],
            'options' => [
                'nullable',
                'array',
                function ($attr, $value, $fail) {
                    if (in_array($this->type, ['multiple_choice', 'checkbox']) && empty($value)) {
                        $fail('Options are required for the selected question type.');
                    }
                },
            ],
            'answers' => ['required', 'array', 'min:1'],
            'calculation' => ['nullable', 'string'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'hint' => ['nullable', 'string'],
            'explanation' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'draft'])],
        ];
    }

    public function store()
    {
        // Debug: Log that the store method was called
        \Log::info('Store method called', [
            'package_id' => $this->package_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'question_text' => $this->question_text,
            'answers' => $this->answers,
        ]);

        try {
            $validated = $this->validate();

            // Debug: Log the validated data
            \Log::info('Validation passed', ['validated' => $validated]);

            // If empty, set to null — otherwise leave the array as-is
            if (empty($validated['options'])) {
                $validated['options'] = null;
            }

            // Debug: Log before creating the question
            \Log::info('About to create question', ['data' => $validated]);

            $question = Question::create($validated);

            // Debug: Log after creating the question
            \Log::info('Question created', ['question_id' => $question->id]);

            session()->flash('success', 'Question created successfully!');
            return redirect()->route('admin.questions.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Debug: Log validation errors
            \Log::warning('Validation failed', ['errors' => $e->errors()]);

            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Question creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Please try again later.',
            ]);
        }
    }
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="store">
        {{-- Question Identity --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Question Identity</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="title" label="Question Title (Optional)" model="title"
                    placeholder="For internal reference" :error="$errors->first('title')" />
                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <x-fields.select-field name="package_id" label="Package" model="package_id" :options="App\Models\Package::orderBy('name', 'asc')
                    ->get(['id', 'name'])
                    ->map(fn($package) => ['value' => $package->id, 'label' => $package->name])
                    ->prepend(['value' => null, 'label' => 'No Package'])
                    ->toArray()"
                    :error="$errors->first('package_id')" />

                <x-fields.select-field name="type" label="Question Type" model="type" :required="true"
                    :options="[
                        ['value' => 'calculation', 'label' => 'Calculation'],
                        ['value' => 'text', 'label' => 'Text'],
                        ['value' => 'multiple_choice', 'label' => 'Multiple Choice'],
                        ['value' => 'checkbox', 'label' => 'Checkbox (Multiple Answers)'],
                        ['value' => 'fill_in_the_blank', 'label' => 'Fill in the Blank'],
                    ]" :error="$errors->first('type')" />

                <x-fields.numeric-field name="order" label="Order" model="order" min="1" :required="true"
                    :error="$errors->first('order')" />
                <x-fields.numeric-field name="points" label="Points" model="points" min="1" :required="true"
                    :error="$errors->first('points')" />
                <x-fields.numeric-field name="estimated_time" label="Estimated Time (seconds)" model="estimated_time"
                    min="1" :error="$errors->first('estimated_time')" />
                <x-fields.select-field name="difficulty" label="Difficulty" model="difficulty" :required="true"
                    :options="[
                        ['value' => 'easy', 'label' => 'Easy'],
                        ['value' => 'medium', 'label' => 'Medium'],
                        ['value' => 'hard', 'label' => 'Hard'],
                    ]" :error="$errors->first('difficulty')" />
                <x-fields.select-field name="status" label="Status" model="status" :required="true"
                    :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :error="$errors->first('status')" />
            </div>
        </x-common.widget>

        {{-- Question Content --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Question Content</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.textarea-field name="question_text" label="Question Text" model="question_text" rows="4"
                    :required="true" :error="$errors->first('question_text')" />
                <x-fields.rich-field name="context" label="Context (Optional)" model="context"
                    placeholder="Additional scenario or story" :error="$errors->first('context')" />
                <x-fields.rich-field name="instructions" label="Instructions (Optional)" model="instructions"
                    placeholder="Specific instructions for this question" :error="$errors->first('instructions')" />
            </div>
        </x-common.widget>

        {{-- Answer Configuration --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Answer Configuration</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                {{-- Dynamic Options for Multiple Choice --}}
                @if (in_array($type, ['multiple_choice', 'checkbox']))
                    <div class="col-span-1 md:col-span-2">
                        <x-fields.tag-field name="options" label="Options" model="options"
                            placeholder="Add an option and press Enter" :error="$errors->first('options')" />
                        <p class="mt-1 text-sm opacity-85">Enter the text for each option (e.g., "Option A", "Option
                            B").</p>
                    </div>
                @endif

                {{-- Answers --}}
                <div class="col-span-1 md:col-span-2">
                    <x-fields.tag-field name="answers" label="Correct Answer(s)" model="answers"
                        placeholder="Add a correct answer and press Enter" :required="true" :error="$errors->first('answers')" />
                    <p class="mt-1 text-sm opacity-85">For multiple choice, enter the exact option text. For text,
                        enter the correct answer(s).</p>
                </div>

                <x-fields.textarea-field name="calculation" label="Correct Calculation Steps (Optional)"
                    model="calculation" rows="4" placeholder="Step 1: ...&#10;Step 2: ..." :error="$errors->first('calculation')" />
            </div>
        </x-common.widget>

        {{-- Hints & Explanations --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Hints & Explanations</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.textarea-field name="hint" label="Hint (Optional)" model="hint" rows="4"
                    :error="$errors->first('hint')" />
                <x-fields.textarea-field name="explanation" label="Explanation (Optional)" model="explanation"
                    rows="4" :error="$errors->first('explanation')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Question
        </button>
    </form>
</section>
