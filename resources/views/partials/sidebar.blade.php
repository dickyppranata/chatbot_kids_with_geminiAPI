<!-- Student Sidebar Component (Primary Blue #1D4ED8) -->
<aside id="appSidebar" aria-label="Navigasi siswa"
    class="fixed top-0 left-0 z-40 w-[min(85vw,272px)] md:w-[272px] h-dvh transition-transform duration-200 -translate-x-full bg-primary text-white border-r border-primary-hover flex flex-col justify-between p-4 pb-safe">

    <div class="flex flex-col min-h-0 flex-1">
        <!-- Brand Header -->
        <div class="flex items-center justify-between gap-2 pb-4 mb-4 border-b border-white/15 shrink-0">
            <a href="/chat"
                class="inline-flex items-center gap-2.5 min-h-[44px] no-underline rounded-[10px] focus-visible:outline-white">
                <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="38" height="38"
                    class="w-[38px] h-[38px] rounded-[10px] object-cover border border-white/30 bg-white shrink-0">
                <div>
                    <span
                        class="font-headline font-extrabold text-lg tracking-tight text-white block leading-none">EDUKIDS</span>
                    <span class="text-xs font-medium text-blue-100 block mt-0.5">Tutor Belajar Anak</span>
                </div>
            </a>

            <button type="button" id="closeSidebarBtn" aria-label="Tutup menu"
                class="md:hidden w-11 h-11 rounded-[10px] text-white hover:bg-primary-hover flex items-center justify-center transition-colors">
                <i class="bi bi-x-lg text-lg" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Primary Action: + Chat Baru -->
        <div class="mb-4 shrink-0">
            <a href="/chat"
                class="w-full min-h-[44px] px-4 py-2.5 rounded-[10px] bg-white hover:bg-primary-soft text-primary font-headline font-bold text-sm transition-colors duration-150 flex items-center justify-center gap-2 no-underline">
                <i class="bi bi-plus-lg text-base" aria-hidden="true"></i>
                <span>Chat Baru</span>
            </a>
        </div>

        <!-- Main Navigation Links -->
        <nav aria-label="Menu utama siswa" class="space-y-1 font-sans font-semibold text-sm shrink-0">
            <a href="/chat"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('chat*') && !request()->has('session_id') ? 'bg-white text-on-primary-soft font-bold' : 'text-blue-50 hover:bg-primary-hover hover:text-white' }}">
                <i class="bi bi-chat-left-text text-base" aria-hidden="true"></i>
                <span>Tutor Chat</span>
            </a>

            <a href="/favorites"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('favorites*') ? 'bg-white text-on-primary-soft font-bold' : 'text-blue-50 hover:bg-primary-hover hover:text-white' }}">
                <i class="bi bi-bookmark-star text-base" aria-hidden="true"></i>
                <span>Jawaban Favorit</span>
            </a>

            <a href="/profile"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('profile*') ? 'bg-white text-on-primary-soft font-bold' : 'text-blue-50 hover:bg-primary-hover hover:text-white' }}">
                <i class="bi bi-person-circle text-base" aria-hidden="true"></i>
                <span>Profil Saya</span>
            </a>
        </nav>

        <!-- Chat History Section Header -->
        <div class="mt-5 mb-2 px-3 flex items-center justify-between text-xs font-semibold text-blue-100 shrink-0">
            <span>Riwayat Percakapan</span>
            <i class="bi bi-clock-history" aria-hidden="true"></i>
        </div>

        <!-- Scrollable Chat History List -->
        <div class="flex-1 min-h-0 overflow-y-auto pr-1 space-y-1" id="sidebarChatHistoryList">
            <p class="text-xs text-blue-100/90 text-center py-4">Memuat riwayat percakapan...</p>
        </div>
    </div>

    <!-- Bottom User Profile & Logout -->
    <div class="pt-3 mt-3 border-t border-white/15 space-y-2 shrink-0">
        <div class="flex items-center justify-between p-2.5 rounded-[10px] bg-primary-hover/80 border border-white/15">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div
                    class="w-9 h-9 rounded-[8px] bg-white text-primary flex items-center justify-center font-headline font-extrabold text-sm shrink-0">
                    {{ strtoupper(mb_substr(Auth::user()->name ?? 'S', 0, 1)) }}
                </div>
                <div class="truncate">
                    <p class="font-headline font-bold text-xs text-white truncate">{{ Auth::user()->name ?? 'Siswa' }}
                    </p>
                    <span
                        class="text-[11px] font-medium text-blue-100 capitalize">{{ Auth::user()->role ?? 'anak' }}</span>
                </div>
            </div>

            <button type="button" id="logoutBtn" aria-label="Keluar dari akun" title="Keluar"
                class="w-10 h-10 rounded-[8px] text-blue-100 hover:text-white hover:bg-white/15 flex items-center justify-center transition-colors shrink-0">
                <i class="bi bi-box-arrow-right text-base" aria-hidden="true"></i>
            </button>
        </div>

        <form id="logoutForm" action="/logout" method="POST" class="hidden">
            @csrf
        </form>

        <a href="/"
            class="flex items-center justify-center gap-1.5 min-h-[40px] rounded-[8px] text-xs font-semibold text-blue-100 hover:text-white hover:bg-primary-hover transition-colors no-underline">
            <i class="bi bi-house-door" aria-hidden="true"></i>
            <span>Beranda Utama</span>
        </a>
    </div>
