<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="Masuk ke EDUKIDS, tutor belajar interaktif untuk siswa usia 10 sampai 15 tahun.">
    <title>Masuk - EDUKIDS</title>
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

<body
    class="bg-primary text-text-primary min-h-dvh font-sans antialiased flex flex-col justify-between px-4 py-6 sm:py-8">

    <!-- Top Back Link -->
    <header class="max-w-[440px] w-full mx-auto">
        <a href="/"
            class="inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-[10px] text-white hover:bg-primary-hover text-sm font-semibold transition-colors no-underline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <!-- Centered Auth Card -->
    <main class="flex-1 flex items-center justify-center py-6">
        <section
            class="w-full max-w-[440px] bg-bg-surface border border-primary-hover rounded-[12px] p-6 sm:p-8 space-y-6">

            <!-- Brand Header -->
            <div class="flex flex-col items-center text-center gap-3">
                <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="56" height="56"
                    class="w-14 h-14 rounded-[12px] object-cover border border-border-default">
                <div class="space-y-1">
                    <h1 class="font-headline font-bold text-2xl text-text-primary">Masuk ke EDUKIDS</h1>
                    <p class="text-sm text-text-secondary">
                        Lanjutkan sesi belajarmu dan buka jawaban favorit yang tersimpan.
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form action="/login" method="POST" class="space-y-4">
                @csrf

                @if($errors->any())
                    <div role="alert"
                        class="px-4 py-3 rounded-[10px] bg-accent-warm-soft text-on-accent-warm-soft text-sm font-medium flex items-start gap-2">
                        <i class="bi bi-exclamation-triangle-fill mt-0.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div role="status"
                        class="px-4 py-3 rounded-[10px] bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-start gap-2">
                        <i class="bi bi-check-circle-fill mt-0.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-text-primary">
                        Email
                    </label>
                    <input type="email" id="email" name="email" required autocomplete="email"
                        placeholder="email@contoh.com" value="{{ old('email') }}"
                        class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('email') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary placeholder:text-slate-400 focus:border-primary transition-colors">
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
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full min-h-[44px] px-3.5 pr-12 py-2.5 bg-bg-canvas border {{ $errors->has('password') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary placeholder:text-slate-400 focus:border-primary transition-colors">
                        <button type="button" id="togglePassword" aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-10 h-10 rounded-[8px] text-text-secondary hover:text-primary flex items-center justify-center transition-colors">
                            <i class="bi bi-eye" id="eyeIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2.5 pt-1">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 rounded-[4px] border-border-strong text-primary accent-blue-700">
                    <label for="remember" class="text-sm text-text-secondary font-medium">Ingat saya di perangkat
                        ini</label>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full min-h-[44px] px-4 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors">
                    Masuk ke EDUKIDS
                </button>
            </form>

            <!-- Register Link -->
            <div class="pt-4 border-t border-border-default text-center text-sm text-text-secondary">
                Belum punya akun?
                <a href="/register" class="font-semibold text-primary hover:underline underline-offset-2">
                    Daftar Akun Baru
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
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>

</html>