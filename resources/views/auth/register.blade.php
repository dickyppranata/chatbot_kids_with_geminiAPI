<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="Buat akun EDUKIDS untuk mulai belajar interaktif bersama tutor AI.">
    <title>Daftar Akun - EDUKIDS</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-bimbi.jpg') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Source Sans 3 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-primary text-text-primary min-h-dvh font-sans antialiased flex flex-col justify-between px-4 py-6 sm:py-8">

    <!-- Top Back Link -->
    <header class="max-w-[440px] w-full mx-auto">
        <a href="/"
            class="inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-[10px] text-white hover:bg-primary-hover text-sm font-semibold transition-colors no-underline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <!-- Centered Register Card -->
    <main class="flex-1 flex items-center justify-center py-6">
        <section class="w-full max-w-[440px] bg-bg-surface border border-primary-hover rounded-[12px] p-6 sm:p-8 space-y-6">

            <!-- Brand Header -->
            <div class="flex flex-col items-center text-center gap-3">
                <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="56" height="56"
                    class="w-14 h-14 rounded-[12px] object-cover border border-border-default">
                <div class="space-y-1">
                    <h1 class="font-headline font-bold text-2xl text-text-primary">Buat Akun EDUKIDS</h1>
                    <p class="text-sm text-text-secondary">
                        Daftar akun siswa untuk langsung memilih topik belajar dan mengerjakan kuis.
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form action="/register" method="POST" class="space-y-4">
                @csrf

                @if($errors->any())
                    <div role="alert" class="px-4 py-3 rounded-[10px] bg-accent-warm-soft text-on-accent-warm-soft text-sm font-medium flex items-start gap-2">
                        <i class="bi bi-exclamation-triangle-fill mt-0.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Name -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-sm font-semibold text-text-primary">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        required
                        autocomplete="name"
                        placeholder="Nama lengkapmu"
                        value="{{ old('name') }}"
                        class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('name') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary placeholder:text-slate-400 focus:border-primary transition-colors"
                    >
                    @error('name')
                        <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-text-primary">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autocomplete="email"
                        placeholder="email@contoh.com"
                        value="{{ old('email') }}"
                        class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('email') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary placeholder:text-slate-400 focus:border-primary transition-colors"
                    >
                    @error('email')
                        <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-semibold text-text-primary">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimal 6 karakter"
                            class="w-full min-h-[44px] px-3.5 pr-12 py-2.5 bg-bg-canvas border {{ $errors->has('password') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary placeholder:text-slate-400 focus:border-primary transition-colors"
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-10 h-10 rounded-[8px] text-text-secondary hover:text-primary flex items-center justify-center transition-colors"
                        >
                            <i class="bi bi-eye" id="eyeIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="flex items-center gap-2 pt-0.5">
                        <div class="flex-1 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                            <div id="strengthBar" class="h-full rounded-full transition-all duration-150" style="width: 0%; background-color: #cbd5e1;"></div>
                        </div>
                        <span id="strengthText" class="text-xs font-semibold text-text-secondary"></span>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-sm font-semibold text-text-primary">
                        Konfirmasi Kata Sandi
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border border-border-strong rounded-[8px] text-sm text-text-primary placeholder:text-slate-400 focus:border-primary transition-colors"
                    >
                    <p id="matchText" class="text-xs font-medium hidden"></p>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full min-h-[44px] px-4 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors"
                >
                    Buat Akun Siswa
                </button>
            </form>

            <!-- Login Link -->
            <div class="pt-4 border-t border-border-default text-center text-sm text-text-secondary">
                Sudah punya akun?
                <a href="/login" class="font-semibold text-primary hover:underline underline-offset-2">
                    Masuk Sekarang
                </a>
            </div>
        </section>
    </main>

    <footer class="max-w-[440px] w-full mx-auto text-center text-xs text-blue-100">
        EDUKIDS, Chatbot Edukasi Anak (10-15 Tahun)
    </footer>

    <script>
        document.documentElement.classList.remove('dark');

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        passwordInput?.addEventListener('input', () => {
            const val = passwordInput.value;
            const bar = document.getElementById('strengthBar');
            const text = document.getElementById('strengthText');
            let score = 0;

            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = [
                { w: '0%', c: '#cbd5e1', t: '' },
                { w: '25%', c: '#dc2626', t: 'Lemah' },
                { w: '50%', c: '#b45309', t: 'Cukup' },
                { w: '75%', c: '#1d4ed8', t: 'Baik' },
                { w: '100%', c: '#15803d', t: 'Kuat' },
                { w: '100%', c: '#15803d', t: 'Sangat Kuat' }
            ];

            const level = levels[score] || levels[0];
            if (bar) { bar.style.width = level.w; bar.style.backgroundColor = level.c; }
            if (text) { text.textContent = level.t; text.style.color = level.c; }
            checkMatch();
        });

        confirmInput?.addEventListener('input', checkMatch);

        function checkMatch() {
            const matchText = document.getElementById('matchText');
            if (!confirmInput?.value) {
                matchText?.classList.add('hidden');
                return;
            }
            matchText?.classList.remove('hidden');
            if (passwordInput?.value === confirmInput?.value) {
                matchText.textContent = 'Kata sandi cocok.';
                matchText.className = 'text-xs font-medium text-emerald-700';
            } else {
                matchText.textContent = 'Konfirmasi kata sandi belum cocok.';
                matchText.className = 'text-xs font-medium text-red-700';
            }
        }
    </script>
</body>

</html>
