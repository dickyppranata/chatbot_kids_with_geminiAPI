<!-- Topic Card Component (Partials) -->
@props([
    'topicId' => null,
    'title' => 'Topik Belajar',
    'icon' => 'bi-journal-bookmark',
    'description' => 'Deskripsi materi pelajaran.',
    'prompts' => [],
])

<div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex flex-col justify-between gap-4">
    <div>
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-primary-soft text-primary rounded-[10px] flex items-center justify-center text-xl shrink-0">
                <i class="bi {{ $icon }}" aria-hidden="true"></i>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-[8px] bg-primary-soft text-on-primary-soft">
                SD / SMP
            </span>
        </div>

        <h3 class="font-headline font-bold text-lg text-text-primary mb-1.5">
            {{ $title }}
        </h3>
        <p class="text-sm text-text-secondary leading-relaxed mb-4">
            {{ $description }}
        </p>

        @if(count($prompts) > 0)
            <div class="space-y-1.5 mb-2">
                <p class="text-xs font-semibold text-text-secondary">Contoh Pertanyaan:</p>
                <div class="flex flex-col gap-1.5">
                    @foreach($prompts as $prompt)
                        <a
                            href="/chat?{{ $topicId ? 'topic_id='.$topicId.'&' : '' }}prompt={{ urlencode($prompt) }}"
                            class="inline-flex items-center gap-2 min-h-[44px] px-3 py-2 rounded-[8px] bg-bg-canvas text-text-primary border border-border-default hover:bg-primary-soft hover:border-primary hover:text-on-primary-soft text-xs font-medium transition-colors no-underline"
                        >
                            <i class="bi bi-chat-left-text text-primary shrink-0" aria-hidden="true"></i>
                            <span class="truncate">{{ $prompt }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <a
        href="/chat{{ $topicId ? '?topic_id='.$topicId : '' }}"
        class="w-full min-h-[44px] px-4 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors flex items-center justify-center gap-2 no-underline"
    >
        <span>Mulai Belajar Topik Ini</span>
        <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </a>
</div>
