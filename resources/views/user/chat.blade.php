@extends('layouts.app')

@section('title', 'Tutor Chat - EDUKIDS')

@section('content')
<div class="flex flex-col min-h-[calc(100dvh-84px)] md:h-[calc(100dvh-100px)] max-w-4xl mx-auto">

    <!-- Top Workspace Header Bar -->
    <div class="bg-bg-surface border border-border-default rounded-[12px] p-3 sm:p-4 mb-2.5 sm:mb-3 flex flex-col lg:flex-row lg:items-center justify-between gap-2.5 sm:gap-3">
        <div class="flex items-center gap-2.5 sm:gap-3 overflow-hidden">
            <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="38" height="38"
                class="w-9 h-9 sm:w-10 sm:h-10 rounded-[10px] object-cover border border-border-default shrink-0" id="chatTopicIcon">

            <div class="truncate">
                <div class="flex items-center gap-2">
                    <h1 class="font-headline font-bold text-sm sm:text-base md:text-lg text-text-primary truncate" id="chatSessionTitle">
                        Tutor Belajar EDUKIDS
                    </h1>
                    <span id="topicBadge" class="hidden px-2 py-0.5 rounded-[8px] bg-primary-soft text-on-primary-soft font-semibold text-xs shrink-0"></span>
                </div>
                <p class="hidden sm:block text-xs text-text-secondary truncate" id="chatSessionSubtitle">
                    Pilih topik pelajaran atau ketik pertanyaanmu di bawah.
                </p>
            </div>
        </div>

        @php
            $topicIcons = [
                'Matematika'        => 'bi-calculator',
                'Sains / IPA'       => 'bi-eyedropper',
                'Bahasa Indonesia'  => 'bi-book',
                'Pengetahuan Umum'  => 'bi-globe2',
            ];
        @endphp
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0" id="topicSelectorPills" role="tablist" aria-label="Pilih topik pelajaran">
            @foreach($topics as $t)
                @php $icon = $topicIcons[$t->name] ?? 'bi-journal-bookmark'; @endphp
                <button type="button" onclick="selectTopic({{ $t->id }})" class="topic-pill inline-flex items-center gap-1.5 min-h-[44px] px-3.5 rounded-[10px] text-xs font-semibold transition-colors border shrink-0 bg-bg-canvas text-text-primary border-border-default hover:bg-primary-soft hover:text-on-primary-soft hover:border-primary" data-topic-id="{{ $t->id }}">
                    <i class="bi {{ $icon }}" aria-hidden="true"></i>
                    <span>{{ $t->name }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Main Chat Feed Area -->
    <div class="flex-1 bg-bg-surface border border-border-default rounded-[12px] p-3 sm:p-4 md:p-6 overflow-y-auto space-y-3.5 sm:space-y-4 text-sm scroll-smooth" id="chatFeed">

        <!-- Empty State / Welcome Banner -->
        <div id="welcomeBanner" class="py-6 sm:py-8 px-2 sm:px-6 text-center max-w-2xl mx-auto space-y-5">
            <img src="{{ asset('images/maskot-bimbi.jpg') }}" alt="Maskot EDUKIDS siap membantu belajar" width="96" height="96"
                class="w-24 h-24 rounded-[12px] object-cover border border-border-default mx-auto bg-primary-soft" id="welcomeMascot">
            <div class="space-y-1.5">
                <h2 class="font-headline font-bold text-xl sm:text-2xl text-text-primary" id="welcomeTitle">
                    Mau belajar apa hari ini?
                </h2>
                <p class="text-text-secondary text-sm leading-relaxed max-w-lg mx-auto" id="welcomeDesc">
                    Pilih salah satu topik pelajaran di atas, lalu klik contoh pertanyaan di bawah atau tulis soalmu sendiri.
                </p>
            </div>

            <!-- Sample Prompt Chips -->
            <div class="pt-1 text-left">
                <p class="text-xs font-semibold text-text-secondary mb-2.5 text-center">
                    Contoh pertanyaan untuk memulai:
                </p>
                <div class="grid sm:grid-cols-2 gap-2.5" id="samplePromptChips">
                    @foreach($topics as $t)
                        @foreach($t->examplePrompts->take(1) as $ep)
                            <button type="button" onclick="sendPromptDirectly('{{ e($ep->question_text) }}')"
                                class="min-h-[44px] px-3.5 py-2.5 rounded-[10px] bg-bg-canvas border border-border-default text-text-primary text-xs sm:text-sm font-medium hover:bg-primary-soft hover:border-primary hover:text-on-primary-soft transition-colors text-left flex items-center justify-between gap-2">
                                <span>{{ $ep->question_text }}</span>
                                <i class="bi bi-arrow-up-right text-xs text-primary shrink-0" aria-hidden="true"></i>
                            </button>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Composer Bar (Sticky & Mobile Keyboard Safe) -->
    <div class="sticky bottom-0 z-10 mt-2.5 sm:mt-3 pt-1 bg-bg-canvas pb-safe shrink-0">
        <!-- Error Alert -->
        <div id="chatErrorAlert" role="alert" class="hidden mb-2 px-4 py-2.5 rounded-[10px] bg-accent-warm-soft text-on-accent-warm-soft text-xs font-semibold flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill shrink-0" aria-hidden="true"></i>
            <span id="chatErrorText"></span>
        </div>

        <form id="chatForm" class="flex items-center gap-2 bg-bg-surface border border-border-strong p-2 rounded-[12px] focus-within:border-primary transition-colors">
            <label for="messageInput" class="sr-only">Tulis pertanyaan pelajaran</label>
            <input
                type="text"
                id="messageInput"
                placeholder="Tulis pertanyaan pelajaranmu di sini..."
                autocomplete="off"
                required
                class="flex-1 min-h-[44px] px-3.5 py-2 bg-transparent border-0 text-text-primary text-sm placeholder:text-slate-400 focus:outline-none focus:ring-0"
            >

            <button
                type="submit"
                id="sendBtn"
                aria-label="Kirim pesan"
                class="min-w-[44px] min-h-[44px] px-4 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm flex items-center justify-center gap-2 transition-colors shrink-0 disabled:opacity-50"
            >
                <span class="hidden sm:inline">Kirim</span>
                <i class="bi bi-send-fill text-sm" id="sendBtnIcon" aria-hidden="true"></i>
                <svg id="sendBtnSpinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    </div>

</div>

<!-- JavaScript Chat Controller (Fullstack Session Auth) -->
<script>
    // Inisialisasi data topik dari server-side Blade JSON
    const allTopicsData = @json($topics);
    let activeTopicId = null;
    let activeSessionId = null;

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        activeSessionId = urlParams.get('session_id') ? parseInt(urlParams.get('session_id')) : null;
        activeTopicId = urlParams.get('topic_id') ? parseInt(urlParams.get('topic_id')) : null;
        const initialPrompt = urlParams.get('prompt');

        const chatFeed = document.getElementById('chatFeed');
        const welcomeBanner = document.getElementById('welcomeBanner');
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const sendBtnIcon = document.getElementById('sendBtnIcon');
        const sendBtnSpinner = document.getElementById('sendBtnSpinner');
        const chatErrorAlert = document.getElementById('chatErrorAlert');
        const chatErrorText = document.getElementById('chatErrorText');

        // Default to first learning topic when starting a new chat session
        if (!activeTopicId && !activeSessionId && allTopicsData.length > 0) {
            activeTopicId = allTopicsData[0].id;
        }

        // Apply topic selection visually if preset
        if (activeTopicId) {
            highlightTopicPill(activeTopicId);
            renderExamplePrompts(activeTopicId);
        }

        // Load session history if session_id is present
        if (activeSessionId) {
            loadSessionHistory(activeSessionId);
        }

        // Auto-send prompt if passed in URL query
        if (initialPrompt && !activeSessionId) {
            messageInput.value = initialPrompt;
            setTimeout(() => {
                chatForm.dispatchEvent(new Event('submit'));
            }, 500);
        }

        // Keep composer visible above mobile on-screen keyboard
        messageInput?.addEventListener('focus', () => {
            setTimeout(() => {
                messageInput.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 250);
        });

        // Handle Form Submit
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            messageInput.value = '';
            setLoading(true);
            hideError();

            if (welcomeBanner) {
                welcomeBanner.classList.add('hidden');
            }

            appendMessageBubble('user', message);
            scrollToBottom();

            const typingBubbleId = appendTypingIndicator();
            scrollToBottom();

            try {
                const payload = { message };
                if (activeSessionId) {
                    payload.session_id = activeSessionId;
                } else if (activeTopicId) {
                    payload.topic_id = activeTopicId;
                }

                // Call fullstack web route /chat/send with CSRF session auth
                const response = await ajaxRequest('/chat/send', {
                    method: 'POST',
                    body: JSON.stringify(payload)
                });

                if (!response) {
                    removeTypingIndicator(typingBubbleId);
                    setLoading(false);
                    return;
                }

                const data = await response.json();
                removeTypingIndicator(typingBubbleId);

                if (response.ok && data.status === 'success') {
                    activeSessionId = data.data.session_id;

                    const newUrl = new URL(window.location.href);
                    newUrl.searchParams.set('session_id', activeSessionId);
                    if (initialPrompt) newUrl.searchParams.delete('prompt');
                    window.history.pushState({}, '', newUrl);

                    window.dispatchEvent(new Event('refreshSidebarHistory'));

                    const botMsg = data.data.bot_message;
                    appendMessageBubble('bot', botMsg.message, botMsg.id, data.data.model_used);
                    scrollToBottom();
                } else {
                    showError(data.message || 'Gagal mengirim pesan. Silakan coba lagi.');
                }
            } catch (err) {
                removeTypingIndicator(typingBubbleId);
                showError('Terjadi masalah koneksi jaringan.');
            } finally {
                setLoading(false);
            }
        });

        function highlightTopicPill(topicId) {
            document.querySelectorAll('.topic-pill').forEach(btn => {
                const tId = btn.getAttribute('data-topic-id');
                if ((!topicId && tId === 'all') || (topicId && parseInt(tId) === topicId)) {
                    btn.className = 'topic-pill inline-flex items-center gap-1.5 min-h-[44px] px-3.5 rounded-[10px] text-xs font-semibold transition-colors border shrink-0 bg-primary text-white border-primary';
                } else {
                    btn.className = 'topic-pill inline-flex items-center gap-1.5 min-h-[44px] px-3.5 rounded-[10px] text-xs font-semibold transition-colors border shrink-0 bg-bg-canvas text-text-primary border-border-default hover:bg-primary-soft hover:text-on-primary-soft hover:border-primary';
                }
            });
        }

        function renderExamplePrompts(topicId) {
            const container = document.getElementById('samplePromptChips');
            const welcomeTitle = document.getElementById('welcomeTitle');
            const badge = document.getElementById('topicBadge');

            if (!container) return;

            let promptsToDisplay = [];
            let currentTopic = null;

            if (topicId) {
                currentTopic = allTopicsData.find(t => t.id === topicId);
            }

            if (currentTopic) {
                promptsToDisplay = currentTopic.example_prompts ? currentTopic.example_prompts.map(ep => ep.question_text) : [];
                welcomeTitle.textContent = `Belajar ${currentTopic.name}`;
                badge.textContent = currentTopic.name;
                badge.classList.remove('hidden');
            } else {
                allTopicsData.forEach(t => {
                    if (t.example_prompts && t.example_prompts.length > 0) {
                        promptsToDisplay.push(t.example_prompts[0].question_text);
                    }
                });
                welcomeTitle.textContent = 'Mau belajar apa hari ini?';
                badge.classList.add('hidden');
            }

            if (promptsToDisplay.length === 0) {
                container.innerHTML = `<div class="text-text-secondary text-xs font-medium col-span-2 text-center">Belum ada saran pertanyaan pada topik ini.</div>`;
                return;
            }

            let html = '';
            promptsToDisplay.forEach(qText => {
                html += `
                    <button type="button" onclick="sendPromptDirectly('${escapeHtml(qText)}')"
                        class="min-h-[44px] px-3.5 py-2.5 rounded-[10px] bg-bg-canvas border border-border-default text-text-primary text-xs sm:text-sm font-medium hover:bg-primary-soft hover:border-primary hover:text-on-primary-soft transition-colors text-left flex items-center justify-between gap-2">
                        <span>${escapeHtml(qText)}</span>
                        <i class="bi bi-arrow-up-right text-xs text-primary shrink-0" aria-hidden="true"></i>
                    </button>
                `;
            });

            container.innerHTML = html;
        }

        window.selectTopic = function(topicId) {
            activeTopicId = topicId;
            highlightTopicPill(activeTopicId);
            renderExamplePrompts(activeTopicId);

            const newUrl = new URL(window.location.href);
            if (topicId) {
                newUrl.searchParams.set('topic_id', topicId);
            } else {
                newUrl.searchParams.delete('topic_id');
            }
            window.history.pushState({}, '', newUrl);
        };

        async function loadSessionHistory(sessionId) {
            try {
                const res = await ajaxRequest(`/chat/history/${sessionId}`);
                if (!res) return;

                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    const session = data.data.session;
                    const messages = data.data.messages;

                    document.getElementById('chatSessionTitle').textContent = session.title || 'Percakapan Tutor';
                    if (session.topic) {
                        const badge = document.getElementById('topicBadge');
                        badge.textContent = session.topic.name;
                        badge.classList.remove('hidden');
                        activeTopicId = session.topic.id;
                        highlightTopicPill(activeTopicId);
                    }

                    if (welcomeBanner) welcomeBanner.classList.add('hidden');

                    messages.forEach(msg => {
                        appendMessageBubble(msg.sender_type, msg.message, msg.id, null, msg.is_favorite);
                    });

                    const highlightId = urlParams.get('highlight_message_id');
                    if (highlightId) {
                        setTimeout(() => {
                            const targetEl = document.getElementById(`msg-${highlightId}`);
                            if (targetEl) {
                                targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                targetEl.classList.add('ring-4', 'ring-amber-400', 'bg-amber-50/50', 'rounded-2xl', 'p-2', 'transition-all', 'duration-500');
                                setTimeout(() => {
                                    targetEl.classList.remove('ring-4', 'ring-amber-400', 'bg-amber-50/50', 'p-2');
                                }, 3000);
                            } else {
                                scrollToBottom();
                            }
                        }, 600);
                    } else {
                        scrollToBottom();
                    }
                }
            } catch (e) {
                console.error('Failed to load session history', e);
            }
        }

        function appendMessageBubble(sender, text, msgId = null, modelUsed = null, isFavorite = false) {
            const wrapper = document.createElement('div');
            wrapper.className = `flex ${sender === 'user' ? 'justify-end' : 'justify-start'} animate-fade-in my-2`;
            if (msgId) wrapper.id = `msg-${msgId}`;

            if (sender === 'user') {
                wrapper.innerHTML = `
                    <div class="max-w-[90%] sm:max-w-[75%] px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-[12px] rounded-tr-[4px] bg-primary text-white font-medium text-sm leading-relaxed break-words">
                        ${escapeHtml(text)}
                    </div>
                `;
            } else {
                const { cleanText, quizHtml } = parseQuizWidget(text, msgId);
                const formattedText = formatMarkdown(cleanText);
                wrapper.innerHTML = `
                    <div class="flex items-start gap-2.5 sm:gap-3 max-w-[96%] sm:max-w-[82%] min-w-0">
                        <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Avatar EDUKIDS" width="36" height="36"
                            class="w-8 h-8 sm:w-9 sm:h-9 rounded-[10px] object-cover border border-border-default shrink-0 mt-0.5">
                        <div class="bg-bg-canvas border border-border-default rounded-[12px] rounded-tl-[4px] p-3 sm:p-4 text-text-primary leading-relaxed space-y-2.5 min-w-0 flex-1">
                            <div class="text-sm font-normal prose prose-slate max-w-none">
                                ${formattedText}
                            </div>
                            ${quizHtml}
                            <div class="flex items-center justify-between flex-wrap pt-2.5 border-t border-border-default text-xs text-text-secondary gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-text-primary">EDUKIDS</span>
                                    <span class="bg-bg-surface border border-border-default px-2 py-0.5 rounded-[6px] text-[11px]">${modelUsed || 'Tutor AI'}</span>
                                </div>
                                ${msgId ? `
                                <button type="button" onclick="toggleFavoriteMessage(${msgId}, this)" class="inline-flex items-center gap-1.5 min-h-[36px] px-2.5 py-1 rounded-[8px] bg-accent-warm-soft hover:bg-amber-200/70 text-on-accent-warm-soft font-semibold text-xs transition-colors" title="${isFavorite ? 'Hapus dari Favorit' : 'Simpan Jawaban Favorit'}">
                                    <i class="bi ${isFavorite ? 'bi-bookmark-star-fill text-accent-warm' : 'bi-bookmark-star'}" aria-hidden="true"></i>
                                    <span>${isFavorite ? 'Tersimpan' : 'Simpan Favorit'}</span>
                                </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
            }

            chatFeed.appendChild(wrapper);
        }

        function parseQuizWidget(rawText, msgId) {
            const uid = 'quiz_' + (msgId || Date.now() + '_' + Math.floor(Math.random() * 1000));
            const multiMatch = rawText.match(/\[KUIS\]([\s\S]*?)\[\/KUIS\]/i);

            if (multiMatch) {
                try {
                    const items = JSON.parse(multiMatch[1].trim());
                    if (Array.isArray(items) && items.length > 0) {
                        const cleanText = rawText.replace(multiMatch[0], '').trim();
                        const questionsHtml = items.map((q, i) => {
                            const num = i + 1;
                            const soalHtml = `<div class="text-xs sm:text-sm font-semibold text-text-primary">${num}. ${escapeHtml(q.soal || '')}</div>`;
                            if (q.tipe === 'pg' && Array.isArray(q.opsi) && q.opsi.length > 0) {
                                const radios = q.opsi.map(opt => `
                                    <label class="flex items-center gap-2.5 min-h-[44px] px-3 py-2 rounded-[8px] border border-border-default bg-bg-surface hover:border-primary hover:bg-primary-soft/60 cursor-pointer transition-colors text-xs sm:text-sm text-text-primary font-medium">
                                        <input type="radio" name="${uid}_q${i}" value="${escapeHtml(opt)}" class="text-primary accent-blue-700">
                                        <span>${escapeHtml(opt)}</span>
                                    </label>
                                `).join('');
                                return `<div class="space-y-2" data-quiz-item="${i}" data-quiz-type="pg">${soalHtml}<div class="space-y-1.5">${radios}</div></div>`;
                            }
                            return `
                                <div class="space-y-1.5" data-quiz-item="${i}" data-quiz-type="uraian">
                                    <label for="${uid}_q${i}" class="block text-xs sm:text-sm font-semibold text-text-primary">${num}. ${escapeHtml(q.soal || '')}</label>
                                    <textarea id="${uid}_q${i}" rows="2" placeholder="Tulis jawabanmu di sini..." class="w-full rounded-[8px] border border-border-strong bg-bg-surface px-3 py-2 text-xs sm:text-sm text-text-primary focus:border-primary"></textarea>
                                </div>
                            `;
                        }).join('<hr class="border-blue-200/70">');

                        const quizHtml = `
                            <div id="${uid}_box" class="mt-3 p-4 rounded-[12px] bg-primary-soft border border-blue-200 space-y-3.5">
                                <div class="text-xs font-headline font-bold text-accent-warm flex items-center gap-1.5">
                                    <i class="bi bi-patch-question-fill" aria-hidden="true"></i>
                                    <span>Kuis Singkat (${items.length} Soal)</span>
                                </div>
                                ${questionsHtml}
                                <button type="button" onclick="submitMultiQuiz('${uid}', ${items.length})" class="w-full sm:w-auto min-h-[44px] px-4 py-2 rounded-[10px] bg-primary hover:bg-primary-hover text-white text-xs sm:text-sm font-headline font-bold transition-colors">
                                    Kirim Semua Jawaban & Lihat Skor
                                </button>
                            </div>
                        `;
                        return { cleanText, quizHtml };
                    }
                } catch (e) {
                    // Fallback jika JSON tidak valid: biarkan teks tampil normal
                }
            }

            const pgMatch = rawText.match(/\[KUIS_PG\]([\s\S]*?)\[\/KUIS_PG\]/i);
            const uraianMatch = rawText.match(/\[KUIS_URAIAN\]([\s\S]*?)\[\/KUIS_URAIAN\]/i);

            if (pgMatch) {
                const cleanText = rawText.replace(pgMatch[0], '').trim();
                const options = pgMatch[1].split('\n').map(l => l.trim()).filter(Boolean);
                if (options.length > 0) {
                    const radiosHtml = options.map((opt, idx) => `
                        <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:border-terracotta/60 hover:bg-orange-50/50 cursor-pointer transition-all text-xs sm:text-sm text-slate-700 font-medium">
                            <input type="radio" name="${uid}" value="${escapeHtml(opt)}" class="text-terracotta focus:ring-terracotta accent-orange-600">
                            <span>${escapeHtml(opt)}</span>
                        </label>
                    `).join('');
                    const quizHtml = `
                        <div id="${uid}_box" class="mt-3 p-3 rounded-xl bg-amber-50/60 border border-amber-200/70 space-y-2">
                            <div class="text-xs font-bold text-amber-800"><i class="bi bi-ui-radios mr-1"></i> Pilih Jawabanmu:</div>
                            <div class="space-y-1.5">${radiosHtml}</div>
                            <button type="button" onclick="submitQuizPG('${uid}')" class="mt-1 px-3.5 py-1.5 rounded-xl bg-terracotta hover:bg-orange-600 text-white text-xs font-semibold shadow-sm transition-all">
                                Kirim Jawaban
                            </button>
                        </div>
                    `;
                    return { cleanText, quizHtml };
                }
            }

            if (uraianMatch) {
                const cleanText = rawText.replace(uraianMatch[0], '').trim();
                const placeholder = uraianMatch[1].trim() || 'Tulis jawabanmu di sini...';
                const quizHtml = `
                    <div id="${uid}_box" class="mt-3 p-3 rounded-xl bg-amber-50/60 border border-amber-200/70 space-y-2">
                        <div class="text-xs font-bold text-amber-800"><i class="bi bi-pencil-square mr-1"></i> Tulis Jawabanmu:</div>
                        <textarea id="${uid}_input" rows="2" placeholder="${escapeHtml(placeholder)}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:border-terracotta"></textarea>
                        <button type="button" onclick="submitQuizUraian('${uid}')" class="px-3.5 py-1.5 rounded-xl bg-terracotta hover:bg-orange-600 text-white text-xs font-semibold shadow-sm transition-all">
                            Kirim Jawaban
                        </button>
                    </div>
                `;
                return { cleanText, quizHtml };
            }

            return { cleanText: rawText, quizHtml: '' };
        }

        function lockQuizBox(uid) {
            const box = document.getElementById(uid + '_box');
            if (!box) return;
            box.querySelectorAll('input, textarea, button').forEach(el => el.disabled = true);
            box.classList.add('opacity-70');
        }

        window.submitMultiQuiz = function(uid, count) {
            const box = document.getElementById(uid + '_box');
            if (!box) return;
            const answers = [];
            for (let i = 0; i < count; i++) {
                const itemEl = box.querySelector(`[data-quiz-item="${i}"]`);
                const type = itemEl ? itemEl.dataset.quizType : 'uraian';
                let val = '';
                if (type === 'pg') {
                    const checked = box.querySelector(`input[name="${uid}_q${i}"]:checked`);
                    val = checked ? checked.value : '';
                } else {
                    const ta = document.getElementById(`${uid}_q${i}`);
                    val = ta ? ta.value.trim() : '';
                }
                if (!val) {
                    alert(`Soal nomor ${i + 1} belum dijawab ya, Dek!`);
                    return;
                }
                answers.push(`${i + 1}. ${val}`);
            }
            lockQuizBox(uid);
            messageInput.value = 'Jawaban Kuis Saya:\n' + answers.join('\n');
            chatForm.requestSubmit();
        };

        window.submitQuizPG = function(uid) {
            const selected = document.querySelector(`input[name="${uid}"]:checked`);
            if (!selected) {
                alert('Pilih salah satu jawaban dulu ya, Dek!');
                return;
            }
            lockQuizBox(uid);
            messageInput.value = 'Jawaban saya: ' + selected.value;
            chatForm.requestSubmit();
        };

        window.submitQuizUraian = function(uid) {
            const input = document.getElementById(uid + '_input');
            const val = input ? input.value.trim() : '';
            if (!val) {
                alert('Tulis jawabanmu dulu ya, Dek!');
                return;
            }
            lockQuizBox(uid);
            messageInput.value = 'Jawaban saya: ' + val;
            chatForm.requestSubmit();
        };

        window.toggleFavoriteMessage = async function(messageId, btnElement) {
            try {
                const res = await ajaxRequest('/favorites/toggle', {
                    method: 'POST',
                    body: JSON.stringify({ chat_message_id: messageId })
                });

                if (res && res.ok) {
                    const result = await res.json();
                    if (result.status === 'success') {
                        const icon = btnElement.querySelector('i');
                        const label = btnElement.querySelector('span');
                        if (result.is_favorite) {
                            icon.className = 'bi bi-bookmark-star-fill text-accent-warm';
                            if (label) label.textContent = 'Tersimpan';
                            btnElement.title = 'Hapus dari Favorit';
                        } else {
                            icon.className = 'bi bi-bookmark-star';
                            if (label) label.textContent = 'Simpan Favorit';
                            btnElement.title = 'Simpan Jawaban Favorit';
                        }
                    } else {
                        alert(result.message || 'Gagal mengubah favorit.');
                    }
                }
            } catch (e) {
                alert('Gagal mengubah favorit karena masalah koneksi.');
            }
        };

        function appendTypingIndicator() {
            const id = 'typing_' + Date.now();
            const wrapper = document.createElement('div');
            wrapper.id = id;
            wrapper.className = 'flex justify-start my-2';
            wrapper.innerHTML = `
                <div class="flex items-center gap-3" role="status" aria-live="polite">
                    <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Avatar EDUKIDS" width="36" height="36"
                        class="w-9 h-9 rounded-[10px] object-cover border border-border-default shrink-0">
                    <div class="bg-bg-canvas border border-border-default rounded-[12px] rounded-tl-[4px] px-4 py-3 text-text-secondary flex items-center gap-2 text-xs font-semibold">
                        <span class="inline-block w-3.5 h-3.5 rounded-full border-2 border-primary border-t-transparent animate-spin" aria-hidden="true"></span>
                        <span>EDUKIDS sedang menyiapkan jawaban...</span>
                    </div>
                </div>
            `;
            chatFeed.appendChild(wrapper);
            return id;
        }

        function removeTypingIndicator(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        function scrollToBottom() {
            chatFeed.scrollTop = chatFeed.scrollHeight;
        }

        function setLoading(isLoading) {
            messageInput.disabled = isLoading;
            sendBtn.disabled = isLoading;
            if (isLoading) {
                sendBtnIcon.classList.add('hidden');
                sendBtnSpinner.classList.remove('hidden');
            } else {
                sendBtnIcon.classList.remove('hidden');
                sendBtnSpinner.classList.add('hidden');
                messageInput.focus();
            }
        }

        function showError(msg) {
            chatErrorText.textContent = msg;
            chatErrorAlert.classList.remove('hidden');
        }

        function hideError() {
            chatErrorAlert.classList.add('hidden');
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        function formatMarkdown(text) {
            if (!text) return '';

            let formatted = escapeHtml(text);

            // 1. Convert block math $$ equation $$ -> Styled Equation Card
            formatted = formatted.replace(/\$\$\s*([\s\S]*?)\s*\$\$/g, (match, eq) => {
                return `<div class="my-2.5 py-2.5 px-4 bg-amber-50/90 border border-amber-200/90 rounded-2xl font-mono font-bold text-slate-900 text-center shadow-xs text-sm">${eq.trim()}</div>`;
            });

            // 2. Convert inline math $ equation / variable $ -> Styled Inline Math Badge
            formatted = formatted.replace(/\$([^\$\n]+)\$/g, (match, mathContent) => {
                const trimmed = mathContent.trim();
                // Single variable like x, y, a
                if (/^[a-zA-Z0-9]$/.test(trimmed)) {
                    return `<span class="inline-flex items-center justify-center bg-amber-100/90 text-amber-900 border border-amber-300/80 px-1.5 py-0.2 rounded-md font-mono font-bold text-[13px] mx-0.5">${trimmed}</span>`;
                }
                // Math equation like x + 5 = 12
                return `<span class="inline-flex items-center bg-slate-100 text-slate-900 border border-slate-200/80 px-2 py-0.5 rounded-lg font-mono font-bold text-xs md:text-sm mx-1 shadow-2xs">${trimmed}</span>`;
            });

            // 3. Exponents/powers like x^2 or a^n -> x<sup>2</sup>
            formatted = formatted.replace(/([a-zA-Z0-9\)]+)\^([a-zA-Z0-9]+)/g, '$1<sup>$2</sup>');

            // 4. Bold text **text**
            formatted = formatted.replace(/\*\*(.*?)\*\*/g, '<strong class="font-bold text-slate-900">$1</strong>');

            // 5. Italic text *text*
            formatted = formatted.replace(/\*(.*?)\*/g, '<em class="italic text-slate-700">$1</em>');

            // 6. Ordered list items "1. ", "2. "
            formatted = formatted.replace(/^(\d+)\.\s+(.*)$/gm, '<div class="flex items-start gap-2 my-1 pl-1"><span class="font-bold text-terracotta shrink-0">$1.</span><span>$2</span></div>');

            // 7. Unordered list items "- " or "* "
            formatted = formatted.replace(/^[\-\*]\s+(.*)$/gm, '<div class="flex items-start gap-2 my-1 pl-1"><span class="text-terracotta font-bold shrink-0">•</span><span>$2</span></div>');

            // 8. Line breaks
            formatted = formatted.replace(/\n/g, '<br>');

            return formatted;
        }

        window.sendPromptDirectly = function(promptText) {
            messageInput.value = promptText;
            chatForm.dispatchEvent(new Event('submit'));
        };
    });
</script>
@endsection
