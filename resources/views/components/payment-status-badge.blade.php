@props(['status'])

@php
    $map = [
        'paid' => ['Payé', 'bg-green-100 text-green-700'],
        'partial' => ['Partiel', 'bg-amber-100 text-amber-700'],
        'unpaid' => ['Impayé', 'bg-red-100 text-red-700'],
    ];
    [$label, $classes] = $map[$status] ?? [$status, 'bg-gray-100 text-gray-600'];
@endphp

<span class="inline-flex px-2 py-0.5 rounded-full text-xs {{ $classes }}">{{ $label }}</span>
