{{-- resources/views/components/fields/tag-input.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'placeholder' => 'Add tags...',
    'required' => false,
    'error' => '',
    'class' => '',
    'autocomplete' => 'off',
])

@php
    $inputId = $id ?: ($name ?: 'tag-input-' . uniqid());
    $borderClass = $error ? 'border-red-500' : 'border-[hsl(240_5.9%_90%)]';
@endphp

<div class="w-full flex flex-col gap-1.5 {{ $class }}">
    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div x-data="{
        input: '',
        tags: @if ($model) $wire.entangle('{{ $model }}') @else [] @endif,
    
        editing: false,
        selected: null,
        editValue: '',
    
        add() {
            let tag = this.input.trim();
            if (tag && !this.tags.includes(tag)) {
                this.tags.push(tag);
            }
            this.input = '';
        },
    
        remove(tag) {
            this.tags = this.tags.filter(t => t !== tag);
    
            if (this.selected === tag) {
                this.cancelEdit();
            }
        },
    
        edit(tag) {
            this.editing = true;
            this.selected = tag;
            this.editValue = tag;
        },
    
        update() {
            let newTag = this.editValue.trim();
    
            if (!newTag) {
                this.remove(this.selected);
                this.cancelEdit();
                return;
            }
    
            if (!this.tags.includes(newTag) || newTag === this.selected) {
                const i = this.tags.indexOf(this.selected);
                if (i !== -1) this.tags[i] = newTag;
            }
    
            this.cancelEdit();
        },
    
        cancelEdit() {
            this.editing = false;
            this.selected = null;
            this.editValue = '';
        },
    
        onKeyDown(e) {
            if (['Enter', ','].includes(e.key)) {
                e.preventDefault();
                this.add();
            }
        }
    }">

        {{-- Add New Tag --}}
        <textarea id="{{ $inputId }}" x-model="input" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}"
            @keydown="onKeyDown"
            class="w-full px-5 py-3.5 text-sm bg-transparent border-0.25 rounded-xs outline-none focus:ring-0 focus:border-primary {{ $borderClass }}"></textarea>

        {{-- Tag List --}}
        <div x-show="tags.length" class="mt-2 flex flex-wrap gap-1.5">
            <template x-for="tag in tags" :key="tag">
                <div class="flex items-center gap-2 px-2.5 py-1 text-xs border-0.25 rounded-xs">
                    <span class="cursor-pointer" @click="edit(tag)" x-text="tag"></span>

                    <button type="button" @click="remove(tag)" class="hover:text-red-500">×</button>
                </div>
            </template>
        </div>

        {{-- Edit Panel --}}
        <div x-show="editing" class="mt-2.5 p-2.5 border-0.25 rounded-xs">
            <input type="text" x-model="editValue"
                class="w-full px-2.5 py-1.5 text-sm bg-transparent border-0.25 border-[hsl(240_5.9%_90%)] rounded-xs outline-none focus:ring-0"
                @keydown.enter.prevent="update()">

            <div class="flex gap-2 mt-2">
                <button type="button" @click="update()"
                    class="px-3.5 py-1.5 text-xs bg-green-600 text-white rounded-xs">
                    Update
                </button>

                <button type="button" @click="remove(selected)"
                    class="px-3.5 py-1.5 text-xs bg-red-600 text-white rounded-xs">
                    Delete
                </button>

                <button type="button" @click="cancelEdit()"
                    class="px-3.5 py-1.5 text-xs bg-gray-400 text-white rounded-xs">
                    Cancel
                </button>
            </div>
        </div>

        @if ($name)
            <input type="hidden" name="{{ $name }}" :value="JSON.stringify(tags)">
        @endif
    </div>

    @if ($error)
        <p class="text-xs text-red-500">{{ $error }}</p>
    @endif
</div>
