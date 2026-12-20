@props(['label', 'value', 'color' => 'text-indigo-600'])

<div class="bg-white border border-gray-200 rounded-lg p-5">
    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold {{ $color }}">{{ $value }}</p>
</div>
