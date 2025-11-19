<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use App\Models\Faq;

new class extends Component {
    public Faq $faq;

    public string $question = '';
    public string $answer = '';
    public int $sort_order = 0;
    public string $status = 'active';

    public function mount(Faq $faq): void
    {
        $this->faq = $faq;

        $this->question = $faq->question;
        $this->answer = $faq->answer;
        $this->sort_order = $faq->sort_order;
        $this->status = $faq->status;
    }

    protected function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            $this->faq->update($validated);

            session()->flash('success', 'FAQ updated successfully!');
            return redirect()->route('site.faqs.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('FAQ update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while updating the FAQ. Please try again.',
            ]);
        }
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Edit FAQ</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.text-field name="question" label="Question" model="question" :required="true"
                    :error="$errors->first('question')" />

                <x-fields.textarea-field name="answer" label="Answer" model="answer" rows="5" :required="true"
                    :error="$errors->first('answer')" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <x-fields.numeric-field name="sort_order" label="Sort Order" model="sort_order" min="0"
                        :error="$errors->first('sort_order')" />

                    <x-fields.select-field name="status" label="Status" model="status" :value="$status"
                        :options="[
                            ['value' => 'active', 'label' => 'Active'],
                            ['value' => 'inactive', 'label' => 'Inactive'],
                        ]" :required="true" :error="$errors->first('status')" />
                </div>
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update FAQ
        </button>
    </form>
</section>
