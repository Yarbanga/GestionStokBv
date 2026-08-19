@props(['label', 'value', 'tone' => 'default', 'icon' => null, 'hint' => null])

@php
    $toneMap = [
        'default' => ['text' => 'text-gray-900', 'iconBg' => 'bg-gray-100', 'iconText' => 'text-gray-500'],
        'brand' => ['text' => 'text-emerald-700', 'iconBg' => 'bg-emerald-50', 'iconText' => 'text-emerald-600'],
        'amber' => ['text' => 'text-amber-600', 'iconBg' => 'bg-amber-50', 'iconText' => 'text-amber-600'],
        'red' => ['text' => 'text-red-600', 'iconBg' => 'bg-red-50', 'iconText' => 'text-red-500'],
    ];
    $t = $toneMap[$tone] ?? $toneMap['default'];

    $icons = [
        'cash' => 'M2.25 8.25h19.5M2.25 8.25v10.5a1.5 1.5 0 001.5 1.5h16.5a1.5 1.5 0 001.5-1.5V8.25M2.25 8.25V6a1.5 1.5 0 011.5-1.5h16.5A1.5 1.5 0 0121.75 6v2.25M12 15a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z',
        'cart' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.994-4.593 2.702-6.75H5.106M7.5 14.25L5.106 5.25M7.5 14.25L6 20.25m9-6h.008v.008H15v-.008zM9 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm9 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
        'box' => 'M20.25 7.5l-8.25-4.5L3.75 7.5m16.5 0l-8.25 4.5m8.25-4.5v9l-8.25 4.5m0-9L3.75 7.5m8.25 4.5v9M3.75 7.5v9l8.25 4.5',
        'trend-up' => 'M2.25 18L9 11.25l4.306 4.306a11.95 11.95 0 015.814-5.518l2.74-1.22m0 0l-5.94-2.281m5.94 2.28l-2.28 5.941',
        'alert' => 'M12 9v3.75m0 3.75h.008v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'users' => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
        'truck' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
    ];
@endphp

<div class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 transition hover:shadow-md">
    <div class="flex items-start justify-between">
        <div>
            <div class="text-sm font-medium text-gray-500">{{ $label }}</div>
            <div class="mt-1.5 text-2xl font-bold tracking-tight {{ $t['text'] }}">{{ $value }}</div>
            @if ($hint)
                <div class="mt-1 text-xs text-gray-400">{{ $hint }}</div>
            @endif
        </div>
        @if ($icon)
            <div class="flex h-10 w-10 flex-none items-center justify-center rounded-lg {{ $t['iconBg'] }} {{ $t['iconText'] }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$icon] ?? $icons['box'] }}" />
                </svg>
            </div>
        @endif
    </div>
</div>
