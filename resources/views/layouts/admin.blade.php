<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - EDUKIDS')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-bimbi.jpg') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Source Sans 3 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Laravel Vite Asset Compiler -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-text-primary min-h-dvh font-sans antialiased">

    <div class="min-h-dvh flex">
        <!-- Admin Sidebar (#0F172A) -->
        @include('partials.admin-sidebar')

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="adminSidebarBackdrop" class="fixed inset-0 bg-slate-900/50 z-30 hidden md:hidden" aria-hidden="true">
        </div>

        <!-- Main Content Area -->
        <div id="adminMainContent"
            class="flex-1 md:ml-[272px] flex flex-col min-w-0 min-h-dvh transition-[margin] duration-200">

            <!-- Admin Top Header Bar (Solid Surface) -->
            <header
                class="sticky top-0 z-20 bg-bg-surface border-b border-border-default px-4 md:px-8 py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Mobile Menu Toggle -->
                    <button type="button" id="adminMobileToggle" aria-controls="adminSidebar" aria-expanded="false"
                        class="md:hidden inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-[10px] bg-bg-canvas border border-border-strong text-text-primary hover:bg-primary-soft hover:text-on-primary-soft text-sm font-semibold transition-colors">
                        <i class="bi bi-list text-lg" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>

                    <!-- Desktop Sidebar Toggle Button -->
                    <button type="button" id="adminDesktopToggle" aria-controls="adminSidebar" aria-expanded="true"
                        aria-label="Sembunyikan atau tampilkan sidebar admin" title="Sembunyikan / Tampilkan Sidebar"
                        class="hidden md:inline-flex items-center justify-center w-11 h-11 rounded-[10px] bg-bg-canvas border border-border-default text-text-primary hover:bg-primary-soft hover:text-primary transition-colors">
                        <i class="bi bi-layout-sidebar-inset text-lg" aria-hidden="true"></i>
                    </button>

                    <div class="min-w-0">
                        <h1
                            class="font-headline font-extrabold text-lg md:text-xl text-text-primary truncate leading-tight">
                            @yield('page_heading', 'Dashboard Administrator')
                        </h1>
                        <p class="text-xs text-text-secondary hidden sm:block truncate">
                            @yield('page_subheading', 'Kelola materi pelajaran, prompt Few-Shot, dan aktivitas siswa EDUKIDS')
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <span
                        class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-[8px] bg-primary-soft text-on-primary-soft text-xs font-semibold">
                        Panel Admin
                    </span>
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="flex-1 p-3 sm:p-5 md:p-8 bg-slate-100">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Admin Sidebar Toggle & Persistence Script -->
    <script>
        const adminSidebar = document.getElementById('adminSidebar');
        const adminMainContent = document.getElementById('adminMainContent');
        const adminMobileToggle = document.getElementById('adminMobileToggle');
        const adminCloseBtn = document.getElementById('closeAdminSidebarBtn');
        const adminDesktopToggle = document.getElementById('adminDesktopToggle');
        const adminBackdrop = document.getElementById('adminSidebarBackdrop');

        function applyAdminSidebarState() {
            const isCollapsed = localStorage.getItem('admin_sidebar_collapsed') === 'true';
            if (window.innerWidth >= 768) {
                adminBackdrop?.classList.add('hidden');
                adminMobileToggle?.setAttribute('aria-expanded', 'false');
                if (isCollapsed) {
                    adminSidebar?.classList.remove('translate-x-0');
                    adminSidebar?.classList.add('-translate-x-full');
                    adminMainContent?.classList.remove('md:ml-[272px]');
                    adminMainContent?.classList.add('md:ml-0');
                    adminDesktopToggle?.setAttribute('aria-expanded', 'false');
                } else {
                    adminSidebar?.classList.remove('-translate-x-full');
                    adminSidebar?.classList.add('translate-x-0');
                    adminMainContent?.classList.remove('md:ml-0');
                    adminMainContent?.classList.add('md:ml-[272px]');
                    adminDesktopToggle?.setAttribute('aria-expanded', 'true');
                }
            } else {
                adminSidebar?.classList.remove('translate-x-0');
                adminSidebar?.classList.add('-translate-x-full');
                adminMainContent?.classList.remove('md:ml-[272px]');
                adminMainContent?.classList.add('md:ml-0');
                adminMobileToggle?.setAttribute('aria-expanded', 'false');
            }
        }

        applyAdminSidebarState();

        adminDesktopToggle?.addEventListener('click', () => {
            const isCurrentlyOpen = adminSidebar?.classList.contains('translate-x-0');
            if (isCurrentlyOpen) {
                adminSidebar?.classList.remove('translate-x-0');
                adminSidebar?.classList.add('-translate-x-full');
                adminMainContent?.classList.remove('md:ml-[272px]');
                adminMainContent?.classList.add('md:ml-0');
                localStorage.setItem('admin_sidebar_collapsed', 'true');
                adminDesktopToggle?.setAttribute('aria-expanded', 'false');
            } else {
                adminSidebar?.classList.remove('-translate-x-full');
                adminSidebar?.classList.add('translate-x-0');
                adminMainContent?.classList.remove('md:ml-0');
                adminMainContent?.classList.add('md:ml-[272px]');
                localStorage.setItem('admin_sidebar_collapsed', 'false');
                adminDesktopToggle?.setAttribute('aria-expanded', 'true');
            }
        });

        function closeAdminMobileSidebar(restoreFocus = false) {
            adminSidebar?.classList.remove('translate-x-0');
            adminSidebar?.classList.add('-translate-x-full');
            adminBackdrop?.classList.add('hidden');
            adminMobileToggle?.setAttribute('aria-expanded', 'false');
            if (restoreFocus) adminMobileToggle?.focus();
        }

        function toggleAdminMobileSidebar() {
            const isDrawerOpen = adminSidebar?.classList.contains('translate-x-0');
            if (isDrawerOpen) {
                closeAdminMobileSidebar(true);
            } else {
                adminSidebar?.classList.remove('-translate-x-full');
                adminSidebar?.classList.add('translate-x-0');
                adminBackdrop?.classList.remove('hidden');
                adminMobileToggle?.setAttribute('aria-expanded', 'true');
            }
        }

        adminMobileToggle?.addEventListener('click', toggleAdminMobileSidebar);
        adminCloseBtn?.addEventListener('click', () => closeAdminMobileSidebar(true));
        adminBackdrop?.addEventListener('click', () => closeAdminMobileSidebar(true));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 768 && adminSidebar?.classList.contains('translate-x-0')) {
                closeAdminMobileSidebar(true);
            }
        });

        window.addEventListener('resize', applyAdminSidebarState);
    </script>
    @stack('scripts')
</body>

</html>