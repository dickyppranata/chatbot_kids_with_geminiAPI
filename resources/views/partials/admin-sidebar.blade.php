<!-- Admin Sidebar Component (#0F172A Rail) -->
<aside id="adminSidebar" aria-label="Navigasi admin"
    class="fixed top-0 left-0 z-40 w-[min(85vw,272px)] md:w-[272px] h-dvh transition-transform duration-200 -translate-x-full bg-admin-rail text-slate-100 flex flex-col justify-between p-4 pb-safe border-r border-slate-800">

    <div class="flex flex-col min-h-0 flex-1">
        <!-- Logo & Admin Branding Header -->
        <div class="flex items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-800 shrink-0">
            <a href="/admin/dashboard"
                class="inline-flex items-center gap-2.5 min-h-[44px] no-underline rounded-[10px]">
                <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="38" height="38"
                    class="w-[38px] h-[38px] rounded-[10px] object-cover border border-slate-700 bg-white shrink-0">
                <div class="truncate">
                    <div class="flex items-center gap-1.5">
                        <span
                            class="font-headline font-extrabold text-lg tracking-tight text-white leading-none">EDUKIDS</span>
                        <span
                            class="px-1.5 py-0.5 rounded-[4px] text-[10px] font-bold uppercase tracking-wider bg-primary text-white">
                            Admin
                        </span>
                    </div>
                    <span class="text-xs text-slate-400 block mt-0.5">Panel Pengelola</span>
                </div>
            </a>

            <button type="button" id="closeAdminSidebarBtn" aria-label="Tutup menu admin"
                class="md:hidden w-11 h-11 rounded-[10px] text-slate-200 hover:bg-slate-800 flex items-center justify-center transition-colors">
                <i class="bi bi-x-lg text-lg" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Admin Navigation Links -->
        <nav aria-label="Menu utama admin"
            class="space-y-1 font-sans font-semibold text-sm overflow-y-auto pr-1 flex-1">
            <a href="/admin/dashboard"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/dashboard*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-grid-1x2 text-base" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-400">
                Kelola Data Master
            </div>

            <a href="/admin/users"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/users*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-people text-base" aria-hidden="true"></i>
                <span>Manajemen Pengguna</span>
            </a>

            <a href="/admin/topics"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/topics*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-journal-bookmark text-base" aria-hidden="true"></i>
                <span>Manajemen Topik</span>
            </a>

            <a href="/admin/prompts"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/prompts*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-sliders text-base" aria-hidden="true"></i>
                <span>Manajemen Prompt</span>
            </a>

            <a href="/admin/example-prompts"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/example-prompts*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-chat-quote text-base" aria-hidden="true"></i>
                <span>Example Prompt</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-400">
                Monitoring & Akun
            </div>

            <a href="/admin/chat-history"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/chat-history*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-clock-history text-base" aria-hidden="true"></i>
                <span>Riwayat Percakapan</span>
            </a>

            <a href="/admin/statistics"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/statistics*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-bar-chart-line text-base" aria-hidden="true"></i>
                <span>Statistik Analitik</span>
            </a>

            <a href="/admin/profile"
                class="flex items-center gap-3 min-h-[44px] px-3.5 py-2.5 rounded-[10px] transition-colors duration-150 no-underline {{ request()->is('admin/profile*') ? 'bg-primary text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="bi bi-person-badge text-base" aria-hidden="true"></i>
                <span>Profil Admin</span>
            </a>
        </nav>
    </div>

    <!-- Bottom User Info & Switch to Student View -->
    <div class="pt-3 mt-3 border-t border-slate-800 space-y-2 shrink-0">
        <div class="flex items-center justify-between p-2.5 rounded-[10px] bg-slate-800/80 border border-slate-700/60">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div
                    class="w-9 h-9 rounded-[8px] bg-primary text-white flex items-center justify-center font-headline font-extrabold text-sm shrink-0">
                    {{ strtoupper(mb_substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="truncate">
                    <p class="font-headline font-bold text-xs text-white truncate">
                        {{ Auth::user()->name ?? 'Administrator' }}
                    </p>
                    <span class="text-[11px] font-medium text-slate-300">Admin</span>
                </div>
            </div>

            <button type="button" id="adminLogoutBtn" aria-label="Keluar dari akun admin" title="Keluar"
                class="w-10 h-10 rounded-[8px] text-slate-300 hover:text-white hover:bg-slate-700 flex items-center justify-center transition-colors shrink-0">
                <i class="bi bi-box-arrow-right text-base" aria-hidden="true"></i>
            </button>
        </div>

        <form id="adminLogoutForm" action="/logout" method="POST" class="hidden">
            @csrf
        </form>

        <a href="/chat"
            class="flex items-center justify-center gap-1.5 min-h-[40px] rounded-[8px] text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition-colors no-underline">
            <i class="bi bi-arrow-left-right" aria-hidden="true"></i>
            <span>Tampilan Siswa</span>
        </a>
    </div>
</aside>

<script>
    document.getElementById('adminLogoutBtn')?.addEventListener('click', (e) => {
        e.preventDefault();
        document.getElementById('adminLogoutForm')?.submit();
    });
</script>