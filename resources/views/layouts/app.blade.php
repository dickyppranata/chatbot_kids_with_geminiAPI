<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EDUKIDS - Tutor Belajar Interaktif Anak')</title>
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

<body class="bg-bg-canvas text-text-primary min-h-dvh font-sans antialiased">

    <div class="min-h-dvh flex">
        <!-- Student Sidebar (Primary Blue #1D4ED8) -->
        @include('partials.sidebar')

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/45 z-30 hidden md:hidden" aria-hidden="true"></div>

        <!-- Main Content Area -->
        <div id="userMainContent"
            class="flex-1 md:ml-[272px] flex flex-col min-w-0 min-h-dvh transition-[margin] duration-200">
            <!-- Top Header Bar -->
            @include('partials.header')

            <!-- Main Page Content -->
            <main id="mainContent" class="flex-1 p-3 sm:p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Global App JavaScript (Fullstack - Session Auth) -->
    <script>
        document.documentElement.classList.remove('dark');
        localStorage.removeItem('theme');

        const mobileToggle = document.getElementById('mobileSidebarToggle');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const userDesktopToggle = document.getElementById('userDesktopToggle');
        const sidebar = document.getElementById('appSidebar');
        const userMainContent = document.getElementById('userMainContent');
        const backdrop = document.getElementById('sidebarBackdrop');

        function applyUserSidebarState() {
            const isCollapsed = localStorage.getItem('user_sidebar_collapsed') === 'true';
            if (window.innerWidth >= 768) {
                backdrop?.classList.add('hidden');
                mobileToggle?.setAttribute('aria-expanded', 'false');
                if (isCollapsed) {
                    sidebar?.classList.remove('translate-x-0');
                    sidebar?.classList.add('-translate-x-full');
                    userMainContent?.classList.remove('md:ml-[272px]');
                    userMainContent?.classList.add('md:ml-0');
                    userDesktopToggle?.setAttribute('aria-expanded', 'false');
                } else {
                    sidebar?.classList.remove('-translate-x-full');
                    sidebar?.classList.add('translate-x-0');
                    userMainContent?.classList.remove('md:ml-0');
                    userMainContent?.classList.add('md:ml-[272px]');
                    userDesktopToggle?.setAttribute('aria-expanded', 'true');
                }
            } else {
                sidebar?.classList.remove('translate-x-0');
                sidebar?.classList.add('-translate-x-full');
                userMainContent?.classList.remove('md:ml-[272px]');
                userMainContent?.classList.add('md:ml-0');
                mobileToggle?.setAttribute('aria-expanded', 'false');
            }
        }

        applyUserSidebarState();

        userDesktopToggle?.addEventListener('click', () => {
            const isCurrentlyOpen = sidebar?.classList.contains('translate-x-0');
            if (isCurrentlyOpen) {
                sidebar?.classList.remove('translate-x-0');
                sidebar?.classList.add('-translate-x-full');
                userMainContent?.classList.remove('md:ml-[272px]');
                userMainContent?.classList.add('md:ml-0');
                localStorage.setItem('user_sidebar_collapsed', 'true');
                userDesktopToggle?.setAttribute('aria-expanded', 'false');
            } else {
                sidebar?.classList.remove('-translate-x-full');
                sidebar?.classList.add('translate-x-0');
                userMainContent?.classList.remove('md:ml-0');
                userMainContent?.classList.add('md:ml-[272px]');
                localStorage.setItem('user_sidebar_collapsed', 'false');
                userDesktopToggle?.setAttribute('aria-expanded', 'true');
            }
        });

        function closeUserMobileSidebar(restoreFocus = false) {
            sidebar?.classList.remove('translate-x-0');
            sidebar?.classList.add('-translate-x-full');
            backdrop?.classList.add('hidden');
            mobileToggle?.setAttribute('aria-expanded', 'false');
            if (restoreFocus) mobileToggle?.focus();
        }

        function toggleUserMobileSidebar() {
            const isDrawerOpen = sidebar?.classList.contains('translate-x-0');
            if (isDrawerOpen) {
                closeUserMobileSidebar(true);
            } else {
                sidebar?.classList.remove('-translate-x-full');
                sidebar?.classList.add('translate-x-0');
                backdrop?.classList.remove('hidden');
                mobileToggle?.setAttribute('aria-expanded', 'true');
            }
        }

        mobileToggle?.addEventListener('click', toggleUserMobileSidebar);
        closeSidebarBtn?.addEventListener('click', () => closeUserMobileSidebar(true));
        backdrop?.addEventListener('click', () => closeUserMobileSidebar(true));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 768 && sidebar?.classList.contains('translate-x-0')) {
                closeUserMobileSidebar(true);
            }
        });

        window.addEventListener('resize', applyUserSidebarState);

        document.getElementById('logoutBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('logoutForm')?.submit();
        });

        function startChatWithPrompt(promptText) {
            sessionStorage.setItem('pending_prompt', promptText);
            window.location.href = '/chat';
        }

        async function ajaxRequest(url, options = {}) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const defaultHeaders = {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            };

            if (!(options.body instanceof FormData)) {
                defaultHeaders['Content-Type'] = 'application/json';
            }

            const response = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers: {
                    ...defaultHeaders,
                    ...(options.headers || {}),
                },
            });

            if (response.status === 401 || response.status === 419) {
                window.location.href = '/login';
                return null;
            }

            return response;
        }
    </script>
    @stack('scripts')
</body>

</html>