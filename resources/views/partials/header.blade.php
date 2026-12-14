<!-- Student Top Header Bar (Solid Surface, Crisp Border) -->
<header
    class="sticky top-0 z-20 bg-bg-surface border-b border-border-default px-4 md:px-6 py-2.5 flex items-center justify-between gap-3">
    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile Menu Toggle (Labeled for Discoverability) -->
        <button type="button" id="mobileSidebarToggle" aria-controls="appSidebar" aria-expanded="false"
            class="md:hidden inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-[10px] bg-bg-canvas border border-border-strong text-text-primary hover:bg-primary-soft hover:text-on-primary-soft text-sm font-semibold transition-colors">
            <i class="bi bi-list text-lg" aria-hidden="true"></i>
            <span>Menu</span>
        </button>

        <!-- Desktop Sidebar Collapse Toggle -->
        <button type="button" id="userDesktopToggle" aria-controls="appSidebar" aria-expanded="true"
            aria-label="Sembunyikan atau tampilkan sidebar" title="Sembunyikan / Tampilkan Sidebar"
            class="hidden md:inline-flex items-center justify-center w-11 h-11 rounded-[10px] bg-bg-canvas border border-border-default text-text-primary hover:bg-primary-soft hover:text-primary transition-colors">
            <i class="bi bi-layout-sidebar-inset text-lg" aria-hidden="true"></i>
        </button>

        <div class="min-w-0">
            <p class="font-headline font-bold text-base md:text-lg text-text-primary truncate leading-tight">
                Halo, <span class="text-primary">{{ Auth::user()->name ?? 'Siswa' }}</span>
            </p>
            <p class="text-xs text-text-secondary hidden sm:block truncate">
                Pilih topik pelajaran atau lanjutkan percakapan bersama EDUKIDS.
            </p>
        </div>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        <a href="/favorites"
            class="hidden sm:inline-flex items-center gap-1.5 min-h-[44px] px-3.5 rounded-[10px] bg-bg-canvas border border-border-default text-text-primary hover:bg-primary-soft hover:text-on-primary-soft text-sm font-semibold transition-colors no-underline">
            <i class="bi bi-bookmark-star text-accent-warm" aria-hidden="true"></i>
            <span>Favorit</span>
        </a>
    </div>
</header>