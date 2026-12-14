@extends('layouts.app')

@section('title', 'Jawaban Favorit - EDUKIDS')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="font-headline font-bold text-2xl text-text-primary">
                Jawaban Favoritku
            </h1>
            <p class="text-sm text-text-secondary">
                Kumpulan penjelasan pelajaran yang kamu simpan dari percakapan bersama EDUKIDS.
            </p>
        </div>
        <a href="/chat"
            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors no-underline shrink-0">
            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            <span>Tanya EDUKIDS Lagi</span>
        </a>
    </div>

    <!-- Favorites List -->
    <div id="favoritesListContainer" class="space-y-4">
        @if(count($favorites) === 0)
            <div class="text-center py-12 px-6 bg-bg-surface border border-border-default rounded-[12px] space-y-4">
                <img src="{{ asset('images/maskot-bimbi.jpg') }}" alt="Maskot EDUKIDS" width="80" height="80"
                    class="w-20 h-20 rounded-[12px] object-cover border border-border-default mx-auto bg-primary-soft">
                <div class="space-y-1">
                    <h2 class="font-headline font-bold text-lg text-text-primary">Belum ada jawaban favorit</h2>
                    <p class="text-text-secondary text-sm max-w-md mx-auto">
                        Saat belajar di ruang chat, tekan tombol Simpan Favorit pada penjelasan EDUKIDS yang ingin kamu baca ulang nanti.
                    </p>
                </div>
                <a href="/chat"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors no-underline">
                    Mulai Belajar di Chat
                </a>
            </div>
        @else
            @foreach($favorites as $item)
                @php
                    $date = \Carbon\Carbon::parse($item['created_at'])->locale('id')->isoFormat('D MMMM Y');
                @endphp
                <article class="bg-bg-surface border border-border-default rounded-[12px] p-5 space-y-4 transition-opacity duration-200" id="fav-card-{{ $item['id'] }}">
                    <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-border-default">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded-[8px] bg-primary-soft text-on-primary-soft text-xs font-semibold">
                                {{ $item['topic_name'] }}
                            </span>
                            <span class="text-xs text-text-secondary font-medium">{{ $date }}</span>
                        </div>

                        <button type="button" onclick="unfavoriteItem({{ $item['id'] }}, {{ $item['chat_message_id'] }})"
                            aria-label="Hapus dari favorit" title="Hapus dari Favorit"
                            class="inline-flex items-center gap-1.5 min-h-[40px] px-3 rounded-[8px] bg-accent-warm-soft hover:bg-amber-200/70 text-on-accent-warm-soft text-xs font-semibold transition-colors">
                            <i class="bi bi-bookmark-star-fill text-accent-warm" aria-hidden="true"></i>
                            <span>Hapus Favorit</span>
                        </button>
                    </div>

                    <div class="p-3.5 bg-bg-canvas border border-border-default rounded-[10px] text-sm text-text-primary">
                        <span class="text-xs font-semibold text-primary block mb-1">Pertanyaanmu:</span>
                        <p class="font-medium">{{ $item['question'] }}</p>
                    </div>

                    <div class="text-sm leading-relaxed text-text-primary space-y-1.5">
                        <span class="text-xs font-semibold text-text-secondary block">Jawaban EDUKIDS:</span>
                        <div class="fav-answer-content pl-3 border-l-2 border-primary-soft">{!! nl2br(e($item['answer'])) !!}</div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <a href="/chat?session_id={{ $item['chat_session_id'] }}&highlight_message_id={{ $item['chat_message_id'] }}"
                            class="inline-flex items-center gap-1.5 min-h-[40px] px-3.5 rounded-[8px] bg-bg-canvas border border-border-default hover:border-primary hover:bg-primary-soft text-text-primary hover:text-on-primary-soft font-semibold text-xs transition-colors no-underline">
                            <span>Buka Percakapan Asal</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.fav-answer-content').forEach(el => {
            let html = el.innerHTML;

            html = html.replace(/\$\$\s*([\s\S]*?)\s*\$\$/g, (m, eq) => {
                return `<div class="my-2.5 py-2.5 px-4 bg-primary-soft border border-blue-200 rounded-[10px] font-mono font-bold text-text-primary text-center text-sm">${eq.trim()}</div>`;
            });

            html = html.replace(/\$([^\$\n]+)\$/g, (m, math) => {
                const t = math.trim();
                return `<span class="inline-flex items-center bg-primary-soft text-on-primary-soft border border-blue-200 px-1.5 py-0.5 rounded-[6px] font-mono font-semibold text-xs mx-0.5">${t}</span>`;
            });

            html = html.replace(/([a-zA-Z0-9\)]+)\^([a-zA-Z0-9]+)/g, '$1<sup>$2</sup>');
            html = html.replace(/\*\*(.*?)\*\*/g, '<strong class="font-bold text-text-primary">$1</strong>');
            html = html.replace(/\*(.*?)\*/g, '<em class="italic text-text-secondary">$1</em>');

            el.innerHTML = html;
        });
    });

    async function unfavoriteItem(favoriteId, messageId) {
        try {
            const res = await ajaxRequest('/favorites/toggle', {
                method: 'POST',
                body: JSON.stringify({ chat_message_id: messageId })
            });

            if (res && res.ok) {
                const card = document.getElementById(`fav-card-${favoriteId}`);
                if (card) {
                    card.classList.add('opacity-0');
                    setTimeout(() => {
                        card.remove();
                        const container = document.getElementById('favoritesListContainer');
                        if (container.children.length === 0) {
                            location.reload();
                        }
                    }, 200);
                }
            }
        } catch (e) {
            console.error('Failed to remove favorite', e);
        }
    }
</script>
@endpush
