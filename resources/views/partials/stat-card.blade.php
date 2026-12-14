<!-- Stat Card Component (Partials) -->
@props([
    'id' => '',
    'title' => 'Statistik',
    'value' => '0',
    'icon' => 'bi-bar-chart',
    'badge' => null,
])

<div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex items-center gap-4">
    <div class="w-11 h-11 bg-primary-soft text-primary rounded-[10px] flex items-center justify-center text-xl shrink-0">
        <i class="bi {{ $icon }}" aria-hidden="true"></i>
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-xs font-semibold text-text-secondary truncate">{{ $title }}</p>
        <h3 class="font-headline font-extrabold text-2xl text-text-primary leading-tight mt-0.5" id="{{ $id }}">
            {{ $value }}
        </h3>
        @if($badge)
            <span class="inline-block mt-1 text-xs font-semibold px-2 py-0.5 rounded-[6px] bg-bg-canvas text-text-secondary border border-border-default">
                {{ $badge }}
            </span>
        @endif
    </div>
</div>
