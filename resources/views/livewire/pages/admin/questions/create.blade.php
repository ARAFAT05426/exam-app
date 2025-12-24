<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use App\Models\Question;

new class extends Component {
    
    // All your existing properties
    public int $package_id;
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
    public string $redirect_url = '';
    
    // All your existing methods...
    public function mount(): void
    {
        $this->redirect_url = session()->get('redirect_url', url()->previous());

        if (request()->has('package_id')) {
            $this->package_id = (int) request('package_id');
            
            // Get the last order value for this package and set default to last_order + 1
            $lastOrder = Question::where('package_id', $this->package_id)
                ->max('order') ?? 0;
            
            $this->order = $lastOrder + 1;
        }
    }

    // Add a listener to update the order when package_id changes
    public function updatedPackageId($value): void
    {
        // Get the last order value for the selected package and set default to last_order + 1
        $lastOrder = Question::where('package_id', $value)
            ->max('order') ?? 0;
        
        $this->order = $lastOrder + 1;
    }

    protected function rules(): array
    {
        return [
            'package_id' => ['required', 'exists:packages,id'],

            'order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('questions')
                    ->where(fn ($q) => $q->where('package_id', $this->package_id)),
            ],

            'points' => ['required', 'integer', 'min:1'],
            'estimated_time' => ['nullable', 'integer', 'min:1'],
            'question_text' => ['required', 'string'],
            'context' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],

            'type' => [
                'required',
                Rule::in(['calculation', 'multiple_choice', 'fill_in_the_blank']),
            ],

            'options' => [
                'nullable',
                'array',
                fn ($attr, $value, $fail) =>
                    in_array($this->type, ['multiple_choice']) && empty($value)
                        ? $fail('Options are required for this question type.')
                        : null,
            ],

            'answers' => ['required', 'array', 'min:1'],
            'calculation' => ['nullable', 'string'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'hint' => ['nullable', 'string'],
            'explanation' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'draft'])],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            if (empty($validated['options'])) {
                $validated['options'] = null;
            }

            Question::create($validated);

            session()->flash('success', 'Question created successfully!');
            session()->forget('redirect_url');

            return redirect($this->redirect_url);

        } catch (\Illuminate\Validation\ValidationException $e) {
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
}; ?>

