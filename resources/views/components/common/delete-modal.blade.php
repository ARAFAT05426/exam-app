<!-- resources/views/components/delete-modal.blade.php -->
@props([
    'open' => false,
    'confirm' => '',
    'title' => 'Are you sure?',
    'description' => 'This action cannot be undone.',
    'confirm_text' => 'Delete',
    'cancel_text' => 'Cancel',
])

<div x-data="{
    open: @js($open),
    input: '',
    error: '',
    confirm: @js($confirm),

    init() {
        // Sync with external state changes
        this.$watch('open', (value) => {
            if (!value) this.resetForm();
        });
    },

    resetForm() {
        this.input = '';
        this.error = '';
    },

    handleConfirm() {
        if (this.input !== this.confirm) {
            this.error = 'Confirmation text does not match';
            return;
        }

        this.$dispatch('confirmed');
        this.open = false;
        this.resetForm();
    },

    handleInputChange() {
        if (this.error) {
            this.error = '';
        }
    }
}" x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <!-- Modal panel -->
        <div x-show="open" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full sm:p-6"
            @click.away="open = false" role="dialog" aria-modal="true" aria-labelledby="modal-headline">
            <div class="space-y-4">
                <h3 class="text-lg leading-6 font-medium text-red-600" id="modal-headline">
                    {{ $title }}
                </h3>

                <p class="text-sm text-gray-600">
                    {{ $description }}
                </p>

                <div>
                    <input x-model="input" @input="handleInputChange" type="text"
                        placeholder='Type "{{ $confirm }}" to confirm'
                        class="w-full px-3 py-2 border rounded-xs focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        :class="{ 'border-red-500': error }" aria-label="Confirmation input" />
                    <p x-show="error" x-text="error" class="mt-1 text-sm text-red-600"></p>
                </div>
            </div>

            <div class="mt-5 sm:mt-6 flex justify-end space-x-3">
                <button type="button" @click="open = false"
                    class="px-4 py-2 text-sm rounded-xs bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                    {{ $cancel_text }}
                </button>
                <button type="button" @click="handleConfirm" :disabled="input !== confirm"
                    :class="{
                        'bg-red-600 hover:bg-red-700': input === confirm,
                        'bg-red-400 cursor-not-allowed': input !== confirm
                    }"
                    class="px-5 py-2.5 text-sm rounded-xs text-white transition-colors"
                    aria-disabled="input !== confirm">
                    {{ $confirm_text }}
                </button>
            </div>
        </div>
    </div>
</div>
