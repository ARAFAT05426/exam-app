@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'error' => '',
    'required' => false,
    'class' => '',
    'accept' => '',
    'multiple' => false,
])

@php
    $inputId = $id ?: ($name ?: 'file-' . uniqid());
    $bind = $model ? "wire:model.defer={$model}" : '';
    $borderClass = $error
        ? 'border-red-500 text-red-500 file:bg-red-500 file:hover:bg-red-600'
        : 'border-[hsl(240_5.9%_90%)]';
@endphp

<div x-data="{
    files: [],
    update(event) {
        this.files = Array.from(event.target.files);
    },
    remove(index) {
        this.files.splice(index, 1);
        this.sync();
    },
    sync() {
        const dt = new DataTransfer();
        this.files.forEach(f => dt.items.add(f));
        $refs.fileInput.files = dt.files;
    }
}" class="flex flex-col gap-1.5 w-full {{ $class }}">

    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <input id="{{ $inputId }}" name="{{ $name }}{{ $multiple ? '[]' : '' }}" type="file"
        {{ $required ? 'required' : '' }} {{ $accept ? "accept={$accept}" : '' }} {{ $multiple ? 'multiple' : '' }}
        {!! $bind !!} x-ref="fileInput" x-on:change="update($event)"
        class="w-full text-sm bg-transparent border-0.25 rounded-xs focus:outline-none focus:ring-0
               file:mr-3.5 file:px-3.5 file:py-2.5 file:rounded-xs file:border-0
               file:bg-primary file:text-white file:font-semibold file:transition file:duration-150 file:ease-in-out
               file:hover:bg-primary file:focus:outline-none cursor-pointer {{ $borderClass }}" />

    {{-- File names display --}}
    <template x-if="files.length > 0">
        <ul class="mt-1.5 flex flex-wrap gap-2.5">
            <template x-for="(file, index) in files" :key="file.name + index">
                <li class="des px-2.5 py-0.5 rounded-xs border-0.25 flex items-center space-x-2">
                    <span x-text="file.name" class="truncate max-w-[160px]"></span>
                    <button type="button" class="text-gray-600 hover:text-red-600 focus:outline-none"
                        x-on:click="remove(index)" aria-label="Remove file">&times;</button>
                </li>
            </template>
        </ul>
    </template>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
