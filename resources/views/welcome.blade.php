<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="EDUKIDS, chatbot edukasi interaktif berbahasa Indonesia untuk siswa usia 10 sampai 15 tahun.">
    <title>EDUKIDS - Tutor Belajar Interaktif Anak</title>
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

<body id="top" class="bg-bg-canvas text-text-primary min-h-dvh font-sans antialiased flex flex-col">

    <!-- Sticky Header (Solid Surface, No Backdrop Blur) -->
    <header class="sticky top-0 z-30 bg-bg-surface border-b border-border-default">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-2.5 flex items-center justify-between gap-4">
            <a href="#top" class="inline-flex items-center gap-2.5 min-h-[44px] rounded-[10px] no-underline">
                <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="40" height="40"
                    class="w-10 h-10 rounded-[10px] object-cover border border-border-default">
                <span class="font-headline font-extrabold text-xl tracking-tight text-text-primary">EDUKIDS</span>
            </a>

            <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 sm:px-5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors no-underline">
                            <i class="bi bi-shield-lock" aria-hidden="true"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @else
                        <a href="/chat"
                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 sm:px-5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors no-underline">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <span>Mulai Belajar</span>
                        </a>
                    @endif
                @else
                    <a href="/login"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 sm:px-5 rounded-[10px] bg-bg-surface hover:bg-primary-soft text-primary border border-border-strong font-sans font-semibold text-sm transition-colors no-underline">
                        Masuk
                    </a>
                    <a href="/register"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 sm:px-5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors no-underline">
                        Daftar Akun
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        <!-- Asymmetric Split Hero -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-10 md:py-16">
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-5">
                    <h1 class="font-headline font-extrabold text-[30px] leading-[36px] sm:text-[40px] sm:leading-[48px] tracking-tight text-text-primary">
                        Belajar Pelajaran Sekolah Lebih Paham Bersama EDUKIDS
                    </h1>
                    <p class="text-base sm:text-lg text-text-secondary leading-relaxed max-w-xl">
                        Tanyakan materi Matematika, Sains / IPA, Bahasa Indonesia, dan Pengetahuan Umum untuk siswa usia 10 sampai 15 tahun. EDUKIDS menjelaskan dengan contoh sederhana, memberi kuis 3 soal di dalam chat, dan menyimpan jawaban favoritmu.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ auth()->check() ? '/chat' : '/register' }}"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm sm:text-base transition-colors no-underline">
                            Mulai Belajar Sekarang
                        </a>
                        <a href="#topics"
                            class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[10px] bg-bg-surface hover:bg-primary-soft text-primary border border-border-strong font-sans font-semibold text-sm sm:text-base transition-colors no-underline">
                            Lihat Pilihan Topik
                        </a>
                    </div>
                </div>

                <!-- Product Preview + Mascot Card -->
                <div class="lg:col-span-6">
                    <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between gap-4 pb-3 border-b border-border-default">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('images/maskot-bimbi.jpg') }}" alt="Maskot kelinci EDUKIDS membawa tablet belajar"
                                    width="64" height="64" fetchpriority="high"
                                    class="w-16 h-16 rounded-[12px] object-cover border border-border-default bg-primary-soft shrink-0">
                                <div>
                                    <p class="font-headline font-bold text-base text-text-primary leading-tight">Contoh Ruang Belajar EDUKIDS</p>
                                    <p class="text-xs text-text-secondary mt-0.5">Topik: Matematika (Penjumlahan Pecahan)</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-[8px] bg-primary-soft text-on-primary-soft text-xs font-semibold shrink-0">
                                Mode Kuis
                            </span>
                        </div>

                        <!-- Sample User Message -->
                        <div class="flex justify-end">
                            <div class="max-w-[85%] px-4 py-2.5 rounded-[12px] rounded-tr-[4px] bg-primary text-white text-sm font-medium">
                                Bagaimana cara mudah menjumlahkan pecahan 1/4 + 2/4?
                            </div>
                        </div>

                        <!-- Sample EDUKIDS Reply + Inline Quiz Preview -->
                        <div class="flex items-start gap-2.5">
                            <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Avatar EDUKIDS" width="32" height="32"
                                class="w-8 h-8 rounded-[8px] object-cover border border-border-default shrink-0 mt-0.5">
                            <div class="flex-1 bg-bg-canvas border border-border-default rounded-[12px] rounded-tl-[4px] p-3.5 space-y-3">
                                <p class="text-sm text-text-primary leading-relaxed">
                                    Bayangkan 1/4 potongan martabak ditambah 2/4 potongan martabak. Karena penyebutnya sama (4), cukup jumlahkan angka di atasnya: 1 + 2 = 3. Hasilnya 3/4.
                                </p>

                                <div class="p-3 rounded-[10px] bg-primary-soft border border-blue-200 space-y-2">
                                    <p class="text-xs font-headline font-bold text-accent-warm">
                                        Kuis Singkat (3 Soal)
                                    </p>
                                    <p class="text-xs font-semibold text-text-primary">
                                        1. Jika kamu punya 2/5 kue lalu ditambah 1/5 kue, berapa total kuemu?
                                    </p>
                                    <div class="grid sm:grid-cols-3 gap-1.5 text-xs font-medium text-text-primary">
                                        <span class="px-2.5 py-1.5 rounded-[8px] bg-bg-surface border border-border-default">A. 3/10 kue</span>
                                        <span class="px-2.5 py-1.5 rounded-[8px] bg-bg-surface border border-primary text-primary font-semibold">B. 3/5 kue</span>
                                        <span class="px-2.5 py-1.5 rounded-[8px] bg-bg-surface border border-border-default">C. 2/5 kue</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Four Topic Explorer Section (#topics) -->
        <section id="topics" class="bg-bg-surface border-y border-border-default py-12 md:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-8">
                <div class="max-w-2xl space-y-2">
                    <h2 class="font-headline font-bold text-2xl sm:text-3xl text-text-primary">
                        Empat Topik Pelajaran yang Tersedia
                    </h2>
                    <p class="text-sm sm:text-base text-text-secondary">
                        Setiap topik memiliki panduan bahasa ramah anak, batasan materi yang terjaga, dan contoh pertanyaan siap klik.
                    </p>
                </div>

                @php
                    $landingTopics = [
                        [
                            'name' => 'Matematika',
                            'icon' => 'bi-calculator',
                            'desc' => 'Bilangan pecahan, perkalian, bangun ruang, pengukuran, aljabar dasar, dan statistika dengan perumpamaan sehari-hari.',
                            'examples' => [
                                'Bagaimana cara mudah menghitung penjumlahan pecahan?',
                                'Apa rumus mencari volume bangun ruang kubus?',
                            ],
                        ],
                        [
                            'name' => 'Sains / IPA',
                            'icon' => 'bi-eyedropper',
                            'desc' => 'Sistem pencernaan, tata surya, gerhana, energi, perubahan wujud benda, dan gaya gravitasi secara runtut.',
                            'examples' => [
                                'Bagaimana sistem pencernaan di dalam perut kita bekerja?',
                                'Mengapa terjadi gerhana matahari?',
                            ],
                        ],
                        [
                            'name' => 'Bahasa Indonesia',
                            'icon' => 'bi-book',
                            'desc' => 'Ide pokok paragraf, kalimat efektif, sinonim dan antonim, jenis teks, serta peribahasa sederhana.',
                            'examples' => [
                                'Bagaimana cara menemukan ide pokok paragraf dengan cepat?',
                                'Apa lawan kata dari kata luas dan tinggi?',
                            ],
                        ],
                        [
                            'name' => 'Pengetahuan Umum',
                            'icon' => 'bi-globe2',
                            'desc' => 'Sejarah Indonesia, geografi dunia, budaya nusantara, kesehatan anak, lingkungan, dan teknologi dasar.',
                            'examples' => [
                                'Apa lambang negara Indonesia dan artinya?',
                                'Bagaimana cara daur ulang sampah plastik agar lingkungan bersih?',
                            ],
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($landingTopics as $item)
                        <article class="bg-bg-canvas border border-border-default rounded-[12px] p-5 sm:p-6 flex flex-col justify-between gap-4">
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-[10px] bg-primary-soft text-primary flex items-center justify-center text-xl shrink-0">
                                        <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                    </div>
                                    <h3 class="font-headline font-bold text-lg text-text-primary">{{ $item['name'] }}</h3>
                                </div>
                                <p class="text-sm text-text-secondary leading-relaxed">
                                    {{ $item['desc'] }}
                                </p>
                            </div>

                            <div class="space-y-2 pt-3 border-t border-border-default">
                                <p class="text-xs font-semibold text-text-secondary">Contoh pertanyaan:</p>
                                <div class="flex flex-col gap-2">
                                    @foreach($item['examples'] as $q)
                                        <a href="{{ auth()->check() ? '/chat?prompt=' . urlencode($q) : '/login' }}"
                                            class="inline-flex items-center justify-between gap-2 min-h-[44px] px-3.5 py-2 rounded-[8px] bg-bg-surface border border-border-default hover:border-primary hover:bg-primary-soft text-xs sm:text-sm font-medium text-text-primary hover:text-on-primary-soft transition-colors no-underline">
                                            <span>{{ $q }}</span>
                                            <i class="bi bi-chevron-right text-xs shrink-0" aria-hidden="true"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Workflow Summary (Content-Driven, No Generic 3-Step Cliché) -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12 md:py-16">
            <div class="bg-primary text-white rounded-[12px] p-6 sm:p-8 grid md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-2">
                    <h2 class="font-headline font-bold text-xl sm:text-2xl leading-snug">
                        Siap belajar mandiri dengan kuis singkat dan catatan favorit?
                    </h2>
                    <p class="text-sm sm:text-base text-blue-100 leading-relaxed">
                        Masuk atau buat akun siswa untuk langsung memilih topik, mengerjakan kuis 3 soal di dalam chat, dan menyimpan penjelasan penting.
                    </p>
                </div>
                <div class="md:col-span-4 flex flex-wrap md:justify-end gap-3">
                    <a href="{{ auth()->check() ? '/chat' : '/register' }}"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[10px] bg-white hover:bg-primary-soft text-primary font-headline font-bold text-sm transition-colors no-underline">
                        {{ auth()->check() ? 'Buka Tutor Chat' : 'Buat Akun Siswa' }}
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Compact Footer (Real Links Only) -->
    <footer class="bg-bg-surface border-t border-border-default">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-bimbi.jpg') }}" alt="Logo EDUKIDS" width="32" height="32"
                    class="w-8 h-8 rounded-[8px] object-cover border border-border-default">
                <span class="text-sm font-semibold text-text-primary">EDUKIDS</span>
                <span class="text-xs text-text-secondary">Chatbot Edukasi Anak (10-15 Tahun)</span>
            </div>

            <nav aria-label="Tautan footer" class="flex flex-wrap items-center gap-4 text-sm font-semibold text-text-secondary">
                <a href="/login" class="hover:text-primary no-underline py-1">Masuk</a>
                <a href="/register" class="hover:text-primary no-underline py-1">Daftar Akun</a>
                <a href="/chat" class="hover:text-primary no-underline py-1">Tutor Chat</a>
            </nav>
        </div>
    </footer>
</body>

</html>