<section x-data="{ 
    showPreview: false,
    previewData: {
        question_text: @js($question_text),
        context: @js($context),
        instructions: @js($instructions),
        type: @js($type),
        options: @js($options),
        difficulty: @js($difficulty),
        points: @js($points)
    },
    updatePreview() {
        this.previewData = {
            question_text: $wire.get('question_text'),
            context: $wire.get('context'),
            instructions: $wire.get('instructions'),
            type: $wire.get('type'),
            options: $wire.get('options'),
            difficulty: $wire.get('difficulty'),
            points: $wire.get('points')
        };
    }
}" x-init="$wire.on('refreshPreview', () => updatePreview())">
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
    @if (session()->has($msg))
    <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
    @endif
    @endforeach

    <!-- Preview Toggle Button -->
    <div class="mb-3.5 flex justify-end">
        <button type="button" @click="showPreview = !showPreview; updatePreview()"
            class="btn px-4 py-2 bg-blue-600 text-white font-medium">
            <span x-text="showPreview ? 'Hide Preview' : 'Show Preview'"></span>
        </button>
    </div>

    <!-- Preview Section -->
    <div x-show="showPreview" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95">
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Question Preview</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5 md:p-8 border-0.25 shadow-3d">
                    <!-- Left Content -->
                    <div class="space-y-2.5 md:space-y-3.5">
                        <div x-show="previewData.instructions"
                            class="-mt-2.5 md:-mt-3.5 prose prose-sm sm:prose-base md:prose-lg max-w-none">
                            <h4 class="font-semibold mb-2">Instructions:</h4>
                            <div x-html="previewData.instructions"></div>
                        </div>

                        <div x-show="previewData.context" class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                            <h4 class="font-semibold mb-2">Context:</h4>
                            <div x-html="previewData.context"></div>
                        </div>
                    </div>

                    <!-- Right Sticky Question Box -->
                    <div class="space-y-2.5 md:space-y-3.5 sticky top-28 h-fit">
                        <h2 class="mb-5 h6 font-medium gap-3.5">
                            <span x-text="previewData.question_text || 'Your question text will appear here'"></span>
                            <span class="px-2.5 py-1 text-xs font-semibold" :class="{
                                    'bg-green-100 text-green-700': previewData.difficulty === 'easy',
                                    'bg-yellow-100 text-yellow-700': previewData.difficulty === 'medium',
                                    'bg-red-100 text-red-700': previewData.difficulty === 'hard'
                                }">
                                <span
                                    x-text="previewData.difficulty ? previewData.difficulty.charAt(0).toUpperCase() + previewData.difficulty.slice(1) : 'Medium'"></span>
                            </span>
                        </h2>

                        <hr>

                        <!-- Multiple Choice -->
                        <div x-show="previewData.type === 'multiple_choice'" class="space-y-1.5 md:space-y-2.5">
                            <label class="font-medium tracking-wide text-base lg:text-lg">Choose The Right
                                Option</label>

                            <template x-if="!previewData.options || previewData.options.length === 0">
                                <p class="text-gray-500 italic">No options added yet</p>
                            </template>

                            <template x-for="(option, index) in previewData.options" :key="index">
                                <label
                                    class="flex items-center gap-2.5 px-3.5 py-2 border-0.25 border-opacity-50 rounded-sm cursor-pointer hover:bg-surface">
                                    <input type="radio" name="preview_answer" :value="option"
                                        class="size-4 text-primary focus:ring-0" disabled>
                                    <span class="capitalize md:text-lg font-medium" x-text="option"></span>
                                </label>
                            </template>
                        </div>

                        <!-- Fill in the Blank -->
                        <div x-show="previewData.type === 'fill_in_the_blank'" class="space-y-1.5 md:space-y-2.5">
                            <label class="font-medium tracking-wide text-base lg:text-lg">Write your answer
                                here.</label>
                            <input type="text" class="w-full px-4 py-2 border-0.25 rounded" disabled
                                placeholder="Your answer field">
                        </div>

                        <!-- Calculation -->
                        <div x-show="previewData.type === 'calculation'" class="space-y-1.5 md:space-y-2.5">
                            <label class="font-medium tracking-wide text-base lg:text-lg">Write your calculation
                                here.</label>
                            <textarea class="w-full px-4 py-2 border-0.25 rounded" rows="8" disabled
                                placeholder="Your calculation field"></textarea>

                            <label class="font-medium tracking-wide text-base lg:text-lg mt-4 block">Write your answer
                                here.</label>
                            <input type="text" class="w-full px-4 py-2 border-0.25 rounded" disabled
                                placeholder="Your answer field">
                        </div>
                    </div>
                </div>
            </div>
        </x-common.widget>
    </div>

    <form wire:submit.prevent="save">
        {{-- Question Identity --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Question Identity</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="package_id" label="Package" model="package_id" :required="true" :options="App\Models\Package::orderBy('name')
                        ->get(['id', 'name'])
                        ->map(fn($package) => ['value' => $package->id, 'label' => $package->name])
                        ->toArray()" :error="$errors->first('package_id')" wire:model.live="package_id" />

                <x-fields.select-field name="type" label="Question Type" model="type" :required="true" :options="[
                        ['value' => 'calculation', 'label' => 'Calculation'],
                        ['value' => 'multiple_choice', 'label' => 'Multiple Choice'],
                        ['value' => 'fill_in_the_blank', 'label' => 'Fill in the Blank'],
                    ]" :error="$errors->first('type')" wire:model.live="type" />

                <div class="space-y-1.5">
                    <x-fields.numeric-field name="order" label="Order" model="order" min="1" :required="true"
                        :error="$errors->first('order')" />
                    <span class="text-xs opacity-75">Auto-generated as next available order for this package. You can
                        override it manually if needed.</span>
                </div>
                <x-fields.numeric-field name="points" label="Points" model="points" min="1" :required="true"
                    :error="$errors->first('points')" />
                <x-fields.select-field name="difficulty" label="Difficulty" model="difficulty" :required="true"
                    :options="[
                        ['value' => 'easy', 'label' => 'Easy'],
                        ['value' => 'medium', 'label' => 'Medium'],
                        ['value' => 'hard', 'label' => 'Hard'],
                    ]" :error="$errors->first('difficulty')" wire:model.live="difficulty" />
                <x-fields.select-field name="status" label="Status" model="status" :required="true"
                    :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]"
                    :error="$errors->first('status')" />
            </div>
        </x-common.widget>

        {{-- Question Content --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Question Content</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.textarea-field class="md:col-span-2" name="question_text" label="Question Text"
                    model="question_text" rows="4" :required="true" :error="$errors->first('question_text')"
                    wire:model.live="question_text" />
                <x-fields.rich-field name="instructions" label="Instructions (Optional)" model="instructions" rows="2"
                    placeholder="Specific instructions for this question" :error="$errors->first('instructions')"
                    wire:model.live="instructions" />

                <x-fields.rich-field name="context" label="Context (Optional)" model="context" rows="3"
                    placeholder="Additional scenario or story" :error="$errors->first('context')"
                    wire:model.live="context" />
            </div>
        </x-common.widget>

        {{-- Answer Configuration --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Answer Configuration</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                {{-- Dynamic Options for Multiple Choice --}}
                @if (in_array($type, ['multiple_choice', 'checkbox']))
                <div>
                    <x-fields.tag-field name="options" label="Options" model="options"
                        placeholder="Add an option and press Enter" :error="$errors->first('options')"
                        wire:model.live="options" />
                    <p class="mt-1 text-sm opacity-85">Enter the text for each option (e.g., "Option A", "Option
                        B").</p>
                </div>
                @endif

                {{-- Answers --}}
                <div>
                    <x-fields.tag-field name="answers" label="Correct Answer(s)" model="answers"
                        placeholder="Add a correct answer and press Enter" :required="true"
                        :error="$errors->first('answers')" />
                    <p class="mt-1 text-sm opacity-85">For multiple choice, enter the exact option text. For text,
                        enter the correct answer(s).</p>
                </div>

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="calculation"
                    label="Correct Calculation Steps (Optional)" model="calculation" rows="8"
                    placeholder="Step 1: ...&#10;Step 2: ..." :error="$errors->first('calculation')" />
            </div>
        </x-common.widget>

        {{-- Hints & Explanations --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Hints & Explanations</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                {{--
                <x-fields.textarea-field name="hint" label="Hint (Optional)" model="hint" rows="4"
                    :error="$errors->first('hint')" /> --}}
                <x-fields.textarea-field name="explanation" label="Feedback OR Explanation (Optional)"
                    model="explanation" rows="5" :error="$errors->first('explanation')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Question
        </button>
    </form>
</section>