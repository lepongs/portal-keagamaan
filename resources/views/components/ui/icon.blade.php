@props([
    'name',
    'class' => 'text-[18px]',
])

<span class="material-symbols-outlined {{ $class }}" aria-hidden="true">{{ $name }}</span>
