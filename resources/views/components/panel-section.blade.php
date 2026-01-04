@props([
    'title' => null,
    'description' => null,
    'actions' => null,
    'variant' => 'default',
])

@php
    $variantClasses = match ($variant) {
        'accent' => 'bg-gradient-to-br from-slate-50 to-white',
        default => 'bg-white',
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-xl border border-gray-100 shadow-sm p-4 sm:p-5 {$variantClasses} space-y-5"]) }}>
    @if ($title)
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                @if ($description)
                    <p class="text-sm text-gray-500 mt-1 max-w-2xl">
                        {{ $description }}
                    </p>
                @endif
            </div>
            @if ($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <div class="space-y-4">
        {{ $slot }}
    </div>
</div>