</aside>

<!-- Sidebar Chat History Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        fetchSidebarHistory();
        window.addEventListener('refreshSidebarHistory', fetchSidebarHistory);

        async function fetchSidebarHistory() {
            const container = document.getElementById('sidebarChatHistoryList');
            if (!container) return;

            try {
                const res = await ajaxRequest('/chat/history');
                if (!res) return;
                const result = await res.json();

                if (res.ok && result.status === 'success') {
                    renderSidebarHistory(result.data);
                } else {
                    container.innerHTML = `<p class="text-xs text-blue-100 text-center py-4">Gagal memuat riwayat. Coba muat ulang halaman.</p>`;
                }
            } catch (err) {
                container.innerHTML = `<p class="text-xs text-blue-100 text-center py-4">Koneksi terputus saat memuat riwayat.</p>`;
            }
        }

        function renderSidebarHistory(sessions) {
            const container = document.getElementById('sidebarChatHistoryList');
            if (!sessions || sessions.length === 0) {
                container.innerHTML = `<p class="text-xs text-blue-100/90 text-center py-4 px-2">Belum ada riwayat percakapan. Pilih topik untuk mulai belajar.</p>`;
                return;
            }

            const urlParams = new URLSearchParams(window.location.search);
            const activeSessionId = urlParams.get('session_id') ? parseInt(urlParams.get('session_id')) : null;

            const topicIcons = {
                'Matematika': 'bi-calculator',
                'Sains / IPA': 'bi-eyedropper',
                'Bahasa Indonesia': 'bi-book',
                'Pengetahuan Umum': 'bi-globe2'
            };

            let html = '';
            sessions.forEach(session => {
                const iconClass = session.topic ? (topicIcons[session.topic.name] || 'bi-chat-left-text') : 'bi-chat-left-text';
                const isActive = activeSessionId === session.id;
                const itemCls = isActive
                    ? 'bg-white text-on-primary-soft font-bold'
                    : 'text-blue-50 hover:bg-primary-hover hover:text-white';
                const actionBtnCls = isActive
                    ? 'text-slate-500 hover:text-primary'
                    : 'text-blue-100 hover:text-white';

                html += `
                    <div class="group flex items-center justify-between gap-1 px-2.5 py-1.5 min-h-[44px] rounded-[10px] text-[13px] transition-colors duration-150 ${itemCls}">
                        <a href="/chat?session_id=${session.id}" class="flex items-center gap-2 overflow-hidden flex-1 min-w-0 no-underline text-inherit py-1">
                            <i class="bi ${iconClass} shrink-0 text-sm" aria-hidden="true"></i>
                            <span class="truncate block">${escapeHtml(session.title || 'Percakapan Tutor')}</span>
                        </a>

                        <div class="flex items-center gap-0.5 shrink-0 ${session.is_pinned ? 'opacity-100' : 'opacity-100 md:opacity-0 md:group-hover:opacity-100 md:group-focus-within:opacity-100'} transition-opacity duration-150">
                            <button type="button" onclick="togglePinSession(${session.id})" aria-label="${session.is_pinned ? 'Lepas sematan sesi' : 'Sematkan sesi'}" title="${session.is_pinned ? 'Lepas Sematan' : 'Sematkan'}" class="w-8 h-8 rounded-[8px] flex items-center justify-center ${actionBtnCls}">
                                <i class="bi ${session.is_pinned ? 'bi-pin-fill text-accent-warm' : 'bi-pin-angle'}" aria-hidden="true"></i>
                            </button>
                            <button type="button" onclick="renameSessionPrompt(${session.id}, '${escapeQuote(session.title)}')" aria-label="Ubah judul sesi" title="Ubah Judul" class="w-8 h-8 rounded-[8px] flex items-center justify-center ${actionBtnCls}">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            </button>
                            <button type="button" onclick="deleteSessionConfirm(${session.id})" aria-label="Hapus sesi" title="Hapus Chat" class="w-8 h-8 rounded-[8px] flex items-center justify-center ${isActive ? 'text-slate-500 hover:text-red-600' : 'text-blue-100 hover:text-red-200'}">
                                <i class="bi bi-trash3" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        window.togglePinSession = async function (id) {
            try {
                const res = await ajaxRequest(`/chat/history/${id}/pin`, { method: 'POST' });
                if (res && res.ok) fetchSidebarHistory();
            } catch (e) {
                console.error('Failed to pin session', e);
            }
        };

        window.renameSessionPrompt = async function (id, currentTitle) {
            const newTitle = prompt('Masukkan judul percakapan baru:', currentTitle);
            if (newTitle === null) return;
            const trimmed = newTitle.trim();
            if (!trimmed) { alert('Judul tidak boleh kosong.'); return; }

            try {
                const res = await ajaxRequest(`/chat/history/${id}`, {
                    method: 'PUT',
                    body: JSON.stringify({ title: trimmed })
                });

                if (res && res.ok) {
                    fetchSidebarHistory();
                    const urlParams = new URLSearchParams(window.location.search);
                    const activeSessionId = urlParams.get('session_id') ? parseInt(urlParams.get('session_id')) : null;
                    if (activeSessionId === id) {
                        const titleEl = document.getElementById('chatSessionTitle');
                        if (titleEl) titleEl.textContent = trimmed;
                    }
                } else if (res) {
                    const data = await res.json();
                    alert(data.message || 'Gagal mengubah judul.');
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
            }
        };

        window.deleteSessionConfirm = async function (id) {
            if (!confirm('Hapus riwayat percakapan ini beserta seluruh pesannya?')) return;

            try {
                const res = await ajaxRequest(`/chat/history/${id}`, { method: 'DELETE' });

                if (res && res.ok) {
                    fetchSidebarHistory();
                    const urlParams = new URLSearchParams(window.location.search);
                    const activeSessionId = urlParams.get('session_id') ? parseInt(urlParams.get('session_id')) : null;
                    if (activeSessionId === id) window.location.href = '/chat';
                } else {
                    alert('Gagal menghapus percakapan.');
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
            }
        };

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        function escapeQuote(str) {
            if (!str) return '';
            return str.replace(/'/g, "\\'");
        }
    });
</script>