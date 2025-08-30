@props(['wireModel' => null])

@php
    $inputId = $name ?? \Illuminate\Support\Str::slug($label);
@endphp

<div>
    <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-500 ">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $inputId }}"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' => 'mt-1 block w-full rounded border-gray-300  bg-white  text-gray-900  focus:outline-none focus:ring-2 focus:ring-blue-500'
        ]) }}
        @if ($wireModel) wire:model="{{ $wireModel }}" @endif
    />

    @error($wireModel ?? $name)
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>
