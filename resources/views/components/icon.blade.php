@props([
    'name',
    'class' => 'w-5 h-5',
    'stroke' => 1.5,
    'color' => 'currentColor'
])

<i data-lucide="{{ $name }}"
   class="{{ $class }}"
   style="stroke-width: {{ $stroke }}; color: {{ $color }};">
</i>
